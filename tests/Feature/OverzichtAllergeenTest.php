<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

it('toont alleen producten met allergenen in alfabetische volgorde en filtert op gekozen allergeen', function () {
    $user = User::factory()->create(['rolename' => 'manager']);

    DB::table('Allergeen')->insert([
        ['Id' => 1, 'Naam' => 'Lactose', 'Omschrijving' => 'Bevat lactose'],
        ['Id' => 2, 'Naam' => 'Soja', 'Omschrijving' => 'Bevat soja'],
    ]);
    DB::table('Product')->insert([
        ['Id' => 1, 'Naam' => 'Zoute Ruitjes', 'Barcode' => '1000000000001'],
        ['Id' => 2, 'Naam' => 'Kruis Drop', 'Barcode' => '1000000000002'],
        ['Id' => 3, 'Naam' => 'Drop Ninja\'s', 'Barcode' => '1000000000003'],
        ['Id' => 4, 'Naam' => 'Product Zonder Allergeen', 'Barcode' => '1000000000004'],
    ]);
    DB::table('Magazijn')->insert([
        ['ProductId' => 1, 'VerpakkingsEenheid' => 1, 'AantalAanwezig' => 20],
        ['ProductId' => 2, 'VerpakkingsEenheid' => 1, 'AantalAanwezig' => 30],
        ['ProductId' => 3, 'VerpakkingsEenheid' => 1, 'AantalAanwezig' => 40],
        ['ProductId' => 4, 'VerpakkingsEenheid' => 1, 'AantalAanwezig' => 50],
    ]);
    DB::table('ProductPerAllergeen')->insert([
        ['ProductId' => 1, 'AllergeenId' => 2],
        ['ProductId' => 2, 'AllergeenId' => 1],
        ['ProductId' => 2, 'AllergeenId' => 2],
        ['ProductId' => 3, 'AllergeenId' => 2],
    ]);

    $this->actingAs($user)
        ->get(route('allergenen.index'))
        ->assertSeeInOrder(['Drop Ninja\'s', 'Kruis Drop', 'Product Zonder Allergeen', 'Zoute Ruitjes'])
        ->assertSee('Overzicht Allergenen')
        ->assertSee('Bevat lactose')
        ->assertSee('Bevat soja')
        ->assertSee('-')
        ->assertSee('Dit product bevat geen allergeen')
        ->assertSee('40');
    expect(substr_count($this->get(route('allergenen.index'))->getContent(), '<td class="p-3">Kruis Drop</td>'))->toBe(1);

    $this->actingAs($user)
        ->get(route('allergenen.index', ['allergeen' => 1]))
        ->assertSee('Kruis Drop')
        ->assertDontSee('Zoute Ruitjes')
        ->assertDontSee('Drop Ninja\'s')
        ->assertDontSee('Product Zonder Allergeen');
});

it('toont leveranciersgegevens van de meest recente levering bij een product', function () {
    $user = User::factory()->create(['rolename' => 'manager']);
    DB::table('Product')->insert([
        ['Id' => 1, 'Naam' => 'Kruis Drop', 'Barcode' => '1000000000001'],
    ]);
    DB::table('Contact')->insert([
        ['Id' => 1, 'Stad' => 'Hilvarenbeek', 'Straat' => 'Van Gilslaan', 'Huisnummer' => 34, 'Postcode' => '5081AB'],
        ['Id' => 2, 'Stad' => 'Lunteren', 'Straat' => 'Leon van Bonstraat', 'Huisnummer' => 213, 'Postcode' => '6741AA'],
    ]);
    DB::table('Leverancier')->insert([
        ['Id' => 1, 'Naam' => 'Venco', 'ContactPersoon' => 'Bert van Linge', 'LeverancierNummer' => 'L1', 'Mobiel' => '0611111111', 'ContactId' => 1],
        ['Id' => 2, 'Naam' => 'De Bron', 'ContactPersoon' => 'Remco Veenstra', 'LeverancierNummer' => 'L2', 'Mobiel' => '0622222222', 'ContactId' => 2],
    ]);
    DB::table('ProductPerLeverancier')->insert([
        ['ProductId' => 1, 'LeverancierId' => 1, 'DatumLevering' => '2025-01-01', 'Aantal' => 2],
        ['ProductId' => 1, 'LeverancierId' => 2, 'DatumLevering' => '2025-02-01', 'Aantal' => 3],
    ]);

    $this->actingAs($user)
        ->get(route('allergenen.leverancier', 1))
        ->assertSee('De Bron')
        ->assertSee('Remco Veenstra')
        ->assertSee('0622222222')
        ->assertSee('Lunteren')
        ->assertSee('Leon van Bonstraat')
        ->assertSee('213')
        ->assertDontSee('Venco');
});

