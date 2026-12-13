<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        // title, subtitle, badge, button text, image
        $slides = [
            ['Winter Collection 2026', 'Warm jackets, hoodies and more.', 'Limited Time', 'Shop Now', 'slide1.svg'],
            ['New Arrivals Are Here', 'Fresh styles added to the store every week.', 'New In', 'Explore', 'slide2.svg'],
            ['Cash on Delivery Available', 'Fast delivery all over the country.', 'Offer', 'Start Shopping', 'slide3.svg'],
        ];

        foreach ($slides as $i => $slide) {
            Banner::create([
                'title' => $slide[0],
                'subtitle' => $slide[1],
                'badge' => $slide[2],
                'button_text' => $slide[3],
                'link' => '/shop',
                'image' => 'assets/img/' . $slide[4],
                'sort_order' => $i + 1,
            ]);
        }
    }
}
