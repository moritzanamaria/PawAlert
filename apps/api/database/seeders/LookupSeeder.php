<?php

namespace Database\Seeders;

use App\Models\ReportType;
use App\Models\Species;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class LookupSeeder extends Seeder
{
    /**
     * Lookup data taken over from PawAlert v1 (names are shown to users, so they stay in Croatian).
     */
    public function run(): void
    {
        foreach (['Pas', 'Mačka', 'Zec', 'Ptica', 'Kornjača', 'Glodavac'] as $name) {
            Species::firstOrCreate(['name' => $name]);
        }

        $reportTypes = [
            'Viđenje' => 'Životinja je viđena, ali nije zbrinuta.',
            'Nestanak' => 'Vlasnik traži svog ljubimca.',
            'Pronađena' => 'Životinja je pronađena i zbrinuta, traži se vlasnik.',
            'Ozlijeđena' => 'Ozlijeđena životinja kojoj treba pomoć.',
            'Napuštena mladunčad' => 'Napuštena mladunčad kojoj treba smještaj.',
        ];

        foreach ($reportTypes as $name => $description) {
            ReportType::firstOrCreate(['name' => $name], ['description' => $description]);
        }

        // All colours have a contrast of at least 4.5:1 with white text (WCAG AA).
        $tags = [
            'Preplašen' => '#6f42c1',
            'Miran' => '#198754',
            'Agresivan' => '#dc3545',
            'Šepa' => '#b35900',
            'Mladunče' => '#0d6efd',
            'Crna' => '#212529',
            'Bijela' => '#6c757d',
            'Smeđa' => '#8d5524',
            'Šarena' => '#d63384',
            'Ima ogrlicu' => '#0b7285',
        ];

        foreach ($tags as $name => $color) {
            Tag::firstOrCreate(['name' => $name], ['color' => $color, 'text_color' => '#ffffff']);
        }
    }
}
