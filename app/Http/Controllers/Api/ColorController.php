<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ColorRequest;
use App\Models\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index(Request $request)
    {
        $query = Color::query();

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $colors = $query->latest()->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $colors,
        ]);
    }

    public function show(Color $color)
    {
        return response()->json([
            'success' => true,
            'data' => $color,
        ]);
    }

    public function store(ColorRequest $request)
    {
        $color = Color::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Warna berhasil ditambahkan.',
            'data' => $color,
        ], 201);
    }

    public function update(ColorRequest $request, Color $color)
    {
        $color->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Warna berhasil diperbarui.',
            'data' => $color,
        ]);
    }

    public function destroy(Color $color)
    {
        if ($color->products()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Warna tidak dapat dihapus karena masih memiliki produk.',
            ], 422);
        }

        $color->delete();

        return response()->json([
            'success' => true,
            'message' => 'Warna berhasil dihapus.',
        ]);
    }
}
