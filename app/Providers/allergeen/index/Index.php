<?php

namespace App\Providers\allergeen\index;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Index
{
    /**
     * @return array{
     *     allergenen: Collection<int, object>,
     *     producten: LengthAwarePaginator,
     *     selectedAllergeenId: int|null
     * }
     */
    public function paginaData(?int $allergeenId): array
    {
        $allergenen = DB::table('Allergeen')
            ->select(['Id', 'Naam'])
            ->orderBy('Naam')
            ->get();

        $producten = DB::table('Product as p')
            ->leftJoin('Magazijn as m', 'm.ProductId', '=', 'p.Id')
            ->when($allergeenId !== null, function ($query) use ($allergeenId): void {
                $query->whereExists(function ($subQuery) use ($allergeenId): void {
                    $subQuery->selectRaw('1')
                        ->from('ProductPerAllergeen as pa')
                        ->whereColumn('pa.ProductId', 'p.Id')
                        ->where('pa.AllergeenId', $allergeenId);
                });
            })
            ->select([
                'p.Id as ProductId',
                'p.Naam as ProductNaam',
                'm.AantalAanwezig',
            ])
            ->orderBy('p.Naam')
            ->paginate(5)
            ->withQueryString();

        $allergenenPerProduct = DB::table('ProductPerAllergeen as pa')
            ->join('Allergeen as a', 'a.Id', '=', 'pa.AllergeenId')
            ->whereIn('pa.ProductId', $producten->getCollection()->pluck('ProductId'))
            ->select(['pa.ProductId', 'a.Naam', 'a.Omschrijving'])
            ->orderBy('a.Naam')
            ->get()
            ->groupBy('ProductId');

        $producten->getCollection()->transform(function (object $product) use ($allergenenPerProduct): object {
            $product->Allergenen = $allergenenPerProduct->get($product->ProductId, collect());

            return $product;
        });

        return [
            'allergenen' => $allergenen,
            'producten' => $producten,
            'selectedAllergeenId' => $allergeenId,
        ];
    }
}
