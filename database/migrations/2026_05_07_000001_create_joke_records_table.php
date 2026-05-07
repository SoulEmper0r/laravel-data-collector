<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('joke_records', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('external_id');
            $table->string('type', 64);
            $table->text('setup');
            $table->text('punchline');
            $table->timestamp('fetched_at');
            $table->timestamps();

            $table->unique('external_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('joke_records');
    }
};
