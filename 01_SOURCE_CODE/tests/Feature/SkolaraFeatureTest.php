<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkolaraFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_page_loads(): void
    {
        $this->get('/login')->assertStatus(200)->assertSee('SKOLARA');
    }

    public function test_admin_can_access_all_modules(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $routes = [
            '/dashboard',
            '/profile',
            '/tahun-ajaran',
            '/guru',
            '/kelas',
            '/siswa',
            '/mapel',
            '/jadwal',
            '/absensi',
            '/absensi/create',
            '/nilai',
            '/nilai/create',
            '/catatan-wali',
            '/pengumuman',
            '/rapor',
            '/laporan',
        ];

        foreach ($routes as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }
    }

    public function test_guru_can_access_guru_modules_and_blocked_from_admin_master(): void
    {
        $guru = User::where('role', 'guru')->firstOrFail();

        $this->actingAs($guru)->get('/dashboard')->assertStatus(200);
        $this->actingAs($guru)->get('/jadwal')->assertStatus(200);
        $this->actingAs($guru)->get('/absensi')->assertStatus(200);
        $this->actingAs($guru)->get('/nilai')->assertStatus(200);
        $this->actingAs($guru)->get('/catatan-wali')->assertStatus(200);
        $this->actingAs($guru)->get('/rapor')->assertStatus(200);
        $this->actingAs($guru)->get('/laporan')->assertStatus(200);

        $this->actingAs($guru)->get('/guru')->assertStatus(403);
        $this->actingAs($guru)->get('/siswa')->assertStatus(403);
    }

    public function test_siswa_can_access_student_pages_and_blocked_from_admin_guru(): void
    {
        $siswaUser = User::where('role', 'siswa')->firstOrFail();

        $this->actingAs($siswaUser)->get('/dashboard')->assertStatus(200);
        $this->actingAs($siswaUser)->get('/jadwal')->assertStatus(200);
        $this->actingAs($siswaUser)->get('/absensi')->assertStatus(200);
        $this->actingAs($siswaUser)->get('/nilai')->assertStatus(200);
        $this->actingAs($siswaUser)->get('/pengumuman')->assertStatus(200);
        $this->actingAs($siswaUser)->get('/rapor')->assertStatus(200);

        $this->actingAs($siswaUser)->get('/guru')->assertStatus(403);
        $this->actingAs($siswaUser)->get('/laporan')->assertStatus(403);
        $this->actingAs($siswaUser)->get('/absensi/create')->assertStatus(403);
    }

    public function test_rapor_pdf_and_csv_exports_work(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $siswa = Siswa::firstOrFail();

        $pdfResponse = $this->actingAs($admin)->get("/rapor/{$siswa->id}/pdf");
        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $pdfResponse->headers->get('content-type'));

        $csvResponse = $this->actingAs($admin)->get('/laporan/nilai?format=csv');
        $csvResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', $csvResponse->headers->get('content-type'));
    }
}
