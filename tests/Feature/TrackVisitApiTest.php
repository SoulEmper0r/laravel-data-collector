<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Infrastructure\Persistence\Eloquent\VisitModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TrackVisitApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->freezeSecond();
        // Стабильный IP: иначе между вызовами postJson иногда различается источник (редкий дрейф часа/прокси в тестах).
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.42']);
    }

    #[Test]
    public function it_records_unique_visit_per_ip_and_hour(): void
    {
        $first = $this->postJson('/api/track', ['city' => 'Berlin']);
        $first->assertStatus(201)->assertJsonPath('recorded', true);

        $second = $this->postJson('/api/track', ['city' => 'Munich']);
        $second->assertOk()->assertJsonPath('recorded', false);

        $this->assertSame(1, VisitModel::query()->count());
    }

    #[Test]
    public function it_backfills_city_when_duplicate_visit_provides_city(): void
    {
        $this->postJson('/api/track', [])->assertStatus(201);

        $this->postJson('/api/track', ['city' => 'Moscow'])
            ->assertOk()
            ->assertJsonPath('recorded', false);

        $this->assertSame('Moscow', VisitModel::query()->orderByDesc('id')->value('city'));
    }

    #[Test]
    public function it_persists_city_from_json_body(): void
    {
        $this->postJson('/api/track', ['city' => 'Saint Petersburg']);

        $this->assertDatabaseHas('visits', [
            'city' => 'Saint Petersburg',
        ]);
    }

    #[Test]
    public function it_parses_power_shell_escaped_json_payload(): void
    {
        $response = $this->call(
            'POST',
            '/api/track',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'REMOTE_ADDR' => '203.0.113.42',
            ],
            '{\"city\":\"Moscow\"}'
        );

        $response->assertStatus(201);

        $this->assertDatabaseHas('visits', [
            'city' => 'Moscow',
        ]);
    }

    #[Test]
    public function it_parses_single_quoted_pseudo_json_payload(): void
    {
        $response = $this->call(
            'POST',
            '/api/track',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'REMOTE_ADDR' => '203.0.113.42',
            ],
            "{'city':'Moscow'}"
        );

        $response->assertStatus(201);

        $this->assertDatabaseHas('visits', [
            'city' => 'Moscow',
        ]);
    }

    #[Test]
    public function it_parses_json_sent_as_form_field_key(): void
    {
        $response = $this->post('/api/track', [
            '{"city":"Moscow"}' => '',
        ], [
            'CONTENT_TYPE' => 'application/x-www-form-urlencoded',
            'HTTP_ACCEPT' => 'application/json',
            'REMOTE_ADDR' => '203.0.113.42',
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('visits', [
            'city' => 'Moscow',
        ]);
    }

    #[Test]
    public function it_parses_loosely_formatted_city_token(): void
    {
        $response = $this->call(
            'POST',
            '/api/track',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'REMOTE_ADDR' => '203.0.113.42',
            ],
            '{city:Moscow}'
        );

        $response->assertStatus(201);

        $this->assertDatabaseHas('visits', [
            'city' => 'Moscow',
        ]);
    }
}
