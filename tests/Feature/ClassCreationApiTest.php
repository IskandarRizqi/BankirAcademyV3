<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyScraperApiKey;
use Tests\TestCase;

class ClassCreationApiTest extends TestCase
{
    public function test_class_creation_api_requires_a_class_api_key(): void
    {
        $this->postJson('/api/v1/classes', [])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthorized. Missing API Key.');
    }

    public function test_class_creation_api_validates_required_creation_fields(): void
    {
        $this->withoutMiddleware(VerifyScraperApiKey::class);

        $this->postJson('/api/v1/classes', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'title',
                'category',
                'content',
                'instructor_ids',
                'image',
                'price',
            ]);
    }
}
