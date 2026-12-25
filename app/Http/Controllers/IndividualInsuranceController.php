<?php

namespace App\Http\Controllers;

use App\Services\Insurance\CatalogService;

class IndividualInsuranceController extends Controller
{
    public function index(CatalogService $catalog)
    {
        return view('individual.index', ['catalog' => $catalog->build()]);
    }

    /** For later consumers (e.g. a mobile app) */
    public function catalog(CatalogService $catalog)
    {
        return response()->json($catalog->build());
    }
}
