<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test that all 4 mandatory navigation menu routes are accessible.
     */
    public function test_all_four_mandatory_menu_routes_are_accessible(): void
    {
        // Menu 1: Beranda / Home
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('NexaTech')
            ->assertSee('Beranda');

        // Menu 2: Tentang Kami
        $this->get(route('about'))
            ->assertStatus(200)
            ->assertSee('Tentang NexaTech Solutions');

        // Menu 3: Layanan (Objek Utama)
        $this->get(route('services.index'))
            ->assertStatus(200)
            ->assertSee('Katalog Layanan');

        // Menu 4: Kontak
        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertSee('Kontak Kami');
    }

    /**
     * Test that the services catalog displays paginated seeded services with required attributes.
     */
    public function test_services_catalog_displays_at_least_ten_services(): void
    {
        $this->assertGreaterThanOrEqual(10, Service::count());

        // Page 1 displays first 6 services
        $response = $this->get(route('services.index'));
        $response->assertStatus(200);

        $firstPageServices = Service::orderBy('id', 'asc')->take(6)->get();
        foreach ($firstPageServices as $service) {
            $response->assertSee($service->title);
            $response->assertSee($service->image);
            $response->assertSee($service->category);
        }

        // Page 2 displays remaining services
        $pageTwoResponse = $this->get(route('services.index', ['page' => 2]));
        $pageTwoResponse->assertStatus(200);

        $secondPageServices = Service::orderBy('id', 'asc')->skip(6)->take(6)->get();
        foreach ($secondPageServices as $service) {
            $pageTwoResponse->assertSee($service->title);
            $pageTwoResponse->assertSee($service->image);
            $pageTwoResponse->assertSee($service->category);
        }
    }

    /**
     * Test service detail page displays complete specs.
     */
    public function test_service_detail_page_is_accessible(): void
    {
        $service = Service::firstOrFail();

        $response = $this->get(route('services.show', $service->slug));

        $response->assertStatus(200)
            ->assertSee($service->title)
            ->assertSee($service->category)
            ->assertSee($service->technologies);
    }

    /**
     * Test contact form submission validation and success redirect.
     */
    public function test_contact_form_submission_succeeds(): void
    {
        $response = $this->post(route('contact.send'), [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '08123456789',
            'subject' => 'Konsultasi Cloud Migration',
            'message' => 'Halo, kami ingin memindahkan infrastruktur server kami ke Kubernetes.',
        ]);

        $response->assertSessionHas('success');
        $response->assertRedirect();
    }
}
