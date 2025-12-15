<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\StoreInfo;

class StoreController extends Controller
{
    public function index()
    {
        $storeInfo = StoreInfo::getStoreInfo();
        return view('public.store.index', compact('storeInfo'));
    }
}
