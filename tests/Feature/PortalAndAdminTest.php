<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Innovation;
use App\Models\Material;
use App\Models\User;
use App\Models\VisitLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalAndAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_portal_and_ikanlele_pages_load_properly(): void
    {
        $this->get('/')->assertOk()->assertSee('IKAN LELE');
        $this->get('/ikanlele')->assertOk()->assertSee('Edukasi Mata');
        $this->get('/ikanlele/materi')->assertOk()->assertSee('Katarak');

        $category = Category::query()->where('slug', 'edukasi-mata')->firstOrFail();
        $this->get('/ikanlele/kategori/'.$category->slug)->assertOk()->assertSee('Katarak');

        $material = Material::query()->where('slug', 'katarak')->firstOrFail();
        $beforeClicks = $material->clicks_count;

        $this->get('/ikanlele/materi/'.$material->slug)->assertOk()->assertSee('Katarak');

        $this->assertSame($beforeClicks + 1, $material->fresh()->clicks_count);
    }

    public function test_qr_redirect_records_qr_scan_and_redirects(): void
    {
        $this->get('/ikanlele/q/portal')
            ->assertRedirect(route('ikanlele.home'));

        $this->assertDatabaseHas('visit_logs', [
            'source' => 'qr_scan',
            'category_id' => null,
        ]);

        $mata = Category::query()->where('qr_code', 'mata')->firstOrFail();

        $this->get('/ikanlele/q/mata')
            ->assertRedirect(route('ikanlele.category', $mata->slug));

        $this->assertTrue(
            VisitLog::query()->where('source', 'qr_scan')->where('category_id', $mata->id)->exists()
        );
    }

    public function test_admin_requires_authentication_and_can_access_features(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $this->post('/login', [
            'username' => 'kalamangna',
            'password' => 'Syazani',
        ])->assertRedirect('/admin');

        $this->post('/logout')->assertRedirect(route('ikanlele.home'));

        $admin = User::query()->where('username', 'kalamangna')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dasbor Statistik');

        $this->actingAs($admin)
            ->get('/admin/qr/portal/svg')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml');

        $this->actingAs($admin)
            ->get('/admin/qr/portal/png')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $category = Category::query()->where('qr_code', 'mata')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/categories/'.$category->id.'/qr/png')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->actingAs($admin)
            ->post('/admin/categories', [
                'name' => 'Edukasi Gigi dan Mulut',
                'qr_code' => 'gigi-mulut',
                'description' => 'Panduan perawatan gigi',
                'sort_order' => 27,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['qr_code' => 'gigi-mulut']);

        $this->actingAs($admin)
            ->post('/admin/materials', [
                'category_id' => $category->id,
                'title' => 'Perawatan Pasca Operasi Katarak',
                'type' => 'leaflet',
                'description' => 'Panduan pasien setelah tindakan',
                'is_active' => 1,
                'items' => [
                    [
                        'label' => 'Halaman 1',
                        'input_mode' => 'external',
                        'external_url' => 'https://drive.google.com/file/d/1tnNVNy8ZPi1erPrciRqURsdI4VvbYJ6A/view',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.materials.index'));

        $this->assertDatabaseHas('materials', ['title' => 'Perawatan Pasca Operasi Katarak']);

        $this->actingAs($admin)
            ->post('/admin/innovations', [
                'title' => 'SAPA LANSIA TEST',
                'subtitle' => 'Layanan Ramah Lanjut Usia',
                'description' => 'Pendampingan khusus pasien lanjut usia.',
                'target_url' => 'https://rsud.sinjaikab.go.id',
                'is_external' => 1,
                'is_active' => 1,
                'sort_order' => 2,
            ])
            ->assertRedirect(route('admin.innovations.index'));

        $this->get('/')->assertOk()->assertSee('IKAN LELE')->assertSee('SAPA LANSIA TEST');

        $sapa = Innovation::query()->where('title', 'SAPA LANSIA TEST')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/users', [
                'name' => 'Admin Sapa Lansia',
                'username' => 'admin_sapa',
                'password' => 'rahasia123',
                'role' => 'innovation_admin',
                'innovation_id' => $sapa->id,
            ])
            ->assertRedirect(route('admin.users.index'));

        $sapaAdmin = User::query()->where('username', 'admin_sapa')->firstOrFail();

        $this->actingAs($sapaAdmin)->get('/admin')->assertOk()->assertSee('SAPA LANSIA');
        $this->actingAs($sapaAdmin)->get('/admin/innovations/'.$sapa->id.'/edit')->assertOk();
        $this->actingAs($sapaAdmin)->get('/admin/categories')->assertForbidden();
        $this->actingAs($sapaAdmin)->get('/admin/materials')->assertForbidden();
        $this->actingAs($sapaAdmin)->get('/admin/reports')->assertForbidden();
        $this->actingAs($sapaAdmin)->get('/admin/activity-logs')->assertForbidden();
        $this->actingAs($sapaAdmin)->get('/admin/users')->assertForbidden();
        $this->actingAs($sapaAdmin)->get('/admin/settings')->assertForbidden();

        $ikanLele = Innovation::query()->where('slug', 'ikan-lele')->firstOrFail();
        $this->actingAs($sapaAdmin)->get('/admin/innovations/'.$ikanLele->id.'/edit')->assertForbidden();
        $this->actingAs($sapaAdmin)->patch('/admin/innovations/'.$ikanLele->id.'/toggle-status')->assertForbidden();
        $this->actingAs($sapaAdmin)->delete('/admin/innovations/'.$sapa->id)->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin/reports/pdf')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }
}
