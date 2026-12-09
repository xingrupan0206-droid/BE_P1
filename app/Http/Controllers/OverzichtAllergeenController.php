<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterAllergeenRequest;
use App\Providers\allergeen\index\Index;
use App\Providers\allergeen\leverancier\Leverancier as LeverancierGegevens;
use Illuminate\View\View;

class OverzichtAllergeenController extends Controller
{
    public function __construct(
        private Index $indexProvider,
        private LeverancierGegevens $leverancierProvider,
    ) {}

    public function index(FilterAllergeenRequest $request): View
    {
        $allergeenId = $request->validated('allergeen');

        return view('allergeen.index', $this->indexProvider->paginaData(
            $allergeenId === null ? null : (int) $allergeenId,
        ));
    }

    public function leverancier(int $productId): View
    {
        return view('allergeen.leverancier', [
            'leverancier' => $this->leverancierProvider->gegevensVoorProduct($productId),
        ]);
    }
}
