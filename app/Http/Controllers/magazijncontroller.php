<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use App\Providers\magazijn\index\Index;
use App\Providers\magazijn\levering\Levering as MagazijnLevering;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class MagazijnController extends Controller
{
    public function __construct(
        private Index $indexProvider,
        private MagazijnLevering $leveringProvider,
    ) {}

    public function index(): View
    {
        return view('magazijn.index', $this->indexProvider->paginaData());
    }

    public function allergenen(int $productId): JsonResponse
    {
        return response()->json(Allergeen::allergenenVoorProduct($productId));
    }

    public function leveringen(int $productId): View
    {
        return view('magazijn.levering', $this->leveringProvider->paginaData($productId));
    }
}
