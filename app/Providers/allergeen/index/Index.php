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

        $producten = DB::table('ProductPerAllergeen as pa')
            ->join('Product as p', 'p.Id', '=', 'pa.ProductId')
            ->join('Allergeen as a', 'a.Id', '=', 'pa.AllergeenId')
            ->leftJoin('Magazijn as m', 'm.ProductId', '=', 'p.Id')
            ->when($allergeenId !== null, function ($query) use ($allergeenId): void {
                $query->where('a.Id', $allergeenId);
            })
            ->select([
                'p.Id as ProductId',
                'p.Naam as ProductNaam',
                'a.Naam as AllergeenNaam',
                'a.Omschrijving',
                'm.AantalAanwezig',
            ])
            ->orderBy('p.Naam')
            ->orderBy('a.Naam')
            ->paginate(5)
            ->withQueryString();

        return [
            'allergenen' => $allergenen,
            'producten' => $producten,
            'selectedAllergeenId' => $allergeenId,
        ];
    }
}
