<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\socailmediaPlatforms;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('platform_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->enum('platform', socailmediaPlatforms::cases());
            $table->string('platform_user_id');
            $table->string('access_token');
            $table->string('refresh_token')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('token_expires_at')->nullable();
            $table->timestamps();


            $table->unique(['user_id', 'platform']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_connections');
    }
};
