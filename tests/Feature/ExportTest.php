<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\JadwalKuliah;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ExportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $mahasiswaUser;

    private Mahasiswa $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();

        $menuMahasiswa = Permission::create(['name' => 'menu-mahasiswa']);
        $menuJadwal = Permission::create(['name' => 'menu-jadwal-kuliah']);
        $menuKrs = Permission::create(['name' => 'menu-krs']);

        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->givePermissionTo([$menuMahasiswa, $menuJadwal, $menuKrs]);

        $mahasiswaRole = Role::create(['name' => 'mahasiswa', 'guard_name' => 'web']);
        $mahasiswaRole->givePermissionTo([$menuMahasiswa, $menuKrs]);

        $this->admin = User::factory()->create(['name' => 'Admin Akademik']);
        $this->admin->assignRole('admin');

        $this->mahasiswaUser = User::factory()->create(['name' => 'Mahasiswa KRS']);
        $this->mahasiswaUser->assignRole('mahasiswa');

        $kelas = Kelas::create([
            'nama_kelas' => 'ASE11',
            'angkatan' => 2026,
            'jurusan' => 'Informatika',
        ]);

        $this->mahasiswa = Mahasiswa::create([
            'nim' => '20260001',
            'nama' => 'Alya Putri',
            'jurusan' => 'Informatika',
            'email' => 'alya@example.test',
            'angkatan' => 2026,
            'kelas_id' => $kelas->id,
        ]);

        $mataKuliah = MataKuliah::create([
            'kode' => 'IF101',
            'nama_mata_kuliah' => 'Algoritma dan Pemrograman',
            'sks' => 3,
            'semester' => 1,
        ]);

        $dosen = Dosen::create([
            'nidn' => '0101010101',
            'nama' => 'Dr. Budi Santoso',
            'bidang_keahlian' => 'Informatika',
            'email' => 'budi@example.test',
            'no_telepon' => '08123456789',
        ]);

        $ruangan = Ruangan::create([
            'kode_ruangan' => 'R101',
            'nama' => 'Ruang 101',
            'gedung' => 'Gedung A',
            'kapasitas' => 40,
            'is_lab' => false,
        ]);

        JadwalKuliah::create([
            'kelas_id' => $kelas->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'dosen_id' => $dosen->id,
            'ruangan_id' => $ruangan->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '09:40:00',
        ]);
    }

    public function test_admin_bisa_export_semua_mahasiswa_pdf(): void
    {
        $response = $this->actingAs($this->admin)->get(route('mahasiswa.export-pdf'));

        $response->assertOk();
        $response->assertDownload('data-mahasiswa.pdf');
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_bisa_export_semua_mahasiswa_excel(): void
    {
        $response = $this->actingAs($this->admin)->get(route('mahasiswa.export-excel'));

        $response->assertOk();
        $response->assertDownload('data-mahasiswa.xlsx');
    }

    public function test_admin_bisa_mencetak_kartu_mahasiswa(): void
    {
        $response = $this->actingAs($this->admin)->get(route('mahasiswa.kartu', $this->mahasiswa));

        $response->assertOk();
        $response->assertDownload('kartu-mahasiswa-20260001.pdf');
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_bisa_mencetak_mahasiswa_dan_jadwal(): void
    {
        $response = $this->actingAs($this->admin)->get(route('mahasiswa.jadwal', $this->mahasiswa));

        $response->assertOk();
        $response->assertDownload('jadwal-mahasiswa-20260001.pdf');
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_bisa_export_jadwal_kuliah_pdf(): void
    {
        $response = $this->actingAs($this->admin)->get(route('jadwal-kuliah.export-pdf'));

        $response->assertOk();
        $response->assertDownload('data-jadwal-kuliah.pdf');
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_bisa_export_jadwal_kuliah_excel(): void
    {
        $response = $this->actingAs($this->admin)->get(route('jadwal-kuliah.export-excel'));

        $response->assertOk();
        $response->assertDownload('data-jadwal-kuliah.xlsx');
    }

    public function test_mahasiswa_bisa_mencetak_krs_sendiri(): void
    {
        Krs::create([
            'user_id' => $this->mahasiswaUser->id,
            'mata_kuliah_id' => MataKuliah::first()->id,
            'tahun_akademik' => config('krs.tahun_akademik'),
            'semester' => config('krs.semester'),
        ]);

        $response = $this->actingAs($this->mahasiswaUser)->get(route('krs.cetak'));

        $response->assertOk();
        $response->assertDownload('krs-'.$this->mahasiswaUser->id.'.pdf');
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_cetak_krs_ditolak_jika_belum_ada_data(): void
    {
        $response = $this->actingAs($this->mahasiswaUser)->get(route('krs.cetak'));

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_mahasiswa_biasa_tidak_boleh_export_data_master(): void
    {
        $this->actingAs($this->mahasiswaUser)
            ->get(route('mahasiswa.export-pdf'))
            ->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login_saat_mencetak_krs(): void
    {
        $this->get(route('krs.cetak'))->assertRedirect(route('login'));
    }
}
