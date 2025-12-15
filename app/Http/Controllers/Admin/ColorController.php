<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ColorRequest;
use App\Models\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index()
    {
        $colors = Color::latest()->paginate(15);
        return view('admin.colors.index', compact('colors'));
    }

    public function create()
    {
        return view('admin.colors.create');
    }

    public function store(ColorRequest $request)
    {
        Color::create($request->validated());
        return redirect()->route('admin.colors.index')
            ->with('success', 'Warna berhasil ditambahkan.');
    }

    public function show(Color $color)
    {
        return view('admin.colors.show', compact('color'));
    }

    public function edit(Color $color)
    {
        return view('admin.colors.edit', compact('color'));
    }

    public function update(ColorRequest $request, Color $color)
    {
        $color->update($request->validated());
        return redirect()->route('admin.colors.index')
            ->with('success', 'Warna berhasil diperbarui.');
    }

    public function destroy(Color $color)
    {
        if ($color->products()->count() > 0) {
            return redirect()->route('admin.colors.index')
                ->with('error', 'Warna tidak dapat dihapus karena masih memiliki produk.');
        }

        $color->delete();
        return redirect()->route('admin.colors.index')
            ->with('success', 'Warna berhasil dihapus.');
    }
}
