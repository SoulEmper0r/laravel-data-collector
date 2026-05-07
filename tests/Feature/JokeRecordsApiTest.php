<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Infrastructure\Persistence\Eloquent\JokeRecordModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class JokeRecordsApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_returns_paginated_records_with_sort_and_filter(): void
    {
        JokeRecordModel::query()->create([
            'external_id' => 1,
            'type' => 'general',
            'setup' => 's1',
            'punchline' => 'p1',
            'fetched_at' => now()->subHour(),
        ]);
        JokeRecordModel::query()->create([
            'external_id' => 2,
            'type' => 'programming',
            'setup' => 's2',
            'punchline' => 'p2',
            'fetched_at' => now(),
        ]);

        $response = $this->getJson('/api/records?per_page=1&sort_by=external_id&sort_dir=desc&type=programming');

        $response->assertOk();
        $response->assertJsonPath('meta.total', 1);
        $response->assertJsonPath('data.0.type', 'programming');
        $response->assertJsonPath('data.0.externalId', 2);
    }
}
