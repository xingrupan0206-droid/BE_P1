<?php

namespace App\Http\Controllers;

use App\Providers\leverancier\index\Index as LeverancierIndex;
use App\Providers\leverancier\levering\Levering as LeverancierLevering;
use App\Providers\leverancier\product\Product as LeverancierProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OverzichtLeverancierController extends Controller
{
    public function __construct(
        private LeverancierIndex $indexProvider,
        private LeverancierProduct $productProvider,
        private LeverancierLevering $leveringProvider,
    ) {}

    public function index(): View
    {
        return view('leverancier.index', [
            'leveranciers' => $this->indexProvider->overzicht(),
        ]);
    }

    public function producten(int $leverancierId): View
    {
        $data = $this->productProvider->paginaData($leverancierId);

        return view($this->productProvider->view($data), $data);
    }

    public function create(int $leverancierId, int $productId): View
    {
        return view('leverancier.levering', $this->leveringProvider->paginaData($leverancierId, $productId));
    }

    public function store(Request $request, int $leverancierId, int $productId): RedirectResponse
    {
        $validated = $request->validate([
            'aantal' => ['required', 'integer', 'min:1'],
            'datum_eerst_volgende_levering' => ['required', 'date'],
        ]);

        return $this->leveringProvider->opslaan($leverancierId, $productId, $validated);
    }
}
