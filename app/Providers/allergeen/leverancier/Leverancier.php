<?php

namespace App\Providers\allergeen\leverancier;

use App\Models\Product;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class Leverancier
{
    public function gegevensVoorProduct(int $productId): object
    {
        $leverancier = DB::table('ProductPerLeverancier as pl')
            ->join('Leverancier as l', 'l.Id', '=', 'pl.LeverancierId')
            ->join('Product as p', 'p.Id', '=', 'pl.ProductId')
            ->leftJoin('Contact as c', 'c.Id', '=', 'l.ContactId')
            ->where('pl.ProductId', $productId)
            ->select([
                'l.Naam',
                'l.ContactPersoon',
                'l.Mobiel',
                'p.Naam as ProductNaam',
                'c.Stad',
                'c.Straat',
                'c.Huisnummer',
            ])
            ->selectRaw(
                "CASE WHEN NULLIF(TRIM(c.Stad), '') IS NOT NULL
                    OR NULLIF(TRIM(c.Straat), '') IS NOT NULL
                    OR NULLIF(c.Huisnummer, 0) IS NOT NULL
                THEN 1 ELSE 0 END as HeeftAdresgegevens",
            )
            ->orderByDesc('pl.DatumLevering')
            ->orderByDesc('pl.Id')
            ->first();

        if ($leverancier === null) {
            throw (new ModelNotFoundException)->setModel(Product::class, [$productId]);
        }

        return $leverancier;
    }
}
