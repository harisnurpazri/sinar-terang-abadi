<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreInfoRequest;
use App\Models\StoreInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreInfoController extends Controller
{
    public function edit()
    {
        $storeInfo = StoreInfo::getStoreInfo();
        return view('admin.store.edit', compact('storeInfo'));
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

        return redirect()->route('admin.store.edit')
            ->with('success', 'Informasi toko berhasil diperbarui.');
    }
}
