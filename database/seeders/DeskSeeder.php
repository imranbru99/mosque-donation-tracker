<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\MasjidGift::query()->updateOrCreate(
            ['donor_name' => 'Donor 1'],
            [
                'donor_name' => 'Donor 1',
                'given_on' => '2026-12-02',
                'amount' => 18.50,
                'purpose' => 'general',
                'receipt_no' => 'Receipt 1',
                'receipt_sent' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\MasjidGift::query()->updateOrCreate(
            ['donor_name' => 'Donor 2'],
            [
                'donor_name' => 'Donor 2',
                'given_on' => '2026-12-03',
                'amount' => 36.50,
                'purpose' => 'zakat',
                'receipt_no' => 'Receipt 2',
                'receipt_sent' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\MasjidGift::query()->updateOrCreate(
            ['donor_name' => 'Donor 3'],
            [
                'donor_name' => 'Donor 3',
                'given_on' => '2026-12-04',
                'amount' => 54.50,
                'purpose' => 'building',
                'receipt_no' => 'Receipt 3',
                'receipt_sent' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Sadaqabox Masjid',
                'reach' => 'desk1@mosque-donation-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Sadaqabox Masjid',
                'reach' => 'desk2@mosque-donation-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Sadaqabox Masjid',
                'reach' => 'desk3@mosque-donation-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
