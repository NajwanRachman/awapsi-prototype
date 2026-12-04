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

    public function test_alur_lengkap_surat_tugas_verifikasi_revisi_penerbitan_dan_pdf(): void
    {
        $manager = User::where('email', 'manager@awapsi.test')->first();
        $ketua = User::where('email', 'ketua@awapsi.test')->first();
        $wasit2 = User::where('email', 'wasit2@awapsi.test')->first();
        $wasit10 = User::where('email', 'wasit10@awapsi.test')->first();

        $tglMatch = now()->addDays(20)->toDateString();

        // Manager buat Draft tanpa input pertandingan_id (input nama pertandingan manual & otomatis generate UNTUK)
        $this->actingAs($manager)->post('/surat-tugas', [
            'tanggal_pembuatan' => now()->toDateString(),
            'memperhatikan' => 'Statuta PSSI Edisi Tahun 2025',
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
        $this->assertEquals('Disetujui', $surat->fresh()->status_surat);

        // Manager terbitkan surat resmi + generate PDF
        $this->actingAs($manager)->post("/surat-tugas/{$surat->id}/terbitkan")->assertRedirect();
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
        $this->actingAs($manager)->get('/surat-tugas')->assertOk()->assertSee('Rekap Beban Penugasan Wasit');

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

        // Wasit1 (Wasit Utama) membuat dan mengirim Match Summary dengan perangkat wasit & foto bukti
        $this->actingAs($wasit1)->post('/match-summary', [
            'penugasan_id' => $penugasan->id,
            'asisten_wasit_1' => 'Eko Prasetyo',
            'asisten_wasit_2' => 'Fajar Maulana',
            'wasit_pengganti' => 'Gilang Permana',
            'nama_tim_a' => 'Persib U-21',
            'nama_tim_b' => 'Persikab U-21',
            'skor_babak_pertama_a' => 1,
            'skor_babak_pertama_b' => 0,
            'skor_babak_kedua_a' => 2,
            'skor_babak_kedua_b' => 0,
            'skor_akhir_a' => 2,
            'skor_akhir_b' => 0,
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
        $this->assertEquals('Eko Prasetyo', $ms->asisten_wasit_1);
        $this->assertEquals('Fajar Maulana', $ms->asisten_wasit_2);
        $this->assertEquals('Gilang Permana', $ms->wasit_pengganti);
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

        $this->actingAs($manager)->post("/surat-tugas/{$surat->id}/terbitkan")->assertRedirect();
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
            ->assertSee($asisten1->name);

        $this->actingAs($wasitUtama)->post('/match-summary', [
            'penugasan_id' => $penugasanUtama->id,
            'asisten_wasit_1' => $asisten1->name,
            'asisten_wasit_2' => 'Asisten Manual 2',
            'nama_tim_a' => 'Persib U-20',
            'nama_tim_b' => 'Persija U-20',
            'skor_akhir_a' => 2,
            'skor_akhir_b' => 1,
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

        // Test Case 3: Konsistensi data & pencegahan duplikasi
        $laporan = $penugasanUtama->laporanWasit()->firstOrFail();
        $this->assertEquals($penugasanUtama->id, $laporan->penugasan_id);
        $this->assertEquals($wasitUtama->wasit->id, $laporan->wasit_id);
        $this->assertEquals('Persib U-20 vs Persija U-20', $laporan->nama_pertandingan);
        $this->assertEquals('Persib U-20', $laporan->nama_tim_a_tampil);
        $this->assertEquals('Persija U-20', $laporan->nama_tim_b_tampil);

        // Tidak boleh membuat duplikat Match Summary pada penugasan yang sama
        $this->actingAs($wasitUtama)->post('/match-summary', [
            'penugasan_id' => $penugasanUtama->id,
            'asisten_wasit_1' => $asisten1->name,
            'asisten_wasit_2' => 'Asisten Manual 2',
            'skor_akhir_a' => 0,
            'skor_akhir_b' => 0,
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
}
