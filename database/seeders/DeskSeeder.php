<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ServiceSong::query()->updateOrCreate(
            ['song_title' => 'Song 1'],
            [
                'song_title' => 'Song 1',
                'service_on' => '2026-12-02',
                'song_key' => 'Key 1',
                'moment' => 'gathering',
                'order_no' => 3,
                'rehearsed' => true,
                'chart_note' => 'Notes for chart note on record 1.'
            ]
        );
        \App\Models\ServiceSong::query()->updateOrCreate(
            ['song_title' => 'Song 2'],
            [
                'song_title' => 'Song 2',
                'service_on' => '2026-12-03',
                'song_key' => 'Key 2',
                'moment' => 'word',
                'order_no' => 7,
                'rehearsed' => false,
                'chart_note' => 'Notes for chart note on record 2.'
            ]
        );
        \App\Models\ServiceSong::query()->updateOrCreate(
            ['song_title' => 'Song 3'],
            [
                'song_title' => 'Song 3',
                'service_on' => '2026-12-04',
                'song_key' => 'Key 3',
                'moment' => 'offertory',
                'order_no' => 11,
                'rehearsed' => true,
                'chart_note' => 'Notes for chart note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Psalteroom Ministry',
                'reach' => 'desk1@christian-music-playlist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Psalteroom Ministry',
                'reach' => 'desk2@christian-music-playlist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Psalteroom Ministry',
                'reach' => 'desk3@christian-music-playlist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
