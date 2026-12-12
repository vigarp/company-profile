<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@nexatech.id',
            'password' => Hash::make('secret123'),
        ]);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_logout_manually(): void
    {
        $this->post(route('admin.login.process'), [
            'email' => 'admin@nexatech.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('admin.login.process'), [
            'email' => 'admin@nexatech.id',
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_admin_dashboard_shows_summary_counts(): void
    {
        Service::factory()->count(3)->create();
        Article::factory()->count(2)->create();
        Gallery::factory()->count(4)->create();

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Produk &amp; Layanan', false)
            ->assertSee('Total Artikel &amp; Berita', false)
            ->assertSee('Total Foto Galeri', false);
    }

    public function test_admin_can_crud_services_with_image_upload_and_category_validation(): void
    {
        $file = UploadedFile::fake()->image('service.png', 200, 200);

        // Invalid category is rejected
        $this->actingAs($this->admin)
            ->post(route('admin.services.store'), [
                'title' => 'Layanan Tidak Valid',
                'category' => 'Kategori Asal',
                'description' => 'Deskripsi layanan',
                'status' => 'Tersedia',
                'image' => $file,
            ])
            ->assertSessionHasErrors('category');

        // Create valid service
        $this->actingAs($this->admin)
            ->post(route('admin.services.store'), [
                'title' => 'Audit Cloud Enterprise',
                'category' => Service::CATEGORIES[3],
                'description' => 'Layanan audit infrastruktur cloud menyeluruh.',
                'technologies' => 'AWS, Docker, Terraform',
                'status' => 'Tersedia',
                'features_text' => "Audit Biaya\nKeamanan Jaringan",
                'is_active' => 1,
                'image' => UploadedFile::fake()->image('cloud.png', 200, 200),
            ])
            ->assertRedirect(route('admin.services.index'));

        $service = Service::where('title', 'Audit Cloud Enterprise')->firstOrFail();
        $this->assertStringStartsWith('/images/uploads/upload-', $service->image);
        $this->assertFileExists(public_path(ltrim($service->image, '/')));
        $this->assertSame(['Audit Biaya', 'Keamanan Jaringan'], $service->features);

        $uploadedPath = public_path(ltrim($service->image, '/'));

        // Update service
        $this->actingAs($this->admin)
            ->put(route('admin.services.update', $service->id), [
                'title' => 'Audit Cloud Enterprise Pro',
                'category' => Service::CATEGORIES[3],
                'description' => 'Deskripsi diperbarui.',
                'technologies' => 'AWS, Kubernetes',
                'status' => 'Tersedia',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'title' => 'Audit Cloud Enterprise Pro',
        ]);

        // Delete service & ensure uploaded image is removed
        $this->actingAs($this->admin)
            ->delete(route('admin.services.destroy', $service->id))
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
        $this->assertFileDoesNotExist($uploadedPath);
    }

    public function test_admin_can_export_services_pdf(): void
    {
        Service::factory()->count(2)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.services.pdf'));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }

    public function test_admin_can_crud_articles_and_public_can_view_published_articles(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.articles.store'), [
                'title' => 'Transformasi Digital 2026',
                'author' => 'Admin NexaTech',
                'content' => 'Konten artikel transformasi digital.',
                'status' => 'Terbit',
                'image' => UploadedFile::fake()->image('article.jpg', 200, 200),
            ])
            ->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Transformasi Digital 2026')->firstOrFail();
        $uploadedPath = public_path(ltrim($article->image, '/'));
        $this->assertFileExists($uploadedPath);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Transformasi Digital 2026');

        $this->get(route('articles.show', $article->slug))
            ->assertOk()
            ->assertSee('Konten artikel transformasi digital.');

        $this->actingAs($this->admin)
            ->put(route('admin.articles.update', $article->id), [
                'title' => 'Transformasi Digital 2026 Updated',
                'author' => 'Admin NexaTech',
                'content' => 'Isi diperbarui.',
                'status' => 'Terbit',
            ])
            ->assertRedirect(route('admin.articles.index'));

        $this->actingAs($this->admin)
            ->delete(route('admin.articles.destroy', $article->id))
            ->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
        $this->assertFileDoesNotExist($uploadedPath);
    }

    public function test_admin_can_crud_galleries_and_public_can_view_gallery(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.galleries.store'), [
                'title' => 'Dokumentasi Tim Engineering',
                'description' => 'Foto kegiatan sprint review.',
                'image' => UploadedFile::fake()->image('gallery.png', 200, 200),
            ])
            ->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::where('title', 'Dokumentasi Tim Engineering')->firstOrFail();
        $uploadedPath = public_path(ltrim($gallery->image, '/'));
        $this->assertFileExists($uploadedPath);

        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('Dokumentasi Tim Engineering');

        $this->actingAs($this->admin)
            ->put(route('admin.galleries.update', $gallery->id), [
                'title' => 'Dokumentasi Tim Engineering Baru',
                'description' => 'Deskripsi baru.',
            ])
            ->assertRedirect(route('admin.galleries.index'));

        $this->actingAs($this->admin)
            ->delete(route('admin.galleries.destroy', $gallery->id))
            ->assertRedirect(route('admin.galleries.index'));

        $this->assertDatabaseMissing('galleries', ['id' => $gallery->id]);
        $this->assertFileDoesNotExist($uploadedPath);
    }

    public function test_admin_can_update_company_profile_and_it_reflects_on_about_page(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.profile.update'), [
                'name' => 'NexaTech Solutions Indonesia',
                'tagline' => 'Inovasi Tanpa Batas',
                'about' => 'Perusahaan teknologi terdepan di Indonesia.',
                'vision' => 'Menjadi pemimpin industri IT.',
                'mission' => "Kualitas terbaik\nPelayanan cepat",
                'address' => 'Jakarta Selatan',
                'phone' => '021-5551234',
                'email' => 'hello@nexatech.id',
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $this->assertDatabaseHas('company_profiles', [
            'name' => 'NexaTech Solutions Indonesia',
            'email' => 'hello@nexatech.id',
        ]);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Tentang NexaTech Solutions Indonesia')
            ->assertSee('Inovasi Tanpa Batas');

        $this->assertSame(1, CompanyProfile::count());
    }
}
