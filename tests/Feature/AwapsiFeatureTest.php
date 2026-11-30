<?php

namespace Tests\Feature;

use App\Models\Kompetisi;
use App\Models\LaporanKhusus;
use App\Models\Penugasan;
use App\Models\Pertandingan;
use App\Models\Stadion;
use App\Models\SuratTugas;
use App\Models\Tim;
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
        $pertandingan = Pertandingan::where('nomor_pertandingan', 'PTG-2026-005')->first();
        $wasitBerhalangan = User::where('email', 'wasit9@awapsi.test')->first()->wasit;

        // BR-12: Wasit berhalangan ditolak
        $this->actingAs($manager)->post('/surat-tugas', [
            'tanggal_pembuatan' => now()->toDateString(),
            'memperhatikan' => 'Statuta PSSI Edisi 2025',
            'nama_pertandingan' => 'Uji Validasi BR-12',
            'tanggal_mulai' => $pertandingan->tanggal_pertandingan->toDateString(),
            'tanggal_selesai' => $pertandingan->tanggal_pertandingan->toDateString(),
            'tempat_penugasan' => 'Stadion Si Jalak Harupat',
            'tujuan_penugasan' => 'Uji Validasi BR-12',
            'penugasan' => [[
                'pertandingan_id' => $pertandingan->id,
                'wasit_id' => $wasitBerhalangan->id,
                'peran_wasit' => 'Wasit Utama',
            ]],
        ])->assertSessionHasErrors('penugasan.0');

        // BR-13: Buat pertandingan baru di waktu yang sama dengan PTG-2026-005 & tugaskan wasit1 yang sudah bertugas di PTG-2026-005
        $ptgBentrok = Pertandingan::create([
            'kompetisi_id' => Kompetisi::first()->id,
            'stadion_id' => Stadion::first()->id,
            'tim_a_id' => Tim::first()->id,
            'tim_b_id' => Tim::skip(1)->first()->id,
            'nomor_pertandingan' => 'PTG-BENTROK-001',
            'tanggal_pertandingan' => $pertandingan->tanggal_pertandingan->toDateString(),
            'jam_kick_off' => '15:30:00',
            'estimasi_selesai' => '17:30:00',
        ]);
        $wasit1 = User::where('email', 'wasit1@awapsi.test')->first()->wasit;

        $this->actingAs($manager)->post('/surat-tugas', [
            'tanggal_pembuatan' => now()->toDateString(),
            'memperhatikan' => 'Statuta PSSI Edisi 2025',
            'nama_pertandingan' => 'Uji Bentrok Jadwal BR-13',
            'tanggal_mulai' => $pertandingan->tanggal_pertandingan->toDateString(),
            'tanggal_selesai' => $pertandingan->tanggal_pertandingan->toDateString(),
            'tempat_penugasan' => 'Stadion Sabilulungan',
            'tujuan_penugasan' => 'Uji Bentrok Jadwal BR-13',
            'penugasan' => [[
                'pertandingan_id' => $ptgBentrok->id,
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
        $ptgBaru = Pertandingan::create([
            'kompetisi_id' => Kompetisi::first()->id,
            'stadion_id' => Stadion::first()->id,
            'tim_a_id' => Tim::first()->id,
            'tim_b_id' => Tim::skip(1)->first()->id,
            'nomor_pertandingan' => 'PTG-ALUR-999',
            'tanggal_pertandingan' => $tglMatch,
            'jam_kick_off' => '15:00:00',
            'estimasi_selesai' => '17:00:00',
        ]);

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

        // Cari penugasan wasit1 pada pertandingan 4 (yang belum punya Match Summary)
        $ptg4 = Pertandingan::where('nomor_pertandingan', 'PTG-2026-004')->first();
        $penugasan = Penugasan::where('pertandingan_id', $ptg4->id)
            ->where('wasit_id', $wasit1->wasit->id)
            ->firstOrFail();

        // AC-11 / BR-06: Wasit10 ditolak membuat Match Summary untuk penugasan wasit1
        $this->actingAs($wasit10)->get("/match-summary/create?penugasan_id={$penugasan->id}")->assertForbidden();

        // Asisten Wasit 1 pada pertandingan yang sama juga ditolak membuat Match Summary (khusus Wasit Utama)
        $penugasanAsisten = Penugasan::where('pertandingan_id', $ptg4->id)
            ->where('peran_wasit', 'Asisten Wasit 1')
            ->firstOrFail();
        $asistenUser = $penugasanAsisten->wasit->user;
        $this->actingAs($asistenUser)->get("/match-summary/create?penugasan_id={$penugasanAsisten->id}")->assertForbidden();

        // Validasi tim pada kartu harus tim yang bertanding
        $timLain = Tim::whereNotIn('id', [$ptg4->tim_a_id, $ptg4->tim_b_id])->firstOrFail();
        $this->actingAs($wasit1)->post('/match-summary', [
            'penugasan_id' => $penugasan->id,
            'asisten_wasit_1' => 'Eko Prasetyo',
            'asisten_wasit_2' => 'Fajar Maulana',
            'skor_akhir_a' => 2,
            'skor_akhir_b' => 0,
            'kartu' => [[
                'nama_pemain' => 'Pemain Tim Luar',
                'tim_id' => $timLain->id,
                'jenis_kartu' => 'Kuning',
                'menit' => 15,
            ]],
        ])->assertSessionHasErrors('kartu.0.tim_id');

        // Wasit1 (Wasit Utama) membuat dan mengirim Match Summary dengan perangkat wasit & foto bukti
        $this->actingAs($wasit1)->post('/match-summary', [
            'penugasan_id' => $penugasan->id,
            'asisten_wasit_1' => 'Eko Prasetyo',
            'asisten_wasit_2' => 'Fajar Maulana',
            'wasit_pengganti' => 'Gilang Permana',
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
                    'tim_id' => $ptg4->tim_a_id,
                    'jenis_kartu' => 'Kuning',
                    'menit' => 34,
                    'alasan' => 'Tackle keras',
                ],
                [
                    'nama_pemain' => 'Bima Sakti',
                    'nomor_punggung' => '12',
                    'tim_id' => $ptg4->tim_b_id,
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

        // Laporan Khusus dengan upload bukti lampiran
        $this->actingAs($wasit1)->post('/laporan-khusus', [
            'pertandingan_id' => $ptg4->id,
            'jenis_kejadian' => 'Insiden Lapangan',
            'tanggal_laporan' => now()->toDateString(),
            'kronologi' => 'Terjadi pelanggaran berat di menit 80.',
            'tindakan' => 'Kartu merah langsung diberikan.',
            'lampiran' => [UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf')],
        ])->assertRedirect();

        $this->assertDatabaseHas('laporan_khusus', ['jenis_kejadian' => 'Insiden Lapangan']);
        $lk = LaporanKhusus::where('jenis_kejadian', 'Insiden Lapangan')->first();
        $this->assertCount(1, $lk->lampiran);

        // Report RPT-01, RPT-02, RPT-03 & Export PDF
        $this->actingAs($manager)->get('/report/penugasan')->assertOk();
        $this->actingAs($manager)->get('/report/penugasan/pdf')->assertOk();
        $this->actingAs($wasit1)->get('/report/match-summary')->assertOk();
        $this->actingAs($wasit1)->get('/report/match-summary/pdf')->assertOk();
        $this->actingAs($manager)->get('/report/laporan-khusus/pdf')->assertOk();
    }
}
