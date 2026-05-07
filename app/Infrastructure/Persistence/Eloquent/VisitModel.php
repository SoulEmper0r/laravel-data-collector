<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $ip_address
 * @property string|null $city
 * @property string|null $user_agent
 * @property string $hour_bucket
 */
class VisitModel extends Model
{
    protected $table = 'visits';

    protected $fillable = [
        'ip_address',
        'city',
        'user_agent',
        'hour_bucket',
    ];
}
