<?php

namespace Tests\Feature;

use App\Models\Barcode;
use App\Models\Novel;
use App\Models\Scene;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NovelAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_landing_page_and_guidebook_render_seeded_data(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('ANTARA SAHABAT')
            ->assertSee('ASB-SC01-A')
            ->assertSee('Pak Bambang')
            ->assertSee('Irfan')
            ->assertSee('assets/Gudangg.jpeg')
            ->assertSee('assets/denah.jpeg')
            ->assertSee('assets/Card_Kecil_Irfan.jpeg')
            ->assertSee('Ulasan Pembaca')
            ->assertSee('Rizky Aditya');

        $this->get('/guidebook')
            ->assertOk()
            ->assertSee('Guidebook Resmi Novel AR')
            ->assertSee('Antara Sahabat dan Bukti');
    }

    public function test_admin_authentication_and_web_crud_work(): void
    {
        $this->get('/admin')->assertRedirect('/masuk');

        $user = User::where('email', 'admin@antarasahabat.test')->firstOrFail();

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Manajemen Novel AR');

        $this->actingAs($user)
            ->post('/admin/scenes', [
                'chapter_number' => 5,
                'scene_code' => 'BAB-05-SC-01',
                'title' => 'Epilog di Stasiun',
                'location' => 'Peron Stasiun',
                'dialogue_excerpt' => '"Semua bukti kini berada di tangan yang tepat."',
                'story_summary' => 'Penutup perjalanan persahabatan Raka dan Dimas.',
                'animation_title' => 'Animasi Epilog',
                'animation_duration_seconds' => 20,
            ])
            ->assertRedirect('/admin/scenes');

        $this->assertDatabaseHas('scenes', ['scene_code' => 'BAB-05-SC-01']);

        $scene = Scene::where('scene_code', 'BAB-05-SC-01')->firstOrFail();

        $this->actingAs($user)
            ->put("/admin/scenes/{$scene->id}", [
                'chapter_number' => 5,
                'scene_code' => 'BAB-05-SC-01',
                'title' => 'Epilog Baru di Stasiun',
                'location' => 'Peron Stasiun',
                'dialogue_excerpt' => '"Semua bukti kini berada di tangan yang tepat."',
                'story_summary' => 'Penutup perjalanan persahabatan.',
                'animation_title' => 'Animasi Epilog Revisi',
                'animation_duration_seconds' => 25,
            ])
            ->assertRedirect('/admin/scenes');

        $this->assertDatabaseHas('scenes', ['title' => 'Epilog Baru di Stasiun']);

        $this->actingAs($user)
            ->delete("/admin/scenes/{$scene->id}")
            ->assertRedirect('/admin/scenes');

        $this->assertDatabaseMissing('scenes', ['id' => $scene->id]);
    }

    public function test_rest_api_crud_json_and_validation_work(): void
    {
        $this->getJson('/api/novel')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.title', 'Antara Sahabat dan Bukti');

        $this->getJson('/api/barcodes/scan/ASB-SC01-A')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.code', 'ASB-SC01-A');

        // Validation failure returns 422 JSON
        $this->postJson('/api/scenes', [
            'chapter_number' => 0,
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['chapter_number', 'scene_code', 'title']);

        // Valid POST returns 201 JSON
        $createResponse = $this->postJson('/api/scenes', [
            'chapter_number' => 5,
            'scene_code' => 'API-SC-99',
            'title' => 'Adegan API Uji',
            'location' => 'Ruang Server',
            'dialogue_excerpt' => '"Endpoint JSON berjalan lancar."',
            'story_summary' => 'Pengujian pembuatan adegan melalui REST API.',
            'animation_title' => 'Animasi API',
            'animation_duration_seconds' => 12,
        ]);

        $createResponse
            ->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.scene_code', 'API-SC-99');

        $sceneId = $createResponse->json('data.id');

        // Update via PUT
        $this->putJson("/api/scenes/{$sceneId}", [
            'chapter_number' => 5,
            'scene_code' => 'API-SC-99',
            'title' => 'Adegan API Diperbarui',
            'location' => 'Ruang Server',
            'dialogue_excerpt' => '"Endpoint JSON diperbarui."',
            'story_summary' => 'Pengujian update adegan via REST API.',
            'animation_title' => 'Animasi API v2',
            'animation_duration_seconds' => 15,
        ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Adegan API Diperbarui');

        // Delete via DELETE
        $this->deleteJson("/api/scenes/{$sceneId}")
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('scenes', ['id' => $sceneId]);
    }

    public function test_eloquent_relationships_are_wired(): void
    {
        $novel = Novel::firstOrFail();
        $scene = $novel->scenes()->firstOrFail();
        $barcode = Barcode::firstOrFail();

        $this->assertTrue($novel->scenes->isNotEmpty());
        $this->assertTrue($novel->characters->isNotEmpty());
        $this->assertTrue($novel->faqs->isNotEmpty());
        $this->assertTrue($novel->barcodes->isNotEmpty());
        $this->assertTrue($scene->barcodes->isNotEmpty());
        $this->assertNotNull($barcode->scene);
        $this->assertTrue($novel->reviews->isNotEmpty());
    }

    public function test_public_review_submission_and_review_api_work(): void
    {
        $this->post('/ulasan', [
            'reviewer_name' => 'Dinda Maharani',
            'reviewer_role' => 'Pembaca',
            'rating' => 5,
            'comment' => 'Twist sahabat jadi pembunuh benar-benar keren!',
        ])->assertRedirect(route('landing') . '#ulasan');

        $this->assertDatabaseHas('reviews', ['reviewer_name' => 'Dinda Maharani']);

        $this->getJson('/api/reviews')
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->postJson('/api/reviews', [
            'reviewer_name' => 'A',
            'rating' => 9,
        ])->assertStatus(422)->assertJsonValidationErrors(['rating', 'comment']);
    }

    public function test_admin_character_form_has_image_selector(): void
    {
        $user = User::where('email', 'admin@antarasahabat.test')->firstOrFail();

        $this->actingAs($user)
            ->get('/admin/characters/create')
            ->assertOk()
            ->assertSee('Pilih atau Ganti Foto Karakter')
            ->assertSee('Card_Kecil_Irfan.jpeg');
    }
}
