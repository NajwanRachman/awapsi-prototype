<?php

namespace Tests\Feature;

use App\Models\LaporanKhusus;
use App\Models\Penugasan;
use App\Models\SuratTugas;
use App\Models\User;
use App\Models\Wasit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AwapsiFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_berhasil_dan_gagal_serta_akun_nonaktif_ditolak(): void
    {
        // AC-01: Login valid
        $response = $this->post('/login', [
            'email' => 'ketua@awapsi.test',
            'password' => 'password',
        ]);
        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        // AC-02: Password salah
        $this->post('/login', [
            'email' => 'ketua@awapsi.test',
            'password' => 'salah123',
        ])->assertSessionHasErrors('email');

        // BR-14: Akun nonaktif ditolak login
        $wasit1 = User::where('email', 'wasit1@awapsi.test')->first();
        $wasit1->update(['status_akun' => 'nonaktif']);

        $this->post('/login', [
            'email' => 'wasit1@awapsi.test',
            'password' => 'password',
        ])->assertSessionHasErrors('email');
    }

    public function test_dashboard_ketiga_role_dapat_diakses(): void
    {
        foreach (['ketua@awapsi.test', 'manager@awapsi.test', 'wasit1@awapsi.test'] as $email) {
            $user = User::where('email', $email)->first();
            $res = $this->actingAs($user)->get('/dashboard')->assertOk();
            if ($email === 'ketua@awapsi.test') {
                $res->assertSee('Angga Nugraha');
            }
        }
    }

    public function test_pembatasan_akses_master_wasit_dan_aturan_bisnis(): void
    {
        $ketua = User::where('email', 'ketua@awapsi.test')->first();
        $manager = User::where('email', 'manager@awapsi.test')->first();
        $wasitUser = User::where('email', 'wasit1@awapsi.test')->first();
        $wasit1 = $wasitUser->wasit;

        // BR-03: Wasit ditolak melihat data master wasit
        $this->actingAs($wasitUser)->get('/wasit')->assertForbidden();

        // Manager boleh lihat, tapi ditolak mengubah ketersediaan (BR-04, AC-04)
        $this->actingAs($manager)->get('/wasit')->assertOk();
        $this->actingAs($manager)->patch("/wasit/{$wasit1->id}/ketersediaan", [
            'status_ketersediaan' => 'berhalangan',
        ])->assertForbidden();

        // Ketua bisa menambah wasit baru (AC-03)
        $this->actingAs($ketua)->post('/wasit', [
            'name' => 'Wasit Baru Uji',
            'email' => 'wasitbaru@awapsi.test',
            'password' => 'password',
            'nomor_lisensi' => 'AWAPSI-KBD-C3-999',
            'jenjang' => 'C3',
            'status_ketersediaan' => 'tersedia',
        ])->assertRedirect('/wasit');

        $this->assertDatabaseHas('wasit', ['nomor_lisensi' => 'AWAPSI-KBD-C3-999']);

        // BR-14: Wasit yang pernah ditugaskan tidak dapat dihapus
        $this->actingAs($ketua)->delete("/wasit/{$wasit1->id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('wasit', ['id' => $wasit1->id]);
    }

    public function test_validasi_ketersediaan_dan_benturan_jadwal_surat_tugas(): void
    {
        $manager = User::where('email', 'manager@awapsi.test')->first();
        $suratTerbit = SuratTugas::where('nomor_surat', '001/ST-WASIT/AWAPSI-KBD/XI/2026')->firstOrFail();
        $wasitBerhalangan = User::where('email', 'wasit9@awapsi.test')->first()->wasit;

        // BR-12: Wasit berhalangan ditolak
        $this->actingAs($manager)->post('/surat-tugas', [
            'tanggal_pembuatan' => now()->toDateString(),
            'memperhatikan' => 'Statuta PSSI Edisi 2025',
            'nama_pertandingan' => 'Uji Validasi BR-12',
            'tanggal_mulai' => now()->addDays(10)->toDateString(),
            'tanggal_selesai' => now()->addDays(10)->toDateString(),
            'tempat_penugasan' => 'Stadion Si Jalak Harupat',
            'penugasan' => [[
                'wasit_id' => $wasitBerhalangan->id,
                'peran_wasit' => 'Wasit Utama',
            ]],
        ])->assertSessionHasErrors('penugasan.0');

        // BR-13: Benturan jadwal rentang tanggal dengan Surat Tugas Terbit 001/ST-WASIT/... (wasit1 bertugas)
        $wasit1 = User::where('email', 'wasit1@awapsi.test')->first()->wasit;

        $this->actingAs($manager)->post('/surat-tugas', [
            'tanggal_pembuatan' => now()->toDateString(),
            'memperhatikan' => 'Statuta PSSI Edisi 2025',
            'nama_pertandingan' => 'Uji Bentrok Jadwal BR-13',
            'tanggal_mulai' => $suratTerbit->tanggal_mulai->toDateString(),
            'tanggal_selesai' => $suratTerbit->tanggal_selesai->toDateString(),
            'tempat_penugasan' => 'Stadion Sabilulungan',
            'penugasan' => [[
                'wasit_id' => $wasit1->id,
                'peran_wasit' => 'Wasit Utama',
            ]],
        ])->assertSessionHasErrors('penugasan.0');
    }

    public function test_tanggal_terbit_data_contoh_sesuai_dengan_persetujuan_ketua(): void
    {
        $suratTerbit = SuratTugas::where('status_surat', 'Terbit')->get();
        $this->assertNotEmpty($suratTerbit);
        foreach ($suratTerbit as $surat) {
            $persetujuan = $surat->verifikasi()->where('status_verifikasi', 'Disetujui')->firstOrFail();
            $this->assertTrue($surat->tanggal_terbit->isSameDay($persetujuan->tanggal_verifikasi));
        }

        $this->assertFalse(SuratTugas::where('status_surat', '!=', 'Terbit')->whereNotNull('tanggal_terbit')->exists());
    }

    public function test_ketua_mengonfirmasi_surat_lama_dan_ketersediaan_diperiksa_ulang(): void
    {
        Storage::fake('public');
        $ketua = User::where('email', 'ketua@awapsi.test')->firstOrFail();
        $surat = SuratTugas::where('status_surat', 'Diajukan')->firstOrFail();
        $surat->update(['status_surat' => 'Disetujui']);
        $this->actingAs($ketua)->get('/verifikasi')->assertSee($surat->nama_pertandingan);
        $this->get("/verifikasi/{$surat->id}")->assertSee('Setujui dan Terbitkan');

        $wasit = $surat->penugasan->first()->wasit;
        $wasit->update(['status_ketersediaan' => 'berhalangan']);
        $url = "/verifikasi/{$surat->id}/proses";
        $this->post($url, ['keputusan' => 'Disetujui'])->assertSessionHasErrors();
        $this->assertNull($surat->refresh()->file_surat);
        $this->assertSame('Disetujui', $surat->status_surat);

        $wasit->update(['status_ketersediaan' => 'tersedia']);
        $this->post($url, ['keputusan' => 'Disetujui'])->assertRedirect('/verifikasi');
        $this->assertSame('Terbit', $surat->refresh()->status_surat);
        foreach ([$surat->pembuat, $wasit->user] as $user) {
            $this->assertSame('surat_terbit', $user->notifications()->firstOrFail()->data['kategori']);
        }
    }

    public function test_alur_lengkap_surat_tugas_verifikasi_revisi_penerbitan_dan_pdf(): void
    {
        $manager = User::where('email', 'manager@awapsi.test')->first();
        $ketua = User::where('email', 'ketua@awapsi.test')->first();
        $wasit2 = User::where('email', 'wasit2@awapsi.test')->first();
        $wasit10 = User::where('email', 'wasit10@awapsi.test')->first();

        $tglMatch = now()->addDays(20)->toDateString();

        // Form Buat Surat Tugas tidak lagi menampilkan input DASAR, MEMPERHATIKAN, maupun Pratinjau
        $this->actingAs($manager)->get('/surat-tugas/create')
            ->assertOk()
            ->assertDontSee('name="dasar"', false)
            ->assertDontSee('name="memperhatikan"', false)
            ->assertDontSee('preview-untuk', false);

        // Manager buat Draft tanpa input dasar/memperhatikan (diisi hardcoded oleh sistem)
        $this->actingAs($manager)->post('/surat-tugas', [
            'tanggal_pembuatan' => now()->toDateString(),
            'nama_pertandingan' => 'Piala Soeratin Uji Alur',
            'tanggal_mulai' => $tglMatch,
            'tanggal_selesai' => now()->addDays(21)->toDateString(),
            'tempat_penugasan' => 'Stadion Sabilulungan',
            'nama_sekretaris' => 'Ahmad Djohara',
            'aksi' => 'draft',
            'penugasan' => [
                [
                    'wasit_id' => $wasit2->wasit->id,
                    'peran_wasit' => 'Wasit Utama',
                ],
                [
                    'wasit_id' => $wasit10->wasit->id === $wasit2->wasit->id ? 1 : User::where('email', 'wasit4@awapsi.test')->first()->wasit->id,
                    'peran_wasit' => 'Asisten Wasit 1',
                ],
            ],
        ])->assertRedirect();

        $surat = SuratTugas::where('nama_pertandingan', 'Piala Soeratin Uji Alur')->firstOrFail();
        $this->assertEquals('Draft', $surat->status_surat);
        $this->assertStringContainsString('Bertugas sebagai Wasit dan Asisten Wasit pada Piala Soeratin Uji Alur', $surat->tujuan_penugasan);
        $this->assertStringContainsString('Petugas diwajibkan hadir di venue paling lambat 2 (dua) jam', $surat->tujuan_penugasan);

        // Manager juga bisa langsung ajukan ke Ketua saat membuat surat baru
        $wasit3 = User::where('email', 'wasit3@awapsi.test')->first();
        $this->actingAs($manager)->post('/surat-tugas', [
            'tanggal_pembuatan' => now()->toDateString(),
            'memperhatikan' => 'Statuta PSSI Edisi Tahun 2025',
            'nama_pertandingan' => 'Laga Langsung Ajukan',
            'tanggal_mulai' => now()->addDays(25)->toDateString(),
            'tanggal_selesai' => now()->addDays(25)->toDateString(),
            'tempat_penugasan' => 'Stadion Sabilulungan',
            'aksi' => 'ajukan',
            'penugasan' => [[
                'wasit_id' => $wasit3->wasit->id,
                'peran_wasit' => 'Wasit Utama',
            ]],
        ])->assertRedirect();
        $suratLangsung = SuratTugas::where('nama_pertandingan', 'Laga Langsung Ajukan')->firstOrFail();
        $this->assertEquals('Diajukan', $suratLangsung->status_surat);
        $this->assertStringContainsString('Bertugas sebagai Wasit pada Laga Langsung Ajukan', $suratLangsung->tujuan_penugasan);

        // Manager ajukan surat Draft ke Ketua
        $this->actingAs($manager)->post("/surat-tugas/{$surat->id}/ajukan")->assertRedirect();
        $surat->refresh();
        $this->assertEquals('Diajukan', $surat->status_surat);
        $this->assertTrue($surat->pernah_diajukan);

        // BR-10: Surat yang pernah diajukan tidak boleh dihapus
        $this->actingAs($manager)->delete("/surat-tugas/{$surat->id}")->assertForbidden();

        // AC-08: Ketua kembalikan tanpa catatan ditolak
        $this->actingAs($ketua)->post("/verifikasi/{$surat->id}/proses", [
            'keputusan' => 'Perlu Revisi',
            'catatan' => '',
        ])->assertSessionHasErrors('catatan');

        // Ketua kembalikan dengan catatan
        $this->actingAs($ketua)->post("/verifikasi/{$surat->id}/proses", [
            'keputusan' => 'Perlu Revisi',
            'catatan' => 'Perbaiki nama tempat penugasan.',
        ])->assertRedirect('/verifikasi');
        $this->assertEquals('Perlu Revisi', $surat->fresh()->status_surat);

        // Manager ajukan ulang & Ketua setujui
        $this->actingAs($manager)->post("/surat-tugas/{$surat->id}/ajukan")->assertRedirect();
        $this->actingAs($ketua)->post("/verifikasi/{$surat->id}/proses", [
            'keputusan' => 'Disetujui',
            'catatan' => 'Sudah sesuai.',
        ])->assertRedirect('/verifikasi');
        $surat->refresh();
        $this->assertEquals(now()->toDateString(), $surat->tanggal_terbit->toDateString());
        $this->assertArrayNotHasKey('tanggal_penetapan', $surat->getAttributes());
        Storage::disk('public')->assertExists($surat->file_surat);
        $this->actingAs($ketua)->post("/verifikasi/{$surat->id}/proses", [
            'keputusan' => 'Disetujui',
        ])->assertForbidden();
        $this->actingAs($manager)->post("/surat-tugas/{$surat->id}/terbitkan")->assertNotFound();
        $surat->refresh();
        $this->assertEquals('Terbit', $surat->status_surat);
        $this->assertNotNull($surat->nomor_surat);

        // Setelah Terbit, cek ketersediaan wasit2 di rentang tanggal tersebut -> harus Tidak Tersedia
        $cekRes = $this->actingAs($manager)->getJson("/surat-tugas/cek-ketersediaan?tanggal_mulai={$tglMatch}&tanggal_selesai={$tglMatch}")
            ->assertOk()
            ->json('wasit');
        $wasit2Status = collect($cekRes)->firstWhere('id', $wasit2->wasit->id);
        $this->assertFalse($wasit2Status['tersedia']);

        // Pastikan urutan wasit A-Z
        $namaList = collect($cekRes)->pluck('nama')->all();
        $sorted = $namaList;
        sort($sorted, SORT_STRING);
        $this->assertEquals($sorted, $namaList);

        // Arsip surat tugas dengan pilihan per_page & halaman /surat-tugas Manager
        $this->actingAs($manager)->get('/arsip/surat?per_page=5')->assertOk();
        $this->actingAs($manager)->get('/surat-tugas')->assertOk()->assertDontSee('Rekap Beban Penugasan Wasit');

        // BR-11: Wasit yang ditugaskan bisa unduh PDF, wasit lain ditolak
        $this->actingAs($wasit2)->get("/surat-tugas/{$surat->id}/pdf")->assertOk();
        $this->actingAs($wasit10)->get("/surat-tugas/{$surat->id}/pdf")->assertForbidden();
    }

    public function test_match_summary_dan_laporan_khusus_serta_report_pdf(): void
    {
        Storage::fake('public');

        $manager = User::where('email', 'manager@awapsi.test')->first();
        $wasit1 = User::where('email', 'wasit1@awapsi.test')->first();
        $wasit10 = User::where('email', 'wasit10@awapsi.test')->first();

        // Cari penugasan wasit1 pada Surat 003 (yang belum punya Match Summary)
        $surat3 = SuratTugas::where('nomor_surat', '003/ST-WASIT/AWAPSI-KBD/XI/2026')->firstOrFail();
        $penugasan = Penugasan::where('surat_tugas_id', $surat3->id)
            ->where('wasit_id', $wasit1->wasit->id)
            ->firstOrFail();

        // AC-11 / BR-06: Wasit10 ditolak membuat Match Summary untuk penugasan wasit1
        $this->actingAs($wasit10)->get("/match-summary/create?penugasan_id={$penugasan->id}")->assertForbidden();

        // Asisten Wasit 1 pada surat tugas yang sama juga ditolak membuat Match Summary (khusus Wasit Utama)
        $penugasanAsisten = Penugasan::where('surat_tugas_id', $surat3->id)
            ->where('peran_wasit', 'Asisten Wasit 1')
            ->firstOrFail();
        $asistenUser = $penugasanAsisten->wasit->user;
        $this->actingAs($asistenUser)->get("/match-summary/create?penugasan_id={$penugasanAsisten->id}")->assertForbidden();

        $penugasanAw1 = Penugasan::with('wasit.user')->where('surat_tugas_id', $surat3->id)->where('peran_wasit', 'Asisten Wasit 1')->first();
        $penugasanAw2 = Penugasan::with('wasit.user')->where('surat_tugas_id', $surat3->id)->where('peran_wasit', 'Asisten Wasit 2')->first();
        $penugasanCad = Penugasan::with('wasit.user')->where('surat_tugas_id', $surat3->id)->where('peran_wasit', 'Wasit Cadangan')->first();

        // Wasit1 (Wasit Utama) membuat dan mengirim Match Summary (perangkat & skor akhir dihitung otomatis backend)
        $this->actingAs($wasit1)->post('/match-summary', [
            'penugasan_id' => $penugasan->id,
            'asisten_wasit_1' => 'Nama Palsu Manipulasi',
            'asisten_wasit_2' => 'Nama Palsu 2',
            'wasit_pengganti' => 'Nama Palsu 3',
            'nama_tim_a' => 'Persib U-21',
            'nama_tim_b' => 'Persikab U-21',
            'skor_babak_pertama_a' => 1,
            'skor_babak_pertama_b' => 0,
            'skor_babak_kedua_a' => 2,
            'skor_babak_kedua_b' => 1,
            'skor_akhir_a' => 99,
            'skor_akhir_b' => 88,
            'tambahan_waktu_babak_1' => 1,
            'tambahan_waktu_babak_2' => 3,
            'bukti_foto' => [
                UploadedFile::fake()->create('papan-skor.jpg', 120, 'image/jpeg'),
            ],
            'kartu' => [
                [
                    'nama_pemain' => 'Andi Wijaya',
                    'nomor_punggung' => '8',
                    'nama_tim' => 'Persib U-21',
                    'jenis_kartu' => 'Kuning',
                    'menit' => 34,
                    'alasan' => 'Tackle keras',
                ],
                [
                    'nama_pemain' => 'Bima Sakti',
                    'nomor_punggung' => '12',
                    'nama_tim' => 'Persikab U-21',
                    'jenis_kartu' => 'Merah',
                    'menit' => 81,
                    'alasan' => 'Pelanggaran keras terakhir',
                ],
            ],
            'aksi' => 'kirim',
        ])->assertRedirect();

        $ms = $penugasan->laporanWasit()->firstOrFail();
        $this->assertEquals('Terkirim', $ms->status_laporan);
        $this->assertEquals($penugasanAw1?->wasit?->user?->name, $ms->asisten_wasit_1);
        $this->assertEquals($penugasanAw2?->wasit?->user?->name, $ms->asisten_wasit_2);
        $this->assertEquals($penugasanCad?->wasit?->user?->name, $ms->wasit_pengganti);
        $this->assertEquals(3, $ms->skor_akhir_a);
        $this->assertEquals(1, $ms->skor_akhir_b);
        $this->assertCount(1, $ms->fotoBukti);
        $this->actingAs($manager)->get('/match-summary/foto/' . $ms->fotoBukti->first()->id)->assertOk();
        $this->assertDatabaseHas('kartu_pertandingan', [
            'laporan_wasit_id' => $ms->id,
            'nama_pemain' => 'Andi Wijaya',
            'jenis_kartu' => 'Kuning',
        ]);
        $this->assertDatabaseHas('kartu_pertandingan', [
            'laporan_wasit_id' => $ms->id,
            'nama_pemain' => 'Bima Sakti',
            'jenis_kartu' => 'Merah',
        ]);

        // Detail menampilkan kedua kartu & perangkat wasit
        $this->actingAs($manager)->get("/match-summary/{$ms->id}")
            ->assertOk()
            ->assertSee('Eko Prasetyo')
            ->assertSee('Fajar Maulana')
            ->assertSee('Gilang Permana')
            ->assertSee('Andi Wijaya')
            ->assertSee('Bima Sakti');

        // Manager meninjau dan menetapkan Terdokumentasi, serta arsip & PDF tetap berfungsi
        $this->actingAs($manager)->post("/match-summary/{$ms->id}/review", [
            'keputusan' => 'Terdokumentasi',
        ])->assertRedirect();
        $this->assertEquals('Terdokumentasi', $ms->fresh()->status_laporan);
        $this->actingAs($manager)->get('/arsip/match-summary')->assertOk();
        $this->actingAs($manager)->get("/match-summary/{$ms->id}/pdf")->assertOk();

        // Laporan Khusus berbasis Surat Penugasan (termasuk authorization wasit yang tidak ditugaskan)
        $this->actingAs($wasit10)->post('/laporan-khusus', [
            'surat_tugas_id' => $surat3->id,
            'jenis_kejadian' => 'Akses Tidak Sah',
            'tanggal_laporan' => now()->toDateString(),
            'kronologi' => 'Uji akses',
            'tindakan' => 'Uji akses',
        ])->assertForbidden();

        $this->actingAs($wasit1)->get('/laporan-khusus/create')->assertOk()->assertSee($surat3->nama_pertandingan);
        $this->actingAs($wasit1)->post('/laporan-khusus', [
            'surat_tugas_id' => $surat3->id,
            'jenis_kejadian' => 'Insiden Lapangan',
            'tanggal_laporan' => now()->toDateString(),
            'kronologi' => 'Terjadi pelanggaran berat di menit 80.',
            'tindakan' => 'Kartu merah langsung diberikan.',
            'lampiran' => [UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf')],
        ])->assertRedirect();

        $this->assertDatabaseHas('laporan_khusus', [
            'surat_tugas_id' => $surat3->id,
            'jenis_kejadian' => 'Insiden Lapangan',
        ]);
        $lk = LaporanKhusus::where('jenis_kejadian', 'Insiden Lapangan')->first();
        $this->assertCount(1, $lk->lampiran);
        $this->actingAs($manager)->get("/laporan-khusus/{$lk->id}")->assertOk()->assertSee($surat3->nama_pertandingan);

        // Report RPT-01, RPT-02, RPT-03 & Export PDF
        $this->actingAs($manager)->get('/report/penugasan')->assertOk();
        $this->actingAs($manager)->get('/report/penugasan/pdf')->assertOk();
        $this->actingAs($wasit1)->get('/report/match-summary')->assertOk();
        $this->actingAs($wasit1)->get('/report/match-summary/pdf')->assertOk();
        $this->actingAs($manager)->get('/report/laporan-khusus/pdf')->assertOk();
    }

    public function test_surat_tugas_manual_dan_match_summary_tanpa_master_pertandingan(): void
    {
        $manager = User::where('email', 'manager@awapsi.test')->first();
        $ketua = User::where('email', 'ketua@awapsi.test')->first();
        $wasitUtama = User::where('email', 'wasit2@awapsi.test')->first();
        $asisten1 = User::where('email', 'wasit4@awapsi.test')->first();
        $wasitLain = User::where('email', 'wasit10@awapsi.test')->first();

        $tglBaru = now()->addDays(40)->toDateString();

        // Test Case 1: Admin/Manager membuat Surat Penugasan dengan nama pertandingan manual baru
        $this->actingAs($manager)->post('/surat-tugas', [
            'tanggal_pembuatan' => now()->toDateString(),
            'memperhatikan' => 'Statuta PSSI Edisi Tahun 2025',
            'nama_pertandingan' => 'Persib U-20 vs Persija U-20',
            'tanggal_mulai' => $tglBaru,
            'tanggal_selesai' => $tglBaru,
            'tempat_penugasan' => 'Stadion Si Jalak Harupat, Kutawaringin',
            'aksi' => 'ajukan',
            'penugasan' => [
                [
                    'wasit_id' => $wasitUtama->wasit->id,
                    'peran_wasit' => 'Wasit Utama',
                ],
                [
                    'wasit_id' => $asisten1->wasit->id,
                    'peran_wasit' => 'Asisten Wasit 1',
                ],
            ],
        ])->assertRedirect();

        $surat = SuratTugas::where('nama_pertandingan', 'Persib U-20 vs Persija U-20')->firstOrFail();
        $this->assertEquals('Diajukan', $surat->status_surat);

        // Ketua menyetujui & Manager menerbitkan
        $this->actingAs($ketua)->post("/verifikasi/{$surat->id}/proses", [
            'keputusan' => 'Disetujui',
            'catatan' => 'Disetujui.',
        ])->assertRedirect('/verifikasi');

        $surat->refresh();
        $this->assertEquals('Terbit', $surat->status_surat);

        $penugasanUtama = $surat->penugasan()->where('peran_wasit', 'Wasit Utama')->firstOrFail();
        $penugasanAsisten = $surat->penugasan()->where('peran_wasit', 'Asisten Wasit 1')->firstOrFail();
        $this->assertNull($penugasanUtama->pertandingan_id);

        // Test Case 4: Authorization - Asisten Wasit & Wasit lain tidak dapat membuat Match Summary
        $this->actingAs($asisten1)->get("/match-summary/create?penugasan_id={$penugasanAsisten->id}")->assertForbidden();
        $this->actingAs($wasitLain)->get("/match-summary/create?penugasan_id={$penugasanUtama->id}")->assertForbidden();

        // Test Case 2: Wasit Utama membuka form Match Summary (tanpa record tabel pertandingan) & menyimpan laporan
        $this->actingAs($wasitUtama)->get("/match-summary/create?penugasan_id={$penugasanUtama->id}")
            ->assertOk()
            ->assertSee('Persib U-20 vs Persija U-20')
            ->assertSee($asisten1->name)
            ->assertDontSee('name="asisten_wasit_1"', false)
            ->assertDontSee('name="skor_akhir_a"', false);

        // Validasi nilai gol negatif ditolak backend
        $this->actingAs($wasitUtama)->post('/match-summary', [
            'penugasan_id' => $penugasanUtama->id,
            'skor_babak_pertama_a' => -1,
            'skor_babak_pertama_b' => 0,
            'skor_babak_kedua_a' => 0,
            'skor_babak_kedua_b' => 0,
        ])->assertSessionHasErrors(['skor_babak_pertama_a']);

        $this->actingAs($wasitUtama)->post('/match-summary', [
            'penugasan_id' => $penugasanUtama->id,
            'nama_tim_a' => 'Persib U-20',
            'nama_tim_b' => 'Persija U-20',
            'skor_babak_pertama_a' => 2,
            'skor_babak_pertama_b' => 2,
            'skor_babak_kedua_a' => 1,
            'skor_babak_kedua_b' => 2,
            'kartu' => [
                [
                    'nama_pemain' => 'Rizky Pratama',
                    'nomor_punggung' => '10',
                    'nama_tim' => 'Persib U-20',
                    'jenis_kartu' => 'Kuning',
                    'menit' => 41,
                    'alasan' => 'Protes berlebihan',
                ],
            ],
            'gol' => [
                [
                    'nama_tim' => 'Persib U-20',
                    'nama_pencetak_gol' => 'Ardian Putra',
                    'menit' => 18,
                    'jenis_gol' => 'Normal',
                ],
            ],
            'aksi' => 'kirim',
        ])->assertRedirect();

        // Test Case 3: Konsistensi data, perhitungan skor otomatis (3-4), & pencegahan duplikasi
        $laporan = $penugasanUtama->laporanWasit()->firstOrFail();
        $this->assertEquals($penugasanUtama->id, $laporan->penugasan_id);
        $this->assertEquals($wasitUtama->wasit->id, $laporan->wasit_id);
        $this->assertEquals($asisten1->name, $laporan->asisten_wasit_1);
        $this->assertNull($laporan->asisten_wasit_2);
        $this->assertEquals(3, $laporan->skor_akhir_a);
        $this->assertEquals(4, $laporan->skor_akhir_b);
        $this->assertEquals('Persib U-20 vs Persija U-20', $laporan->nama_pertandingan);
        $this->assertEquals('Persib U-20', $laporan->nama_tim_a_tampil);
        $this->assertEquals('Persija U-20', $laporan->nama_tim_b_tampil);

        // Tidak boleh membuat duplikat Match Summary pada penugasan yang sama
        $this->actingAs($wasitUtama)->post('/match-summary', [
            'penugasan_id' => $penugasanUtama->id,
            'skor_babak_pertama_a' => 0,
            'skor_babak_pertama_b' => 0,
            'skor_babak_kedua_a' => 0,
            'skor_babak_kedua_b' => 0,
        ])->assertRedirect(route('match-summary.show', $laporan));
        $this->assertEquals(1, \App\Models\LaporanWasit::where('penugasan_id', $penugasanUtama->id)->count());

        // Halaman detail, daftar, arsip, report, dan PDF dapat dirender tanpa error
        $this->actingAs($wasitUtama)->get("/match-summary/{$laporan->id}")
            ->assertOk()
            ->assertSee('Persib U-20 vs Persija U-20')
            ->assertSee('Rizky Pratama');
        $this->actingAs($manager)->get('/match-summary')->assertOk()->assertSee('Persib U-20 vs Persija U-20');
        $this->actingAs($manager)->get('/arsip/match-summary')->assertOk()->assertSee('Persib U-20 vs Persija U-20');
        $this->actingAs($manager)->get('/report/match-summary')->assertOk()->assertSee('Persib U-20 vs Persija U-20');
        $this->actingAs($manager)->get("/match-summary/{$laporan->id}/pdf")->assertOk();
    }

    public function test_pdf_preview_otorisasi_dan_penanganan_kondisi_dokumen(): void
    {
        $manager = User::where('email', 'manager@awapsi.test')->firstOrFail();
        $ketua = User::where('email', 'ketua@awapsi.test')->firstOrFail();

        $suratTerbit = SuratTugas::where('status_surat', 'Terbit')->firstOrFail();
        $penugasanUtama = $suratTerbit->penugasan()->where('peran_wasit', 'Wasit Utama')->with('wasit.user')->firstOrFail();
        $wasitTerkait = $penugasanUtama->wasit->user;
        $assignedWasitIds = $suratTerbit->penugasan()->pluck('wasit_id')->all();
        $wasitLain = User::where('role', 'wasit')
            ->whereHas('wasit', fn ($q) => $q->whereNotIn('id', $assignedWasitIds))
            ->firstOrFail();

        // 1. Surat Tugas Terbit: Ketua, Manager, dan Wasit terkait dapat melihat preview (tanpa DASAR/MEMPERHATIKAN/UNTUK di HTML)
        foreach ([$ketua, $manager, $wasitTerkait] as $actor) {
            $this->actingAs($actor)->get("/surat-tugas/{$suratTerbit->id}")
                ->assertOk()
                ->assertSee('Preview Dokumen Surat Penugasan')
                ->assertSee(route('surat-tugas.pdf.preview', $suratTerbit), false)
                ->assertSee('Buka di Tab Baru')
                ->assertSee('Download PDF')
                ->assertDontSee('>DASAR<', false)
                ->assertDontSee('>MEMPERHATIKAN<', false)
                ->assertDontSee('>UNTUK<', false);

            $res = $this->actingAs($actor)->get("/surat-tugas/{$suratTerbit->id}/pdf/preview")->assertOk();
            $this->assertStringContainsString('application/pdf', (string) $res->headers->get('Content-Type'));
            $this->assertStringContainsString('inline', (string) $res->headers->get('Content-Disposition'));
        }

        // Template PDF tetap memuat DASAR, MEMPERHATIKAN, dan UNTUK
        $pdfHtml = view('pdf.surat-tugas', ['surat' => $suratTerbit->load(['pembuat', 'penugasan.wasit.user'])])->render();
        $this->assertStringContainsString('DASAR', $pdfHtml);
        $this->assertStringContainsString('MEMPERHATIKAN', $pdfHtml);
        $this->assertStringContainsString('UNTUK', $pdfHtml);

        // Wasit lain ditolak mengakses surat maupun preview PDF
        $this->actingAs($wasitLain)->get("/surat-tugas/{$suratTerbit->id}")->assertForbidden();
        $this->actingAs($wasitLain)->get("/surat-tugas/{$suratTerbit->id}/pdf/preview")->assertForbidden();

        // 2. Surat Tugas belum terbit: preview tidak ditampilkan sebagai dokumen resmi
        $suratDraft = SuratTugas::create([
            'created_by' => $manager->id,
            'nama_pertandingan' => 'Uji Draft Preview',
            'tanggal_mulai' => now()->addDays(5)->toDateString(),
            'tanggal_selesai' => now()->addDays(5)->toDateString(),
            'tanggal_pembuatan' => now()->toDateString(),
            'tempat_penugasan' => 'Lapangan Uji',
            'tujuan_penugasan' => 'Uji Draft',
            'status_surat' => 'Draft',
        ]);
        $this->actingAs($manager)->get("/surat-tugas/{$suratDraft->id}")
            ->assertOk()
            ->assertSee('Dokumen PDF belum tersedia.')
            ->assertDontSee('<iframe', false);
        $this->actingAs($manager)->get("/surat-tugas/{$suratDraft->id}/pdf/preview")->assertForbidden();

        // 3. File surat tercatat di DB tetapi hilang di storage
        $suratHilang = SuratTugas::create([
            'created_by' => $manager->id,
            'nomor_surat' => '999/ST-TEST/2026',
            'nama_pertandingan' => 'Uji File Hilang',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->toDateString(),
            'tanggal_pembuatan' => now()->toDateString(),
            'tanggal_terbit' => now()->toDateString(),
            'tempat_penugasan' => 'Lapangan Uji',
            'tujuan_penugasan' => 'Uji File Hilang',
            'file_surat' => 'surat_tugas/tidak-ada-file.pdf',
            'status_surat' => 'Terbit',
        ]);
        $this->actingAs($manager)->get("/surat-tugas/{$suratHilang->id}")
            ->assertOk()
            ->assertSee('File dokumen PDF tidak ditemukan.')
            ->assertDontSee('<iframe', false);
        $this->actingAs($manager)->get("/surat-tugas/{$suratHilang->id}/pdf/preview")->assertNotFound();

        // 4. Match Summary Terdokumentasi: Ketua, Manager, dan Wasit pemilik dapat melihat preview
        $msTerdokumentasi = \App\Models\LaporanWasit::where('status_laporan', 'Terdokumentasi')
            ->with('wasit.user')
            ->firstOrFail();
        $wasitPemilikMs = $msTerdokumentasi->wasit->user;
        $wasitBukanPemilikMs = User::where('role', 'wasit')
            ->where('id', '!=', $wasitPemilikMs->id)
            ->firstOrFail();

        foreach ([$ketua, $manager, $wasitPemilikMs] as $actor) {
            $this->actingAs($actor)->get("/match-summary/{$msTerdokumentasi->id}")
                ->assertOk()
                ->assertSee('Preview Dokumen Match Summary')
                ->assertSee(route('match-summary.pdf.preview', $msTerdokumentasi), false);

            $res = $this->actingAs($actor)->get("/match-summary/{$msTerdokumentasi->id}/pdf/preview")->assertOk();
            $this->assertStringContainsString('application/pdf', (string) $res->headers->get('Content-Type'));
            $this->assertStringContainsString('inline', (string) $res->headers->get('Content-Disposition'));
        }

        // Wasit lain ditolak mengakses Match Summary & preview PDF-nya
        $this->actingAs($wasitBukanPemilikMs)->get("/match-summary/{$msTerdokumentasi->id}")->assertForbidden();
        $this->actingAs($wasitBukanPemilikMs)->get("/match-summary/{$msTerdokumentasi->id}/pdf/preview")->assertForbidden();

        // 5. Match Summary berstatus Draft: dokumen PDF belum tersedia
        $suratUntukDraftMs = SuratTugas::where('status_surat', 'Terbit')
            ->whereHas('penugasan', fn ($q) => $q->where('peran_wasit', 'Wasit Utama')->doesntHave('laporanWasit'))
            ->firstOrFail();
        $penugasanKosong = $suratUntukDraftMs->penugasan()->where('peran_wasit', 'Wasit Utama')->firstOrFail();
        $msDraft = \App\Models\LaporanWasit::create([
            'penugasan_id' => $penugasanKosong->id,
            'wasit_id' => $penugasanKosong->wasit_id,
            'skor_babak_pertama_a' => 0,
            'skor_babak_pertama_b' => 0,
            'skor_babak_kedua_a' => 0,
            'skor_babak_kedua_b' => 0,
            'skor_akhir_a' => 0,
            'skor_akhir_b' => 0,
            'status_laporan' => 'Draft',
        ]);
        $this->actingAs($manager)->get("/match-summary/{$msDraft->id}")
            ->assertOk()
            ->assertSee('Dokumen PDF belum tersedia.')
            ->assertDontSee('<iframe', false);
        $this->actingAs($manager)->get("/match-summary/{$msDraft->id}/pdf/preview")->assertNotFound();
    }

    public function test_global_search_dan_dynamic_pagination_seluruh_modul_serta_otorisasi(): void
    {
        $manager = User::where('email', 'manager@awapsi.test')->firstOrFail();
        $ketua = User::where('email', 'ketua@awapsi.test')->firstOrFail();
        $wasit1 = User::where('email', 'wasit1@awapsi.test')->firstOrFail();
        $wasit2 = User::where('email', 'wasit2@awapsi.test')->firstOrFail();

        // Buat data tambahan agar total SuratTugas > 6 untuk menguji per_page=5, 10, 25, 50
        for ($i = 1; $i <= 6; $i++) {
            SuratTugas::create([
                'created_by' => $manager->id,
                'nomor_surat' => "80{$i}/ST-PAG/2026",
                'nama_pertandingan' => "Turnamen Uji Pagination #{$i}",
                'tanggal_mulai' => now()->addDays($i)->toDateString(),
                'tanggal_selesai' => now()->addDays($i)->toDateString(),
                'tanggal_pembuatan' => now()->toDateString(),
                'tanggal_terbit' => now()->toDateString(),
                'tempat_penugasan' => "Stadion Uji {$i}",
                'tujuan_penugasan' => "Tujuan Uji {$i}",
                'status_surat' => 'Terbit',
            ]);
        }

        // Test A: Dynamic Pagination (5, 10, 25, 50) pada Arsip Surat
        $totalSurat = SuratTugas::count();
        $this->assertGreaterThan(6, $totalSurat);

        $res5 = $this->actingAs($manager)->get('/arsip/surat?per_page=5')->assertOk();
        $res5->assertSee('Showing')->assertSee((string) $totalSurat)->assertDontSee('Menampilkan 1');
        $this->assertCount(5, $res5->viewData('suratList')->items());

        $res10 = $this->actingAs($manager)->get('/arsip/surat?per_page=10')->assertOk();
        $this->assertLessThanOrEqual(10, count($res10->viewData('suratList')->items()));

        $res25 = $this->actingAs($manager)->get('/arsip/surat?per_page=25')->assertOk();
        $this->assertCount(min(25, $totalSurat), $res25->viewData('suratList')->items());

        $res50 = $this->actingAs($manager)->get('/arsip/surat?per_page=50')->assertOk();
        $this->assertCount(min(50, $totalSurat), $res50->viewData('suratList')->items());

        // Test B: Search Surat Penugasan berdasarkan nama pertandingan, nomor surat, wasit
        $this->actingAs($manager)->get('/arsip/surat?q=Persib+Bandung+vs+Persija+Jakarta')
            ->assertOk()
            ->assertSee('Persib Bandung vs Persija Jakarta')
            ->assertDontSee('Turnamen Uji Pagination #1');

        $this->actingAs($manager)->get('/arsip/surat?q=801%2FST-PAG%2F2026')
            ->assertOk()
            ->assertSee('Turnamen Uji Pagination #1');

        $this->actingAs($manager)->get('/surat-tugas?q=' . urlencode($wasit1->name))
            ->assertOk()
            ->assertDontSee('Rekap Beban Penugasan Wasit');

        // Test C: Search Match Summary melalui relasi SuratTugas, nama tim, & wasit utama
        $this->actingAs($manager)->get('/match-summary?q=Persib+Bandung+vs+Persija+Jakarta')
            ->assertOk()
            ->assertSee('Persib Bandung vs Persija Jakarta');

        $this->actingAs($manager)->get('/arsip/match-summary?q=PSKC+Cimahi')
            ->assertOk()
            ->assertSee('Liga Askab PSSI Kab. Bandung Pekan 2');

        $this->actingAs($manager)->get('/report/match-summary?q=' . urlencode($wasit1->name))
            ->assertOk();

        // Test D: Search Laporan Khusus berdasarkan pertandingan, jenis insiden, dan pelapor
        $suratTerbit = SuratTugas::where('nomor_surat', '001/ST-WASIT/AWAPSI-KBD/XI/2026')->firstOrFail();
        \App\Models\LaporanKhusus::create([
            'user_id' => $wasit2->id,
            'surat_tugas_id' => $suratTerbit->id,
            'jenis_kejadian' => 'Kericuhan Suporter Khusus Uji',
            'kronologi' => 'Uji pencarian laporan khusus.',
            'tindakan' => 'Koordinasi keamanan.',
            'tanggal_laporan' => now()->toDateString(),
            'status_laporan' => 'Dilaporkan',
        ]);

        $this->actingAs($manager)->get('/laporan-khusus?q=Kericuhan+Suporter+Khusus+Uji')
            ->assertOk()
            ->assertSee('Kericuhan Suporter Khusus Uji');

        $this->actingAs($manager)->get('/report/laporan-khusus?q=' . urlencode($wasit2->name))
            ->assertOk()
            ->assertSee('Kericuhan Suporter Khusus Uji');

        // Test E: Integrasi Search + Filter + Pagination + Empty State
        $this->actingAs($manager)->get('/arsip/surat?q=Turnamen+Uji+Pagination&status=Terbit&per_page=5&page=2')
            ->assertOk()
            ->assertSee('Turnamen Uji Pagination');

        $this->actingAs($manager)->get('/arsip/surat?q=KataKunciYangPastiTidakAda12345')
            ->assertOk()
            ->assertSee('Tidak ada data yang sesuai dengan pencarian.');

        // Test F: Authorization - Wasit1 tidak bisa mencari/melihat Laporan Khusus milik Wasit2
        $resWasit1 = $this->actingAs($wasit1)->get('/laporan-khusus?q=Kericuhan+Suporter+Khusus+Uji')
            ->assertOk()
            ->assertSee('Tidak ada data yang sesuai dengan pencarian.');
        $this->assertSame(0, $resWasit1->viewData('laporanList')->total());

        // Halaman Wasit lainnya (Dashboard, Surat Saya, Riwayat, Data Wasit, Notifikasi, Report Penugasan, Verifikasi Ketua)
        $this->actingAs($wasit1)->get('/dashboard?q=Liga&per_page=5')->assertOk();
        $this->actingAs($wasit1)->get('/surat-tugas-saya?q=Liga&per_page=5')->assertOk();
        $this->actingAs($wasit1)->get('/riwayat-penugasan?q=Liga&per_page=5')->assertOk();
        $this->actingAs($manager)->get('/wasit?q=' . urlencode($wasit1->name) . '&per_page=5')->assertOk()->assertSee($wasit1->name);
        $this->actingAs($manager)->get('/notifikasi?per_page=5')->assertOk();
        $this->actingAs($manager)->get('/report/penugasan?q=Liga&per_page=5')->assertOk();
        $this->actingAs($ketua)->get('/verifikasi?q=Liga&per_page=5')
            ->assertOk()
            ->assertDontSee('Keputusan Verifikasi Terbaru');
    }
}
