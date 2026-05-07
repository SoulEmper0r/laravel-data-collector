<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table): void {
            $table->id();
            $table->string('ip_address', 45);
            $table->string('city', 120)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('hour_bucket', 13);
            $table->timestamps();

            $table->unique(['ip_address', 'hour_bucket']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
