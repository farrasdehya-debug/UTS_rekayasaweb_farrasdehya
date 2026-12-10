<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Photo;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminBackendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_manual_login_and_logout_flow(): void
    {
        $invalid = $this->post(route('login.post'), [
            'email' => 'admin@lensaalam.id',
            'password' => 'wrongpassword',
        ]);
        $invalid->assertSessionHasErrors('email');

        $valid = $this->post(route('login.post'), [
            'email' => 'admin@lensaalam.id',
            'password' => 'password123',
        ]);
        $valid->assertRedirect(route('admin.dashboard'));
        $valid->assertSessionHas('admin_id');

        $dashboard = $this->get(route('admin.dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Dashboard Administrator');

        $logout = $this->post(route('logout'));
        $logout->assertRedirect(route('login'));

        $afterLogout = $this->get(route('admin.dashboard'));
        $afterLogout->assertRedirect(route('login'));
    }

    public function test_admin_can_crud_photo_with_image_upload(): void
    {
        $admin = User::first();
        $session = ['admin_id' => $admin->id, 'admin_name' => $admin->name, 'admin_email' => $admin->email];

        $file = UploadedFile::fake()->image('test-nature.jpg', 800, 600);

        $createResponse = $this->withSession($session)->post(route('admin.photos.store'), [
            'title' => 'Puncak Rinjani Berkabut',
            'location' => 'Lombok, NTB',
            'photographer' => 'Andi Wijaya',
            'category' => 'Lanskap Pegunungan',
            'description' => 'Keindahan puncak Gunung Rinjani di pagi hari yang cerah.',
            'image' => $file,
        ]);

        $createResponse->assertRedirect(route('admin.photos.index'));
        $photo = Photo::where('title', 'Puncak Rinjani Berkabut')->first();
        $this->assertNotNull($photo);
        $this->assertFileExists(public_path('assets/images/' . $photo->image));

        $updateResponse = $this->withSession($session)->put(route('admin.photos.update', $photo), [
            'title' => 'Puncak Rinjani Updated',
            'location' => 'Lombok, NTB',
            'photographer' => 'Andi Wijaya',
            'category' => 'Lanskap Pegunungan',
            'description' => 'Deskripsi terbaru keindahan Gunung Rinjani di pagi hari.',
        ]);

        $updateResponse->assertRedirect(route('admin.photos.index'));
        $this->assertDatabaseHas('photos', ['id' => $photo->id, 'title' => 'Puncak Rinjani Updated']);

        $uploadedFilePath = public_path('assets/images/' . $photo->image);
        $deleteResponse = $this->withSession($session)->delete(route('admin.photos.destroy', $photo));
        $deleteResponse->assertRedirect(route('admin.photos.index'));
        $this->assertDatabaseMissing('photos', ['id' => $photo->id]);
        $this->assertFileDoesNotExist($uploadedFilePath);
    }

    public function test_admin_can_crud_article_service_and_company_profile(): void
    {
        $admin = User::first();
        $session = ['admin_id' => $admin->id, 'admin_name' => $admin->name, 'admin_email' => $admin->email];

        // Article Create & Delete
        $articleImg = UploadedFile::fake()->image('article.jpg');
        $this->withSession($session)->post(route('admin.articles.store'), [
            'title' => 'Panduan Kamera Outdoor',
            'author' => 'Raden Arya',
            'category' => 'Tips Fotografi',
            'content' => 'Konten lengkap panduan memilih kamera tahan cuaca untuk fotografi alam.',
            'image' => $articleImg,
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Panduan Kamera Outdoor')->first();
        $this->assertNotNull($article);
        $this->withSession($session)->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));

        // Service Create & Delete
        $serviceImg = UploadedFile::fake()->image('service.jpg');
        $this->withSession($session)->post(route('admin.services.store'), [
            'name' => 'Kelas Editing Lightroom Alam',
            'category' => 'Workshop',
            'price' => 500000,
            'duration' => '1 Hari',
            'description' => 'Workshop intensif olah warna foto lanskap menggunakan Lightroom.',
            'image' => $serviceImg,
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::where('name', 'Kelas Editing Lightroom Alam')->first();
        $this->assertNotNull($service);
        $this->withSession($session)->delete(route('admin.services.destroy', $service))
            ->assertRedirect(route('admin.services.index'));

        // Company Profile Create & Delete
        $this->withSession($session)->post(route('admin.company-profiles.store'), [
            'company_name' => 'Lensa Alam Studio Cabang Bali',
            'tagline' => 'Visual Alam Pulau Dewata',
            'description' => 'Cabang studio fotografi alam untuk wilayah Bali dan Nusa Tenggara.',
            'email' => 'bali@lensaalam.id',
            'phone' => '08123456789',
            'address' => 'Denpasar, Bali',
        ])->assertRedirect(route('admin.company-profiles.index'));

        $profile = CompanyProfile::where('company_name', 'Lensa Alam Studio Cabang Bali')->first();
        $this->assertNotNull($profile);
        $this->withSession($session)->delete(route('admin.company-profiles.destroy', $profile))
            ->assertRedirect(route('admin.company-profiles.index'));
    }

    public function test_admin_form_validation_rejects_empty_fields(): void
    {
        $admin = User::first();
        $session = ['admin_id' => $admin->id, 'admin_name' => $admin->name, 'admin_email' => $admin->email];

        $response = $this->withSession($session)->post(route('admin.photos.store'), []);
        $response->assertSessionHasErrors(['title', 'location', 'photographer', 'category', 'description', 'image']);
    }

    public function test_admin_can_view_and_export_pdf_report(): void
    {
        $admin = User::first();
        $session = ['admin_id' => $admin->id, 'admin_name' => $admin->name, 'admin_email' => $admin->email];

        $this->withSession($session)->get(route('admin.reports.index'))
            ->assertStatus(200)
            ->assertSee('Pratinjau Laporan Galeri Foto');

        $pdfResponse = $this->withSession($session)->get(route('admin.reports.pdf'));
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertHeader('content-type', 'application/pdf');
    }

    public function test_public_pages_are_accessible(): void
    {
        $this->get(route('photos.index'))->assertStatus(200);
        $this->get(route('services.index'))->assertStatus(200)->assertSee('Produk &amp; Layanan Kami', false);
        $this->get(route('articles.index'))->assertStatus(200)->assertSee('Artikel &amp; Berita', false);
        $this->get(route('about'))->assertStatus(200)->assertSee('Lensa Alam Indonesia');
    }
}
