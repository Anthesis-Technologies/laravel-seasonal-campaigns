<?php

namespace Anthesis\SeasonalCampaigns\Database\Seeders;

use Anthesis\SeasonalCampaigns\Models\SeasonalCampaign;
use Illuminate\Database\Seeder;

class ChristmasCampaignSeeder extends Seeder
{
    public function run(): void
    {
        SeasonalCampaign::updateOrCreate(
            ['slug' => 'christmas-gift-offers'],
            [
                'name' => 'Christmas Festive Campaign',
                'theme_preset' => 'christmas',
                'is_active' => true,
                'starts_at' => null,
                'ends_at' => null,
                'priority' => 10,
                'target_routes' => ['home', 'frontend.home'],
                'frequency' => 'once_per_session',
                'delay_ms' => 950,
                'enable_particles' => true,
                'particle_type' => 'snow_crystals',
                'particle_count' => 85,
                'enable_header_decor' => true,
                'enable_corner_lights' => true,
                'enable_flyover' => true,
                'enable_modal' => false,
                'header_selector' => '#header',
                'logo_selector' => '#header .logo-header a',
                'primary_color' => '#9e2a2b',
                'accent_color' => '#2d5f3f',
                'badge_text' => '🎄 Registered Member Christmas Perks',
                'title' => 'Christmas Gift Offers',
                'subtitle' => 'Exclusive Rewards for Registered Customers',
                'offers' => [
                    ['title' => '5% OFF', 'subtitle' => 'On your order'],
                    ['title' => '25% Less', 'subtitle' => 'On delivery fees'],
                    ['title' => '$5 OFF Add-Ons', 'subtitle' => 'Pick up any add-on'],
                    ['title' => 'Free Delivery ($250+)', 'subtitle' => 'Complimentary automatically'],
                ],
                'notice_guest' => 'Register & reveal 1 of offers 1–3 at checkout (plus automatic Free Delivery on $250+)!',
                'notice_auth' => 'Reveal 1 of offers 1–3 at checkout (plus automatic Free Delivery on $250+)!',
                'coupon_code' => null,
                'guest_cta_text' => 'Register Now to Unlock Offers',
                'guest_cta_url' => 'route:register',
                'auth_cta_text' => 'Shop Christmas Collection',
                'auth_cta_url' => '/products',
                'dismiss_text' => 'Maybe later',
            ]
        );
    }
}
