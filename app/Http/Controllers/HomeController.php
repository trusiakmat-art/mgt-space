<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Wyświetlanie strony głównej z listą produktów
    public function index(Request $request)
    {
        // Pobieramy zapytanie wyszukiwania
        $search = $request->input('search');

        // Pobieramy produkty z bazy danych z paginacją (np. 3 produkty na stronę, by łatwo przetestować paginację!)
        $products = Product::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('description', 'like', "%{$search}%");
        })->paginate(3);

        return view('home', compact('products', 'search'));
    }
}