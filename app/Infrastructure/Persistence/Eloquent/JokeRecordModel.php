<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $external_id
 * @property string $type
 * @property string $setup
 * @property string $punchline
 * @property Carbon $fetched_at
 */
class JokeRecordModel extends Model
{
    protected $table = 'joke_records';

    protected $fillable = [
        'external_id',
        'type',
        'setup',
        'punchline',
        'fetched_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fetched_at' => 'datetime',
        ];
    }
}
