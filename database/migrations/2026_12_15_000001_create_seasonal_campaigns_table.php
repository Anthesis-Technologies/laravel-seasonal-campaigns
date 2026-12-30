<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seasonal_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('theme_preset', 40)->default('christmas');

            // Activation & scheduling
            $table->boolean('is_active')->default(false)->index();
            $table->dateTime('starts_at')->nullable()->index();
            $table->dateTime('ends_at')->nullable()->index();
            $table->unsignedInteger('priority')->default(10);

            // Route / URL targeting & display frequency
            $table->json('target_routes')->nullable();
            $table->string('frequency', 30)->default('once_per_session'); // always, once_per_session, once_per_day
            $table->unsignedInteger('delay_ms')->default(950);

            // Visual effects toggles
            $table->boolean('enable_particles')->default(true);
            $table->string('particle_type', 30)->default('snow_crystals'); // snow_crystals, snow_soft, hearts, petals, sparkles, confetti, none
            $table->unsignedSmallInteger('particle_count')->default(85);
            $table->boolean('enable_header_decor')->default(true);
            $table->boolean('enable_corner_lights')->default(true);
            $table->boolean('enable_flyover')->default(true);
            $table->boolean('enable_modal')->default(false);

            // Host theme selector overrides
            $table->string('header_selector')->nullable();
            $table->string('logo_selector')->nullable();

            // Custom uploaded artwork (nullable = use theme preset defaults)
            $table->string('flyover_image')->nullable();
            $table->string('gift_image')->nullable();
            $table->string('tossed_image')->nullable();

            // Theme colors
            $table->string('primary_color', 20)->default('#9e2a2b');
            $table->string('accent_color', 20)->default('#2d5f3f');

            // Modal content & offers
            $table->string('badge_text')->nullable();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->json('offers')->nullable();
            $table->text('notice_guest')->nullable();
            $table->text('notice_auth')->nullable();
            $table->string('coupon_code', 60)->nullable();

            // CTAs
            $table->string('guest_cta_text')->nullable();
            $table->string('guest_cta_url')->nullable();
            $table->string('auth_cta_text')->nullable();
            $table->string('auth_cta_url')->nullable();
            $table->string('dismiss_text')->default('Maybe later');

            // Lightweight stats
            $table->unsignedBigInteger('impressions_count')->default(0);
            $table->unsignedBigInteger('clicks_count')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seasonal_campaigns');
    }
};
