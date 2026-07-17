<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function dashboard()
    {
        return view('moderator.dashboard');
    }

    public function index()
    {
        $products = Product::all();
        return view('moderator.products.index', compact('products'));
    }

    public function create()
    {
        return view('moderator.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Product::create($validated);

        return redirect()->route('moderator.products.index')->with('success', 'Produkt został dodany do katalogu.');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('moderator.products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('moderator.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('moderator.products.index')->with('success', 'Dane produktu zostały zaktualizowane.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('moderator.products.index')->with('success', 'Produkt został usunięty.');
    }
}