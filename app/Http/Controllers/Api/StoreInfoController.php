<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreInfoRequest;
use App\Models\StoreInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreInfoController extends Controller
{
    public function show()
    {
        $storeInfo = StoreInfo::getStoreInfo();

        return response()->json([
            'success' => true,
            'data' => $storeInfo,
        ]);
    }

    public function update(StoreInfoRequest $request)
    {
        $storeInfo = StoreInfo::getStoreInfo();
        $data = $request->validated();

        if ($request->hasFile('banner')) {
            if ($storeInfo->banner) {
                Storage::disk('public')->delete($storeInfo->banner);
            }
            $data['banner'] = $request->file('banner')->store('store', 'public');
        }

        $storeInfo->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Informasi toko berhasil diperbarui.',
            'data' => $storeInfo,
        ]);
    }
}
