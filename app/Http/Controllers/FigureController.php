<?php

namespace App\Http\Controllers;

use App\Models\Figure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FigureController extends Controller
{
    public function index(Request $request)
    {
        $query = Figure::latest();

        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $figures = $query->get();
        $selectedCategory = $request->category;

        return view('dashboard.figures.index', compact('figures', 'selectedCategory'));
    }

    public function create()
    {
        $categories = Figure::getCategories();
        return view('dashboard.figures.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'series' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('figures', 'public');
        }

        Figure::create($validated);

        return redirect()->route('figures.index')
            ->with('success', 'Figure berhasil ditambahkan!');
    }

    public function show(Figure $figure)
    {
        return view('dashboard.figures.show', compact('figure'));
    }

    public function edit(Figure $figure)
    {
        $categories = Figure::getCategories();
        return view('dashboard.figures.edit', compact('figure', 'categories'));
    }

    public function update(Request $request, Figure $figure)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'series' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($figure->image) {
                Storage::disk('public')->delete($figure->image);
            }
            $validated['image'] = $request->file('image')->store('figures', 'public');
        }

        $figure->update($validated);

        return redirect()->route('figures.index')
            ->with('success', 'Figure berhasil diupdate!');
    }

    public function destroy(Figure $figure)
    {
        if ($figure->image) {
            Storage::disk('public')->delete($figure->image);
        }

        $figure->delete();

        return redirect()->route('figures.index')
            ->with('success', 'Figure berhasil dihapus!');
    }
}
