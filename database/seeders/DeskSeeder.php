<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SangatNight::query()->updateOrCreate(
            ['gathering_name' => 'Gathering 1'],
            [
                'gathering_name' => 'Gathering 1',
                'gurdwara_name' => 'Gurdwara 1',
                'meets_on' => '2026-12-02',
                'theme_name' => 'Theme 1',
                'attended' => 3,
                'youth' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\SangatNight::query()->updateOrCreate(
            ['gathering_name' => 'Gathering 2'],
            [
                'gathering_name' => 'Gathering 2',
                'gurdwara_name' => 'Gurdwara 2',
                'meets_on' => '2026-12-03',
                'theme_name' => 'Theme 2',
                'attended' => 7,
                'youth' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\SangatNight::query()->updateOrCreate(
            ['gathering_name' => 'Gathering 3'],
            [
                'gathering_name' => 'Gathering 3',
                'gurdwara_name' => 'Gurdwara 3',
                'meets_on' => '2026-12-04',
                'theme_name' => 'Theme 3',
                'attended' => 11,
                'youth' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Sadhsangat Gurdwara',
                'reach' => 'desk1@sikh-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Sadhsangat Gurdwara',
                'reach' => 'desk2@sikh-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Sadhsangat Gurdwara',
                'reach' => 'desk3@sikh-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}
