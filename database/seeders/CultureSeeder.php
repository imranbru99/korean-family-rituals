<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Paebaek'],
            [
                'title' => 'Paebaek',
                'happened_on' => 'After the ceremony',
                'place' => 'Korean weddings',
                'summary' => 'The couple bows to the groom\'s family and receives dates and advice. Many city weddings shorten it.',
                'practice' => 'Ask the couple which room they will use.',
                'source' => 'Wedding custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Jogakbo'],
            [
                'title' => 'Jogakbo',
                'happened_on' => 'Patchwork wrapping',
                'place' => 'Korea',
                'summary' => 'Scrap silk sewn into a wrapping cloth. The scraps are the design.',
                'practice' => 'Use cloth you may cut. Do not cut a ceremonial robe.',
                'source' => 'Craft custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Talchum'],
            [
                'title' => 'Talchum',
                'happened_on' => 'Mask dance',
                'place' => 'Korea',
                'summary' => 'Regional mask plays that mock a monk, a noble, or a wife. The joke is social.',
                'practice' => 'Name the region of the mask. Hahoe is not every mask.',
                'source' => 'Performance custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Seollal'],
            [
                'title' => 'Seollal',
                'happened_on' => '17 February 2026',
                'place' => 'South Korea',
                'summary' => 'Lunar New Year. Seoul lists the day as 17 February, inside a three-day holiday. Tteokguk is the soup that marks a year older.',
                'practice' => 'Sebae, the bow to elders, comes with a few words of blessing. The words are the family\'s.',
                'source' => 'Seoul Metropolitan Government, holidays and events for 2026',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Chuseok'],
            [
                'title' => 'Chuseok',
                'happened_on' => '25 September 2026',
                'place' => 'South Korea',
                'summary' => 'Harvest full moon, the 15th of the eighth lunar month. Songpyeon are made. Charye is the ancestral table.',
                'practice' => 'The holiday includes the day before and the day after. Graves are visited by many families.',
                'source' => 'Seoul Metropolitan Government, holidays and events for 2026',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Dano'],
            [
                'title' => 'Dano',
                'happened_on' => '5th day of the 5th lunar month',
                'place' => 'Korea',
                'summary' => 'A summer festival with swings and washing the hair in iris water, kept strongly in some regions.',
                'practice' => 'Do not schedule it on the Chinese Dragon Boat date without checking the Korean calendar.',
                'source' => 'Korean seasonal custom',
            ]
        );
    }
}