it('meldt wanneer de leverancier geen adresgegevens heeft', function () {
    $user = User::factory()->create(['rolename' => 'manager']);
    DB::table('Product')->insert([
        ['Id' => 1, 'Naam' => 'Drop ninja’s', 'Barcode' => '1000000000001'],
    ]);
    DB::table('Leverancier')->insert([
        ['Id' => 1, 'Naam' => 'Hom Ken Food', 'ContactPersoon' => 'Hom Ken', 'LeverancierNummer' => 'L1', 'Mobiel' => '0633333333', 'ContactId' => null],
    ]);
    DB::table('ProductPerLeverancier')->insert([
        ['ProductId' => 1, 'LeverancierId' => 1, 'DatumLevering' => '2025-01-01', 'Aantal' => 2],
    ]);

    $this->actingAs($user)
        ->get(route('allergenen.leverancier', 1))
        ->assertSee('Hom Ken Food')
        ->assertSee('Hom Ken')
        ->assertSee('0633333333')
        ->assertSee('Er zijn geen adresgegevens bekend.');
});

it('beschermt het allergenenoverzicht tegen gasten en andere rollen', function () {
    $this->get(route('allergenen.index'))->assertRedirect(route('login'));

    $klant = User::factory()->create(['rolename' => 'klant']);

    $this->actingAs($klant)->get(route('allergenen.index'))->assertForbidden();
});

it('wijst een allergeenfilter af die niet in de keuzelijst bestaat', function () {
    $manager = User::factory()->create(['rolename' => 'manager']);

    $this->actingAs($manager)
        ->get(route('allergenen.index', ['allergeen' => 999]))
        ->assertSessionHasErrors('allergeen');
});

it('toont vijf producten per pagina en behoudt het allergeenfilter en de tabelhoogte', function () {
    $manager = User::factory()->create(['rolename' => 'manager']);
    DB::table('Allergeen')->insert([
        ['Id' => 1, 'Naam' => 'Soja', 'Omschrijving' => 'Bevat soja'],
    ]);

    foreach (range(1, 6) as $productId) {
        DB::table('Product')->insert([
            'Id' => $productId,
            'Naam' => 'Soja Product '.$productId,
            'Barcode' => '10000000000'.$productId,
        ]);
        DB::table('ProductPerAllergeen')->insert([
            'ProductId' => $productId,
            'AllergeenId' => 1,
        ]);
    }

    $this->actingAs($manager)
        ->get(route('allergenen.index', ['allergeen' => 1]))
        ->assertSeeInOrder([
            'Soja Product 1',
            'Soja Product 2',
            'Soja Product 3',
            'Soja Product 4',
            'Soja Product 5',
        ])
        ->assertDontSee('Soja Product 6')
        ->assertSee('allergeen=1')
        ->assertSee('page=2');

    $lastPage = $this->get(route('allergenen.index', ['allergeen' => 1, 'page' => 2]))
        ->assertSee('Soja Product 5')
        ->assertSee('Soja Product 6')
        ->assertDontSee('Soja Product 1');

    expect(substr_count($lastPage->getContent(), 'class="h-14 border-b border-gray-200" aria-hidden="true"'))->toBe(4);
});
