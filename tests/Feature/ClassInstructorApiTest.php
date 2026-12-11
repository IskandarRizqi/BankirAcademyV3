<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyScraperApiKey;
use App\Models\InstructorModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassInstructorApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_instructors_are_listed_with_internal_id_name_and_title(): void
    {
        $active = InstructorModel::create([
            'name' => 'Siti Rahma',
            'title' => 'Instruktur Perbankan',
            'dokumen' => '',
            'picture' => '',
            'desc' => '',
            'status' => 1,
        ]);
        InstructorModel::create([
            'name' => 'Instruktur Nonaktif',
            'title' => 'Instruktur',
            'dokumen' => '',
            'picture' => '',
            'desc' => '',
            'status' => 0,
        ]);

        $this->withoutMiddleware(VerifyScraperApiKey::class)
            ->getJson('/api/v1/classes/instructors')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $active->id)
            ->assertJsonPath('data.0.name', 'Siti Rahma')
            ->assertJsonMissing(['name' => 'Instruktur Nonaktif'])
            ->assertJsonPath('data.0.title', 'Instruktur Perbankan');
    }

    public function test_instructor_list_requires_the_classes_api_key(): void
    {
        $this->getJson('/api/v1/classes/instructors')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthorized. Missing API Key.');
    }
}
