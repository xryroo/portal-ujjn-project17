<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalFaqCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_is_idempotent_and_public_home_displays_seeded_faqs(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('faq_categories', 4);
        $this->assertDatabaseCount('faqs', 12);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Pusat Bantuan &amp; FAQ Berkategori', false);
        $response->assertSee('Bagaimana alur pendaftaran mahasiswa baru di UJJN?');
        $response->assertSee('Login Admin');
        $response->assertSee('assets/js/alpine.min.js');
    }

    public function test_guest_cannot_access_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/faqs')->assertRedirect('/login');
        $this->get('/admin/faq-categories')->assertRedirect('/login');
    }

    public function test_admin_can_login_manage_categories_and_faqs_and_logout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/login')->assertStatus(200)->assertSee('admin@ujjn.ac.id');

        $loginResponse = $this->post('/login', [
            'email' => 'admin@ujjn.ac.id',
            'password' => 'password123',
        ]);
        $loginResponse->assertRedirect('/admin/faqs');
        $this->assertAuthenticated();

        $this->get('/admin')->assertRedirect('/admin/faqs');

        // Create category
        $this->post('/admin/faq-categories', [
            'name' => 'Beasiswa & Keringanan',
            'slug' => '',
            'description' => 'Informasi seputar program beasiswa UJJN.',
            'sort_order' => 5,
            'is_active' => '1',
        ])->assertRedirect('/admin/faq-categories');

        $category = FaqCategory::where('slug', 'beasiswa-keringanan')->firstOrFail();

        // Update category
        $this->put("/admin/faq-categories/{$category->id}", [
            'name' => 'Beasiswa UJJN',
            'slug' => 'beasiswa-ujjn',
            'description' => 'Panduan lengkap beasiswa.',
            'sort_order' => 5,
            'is_active' => '1',
        ])->assertRedirect('/admin/faq-categories');

        $category->refresh();
        $this->assertSame('beasiswa-ujjn', $category->slug);

        // Create FAQ under new category
        $this->post('/admin/faqs', [
            'faq_category_id' => $category->id,
            'question' => 'Bagaimana cara mendaftar Beasiswa 3T UJJN?',
            'answer' => 'Lengkapi formulir beasiswa melalui portal admisi daring sebelum batas waktu.',
            'sort_order' => 13,
            'is_published' => '1',
        ])->assertRedirect('/admin/faqs');

        $faq = Faq::where('question', 'Bagaimana cara mendaftar Beasiswa 3T UJJN?')->firstOrFail();

        // Verify new category and FAQ appear immediately on public homepage
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Beasiswa UJJN')
            ->assertSee('Bagaimana cara mendaftar Beasiswa 3T UJJN?');

        // Update FAQ
        $this->put("/admin/faqs/{$faq->id}", [
            'faq_category_id' => $category->id,
            'question' => 'Bagaimana syarat Beasiswa 3T UJJN?',
            'answer' => 'Melampirkan surat domisili 3T dan bukti prestasi akademik.',
            'sort_order' => 13,
            'is_published' => '1',
        ])->assertRedirect('/admin/faqs');

        $this->assertDatabaseHas('faqs', [
            'id' => $faq->id,
            'question' => 'Bagaimana syarat Beasiswa 3T UJJN?',
        ]);

        // Delete FAQ
        $this->delete("/admin/faqs/{$faq->id}")->assertRedirect('/admin/faqs');
        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);

        // Delete category
        $this->delete("/admin/faq-categories/{$category->id}")->assertRedirect('/admin/faq-categories');
        $this->assertDatabaseMissing('faq_categories', ['id' => $category->id]);

        // Logout
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
