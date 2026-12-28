<?php

use App\Models\ReportType;
use App\Models\Species;
use App\Models\Tag;
use Database\Seeders\LookupSeeder;

it('seeds the lookup tables from v1', function () {
    $this->seed(LookupSeeder::class);

    expect(Species::count())->toBe(6)
        ->and(ReportType::count())->toBe(5)
        ->and(Tag::count())->toBe(10)
        ->and(Species::where('name', 'Pas')->exists())->toBeTrue();
});

it('can run more than once without duplicates', function () {
    $this->seed(LookupSeeder::class);
    $this->seed(LookupSeeder::class);

    expect(Species::count())->toBe(6)
        ->and(Tag::count())->toBe(10);
});

it('stores tag colours as hex values', function () {
    $this->seed(LookupSeeder::class);

    Tag::all()->each(function (Tag $tag) {
        expect($tag->color)->toMatch('/^#[0-9a-f]{6}$/i')
            ->and($tag->text_color)->toBe('#ffffff');
    });
});
