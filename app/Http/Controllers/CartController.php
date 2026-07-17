<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Wyświetlenie zawartości koszyka
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    // Dodawanie produktu do koszyka
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Walidacja stanu magazynowego
        if ($product->stock <= 0) {
            return redirect()->back()->with('error', 'Ten produkt jest obecnie niedostępny.');
        }

        $cart = session()->get('cart', []);

        // Jeśli produkt już jest w koszyku, zwiększamy ilość
        if (isset($cart[$id])) {
            if ($cart[$id]['quantity'] < $product->stock) {
                $cart[$id]['quantity']++;
            } else {
                return redirect()->back()->with('error', 'Nie możesz dodać więcej sztuk niż jest dostępnych na magazynie.');
            }
        } else {
            // Jeśli nie ma, dodajemy nowy element
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produkt został dodany do koszyka!');
    }

    // Usunięcie produktu z koszyka
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produkt usunięty z koszyka.');
    }

    // Złożenie zamówienia (symulacja zakupu)
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Twój koszyk jest pusty.');
        }

        // Aktualizacja stanów magazynowych w bazie danych
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $product->stock = max(0, $product->stock - $item['quantity']);
                $product->save();
            }
        }

        // Czyszczenie koszyka po zakupie
        session()->forget('cart');

        return redirect()->route('home')->with('success', 'Zamówienie zostało złożone pomyślnie! Dziękujemy za zakupy w mgt space.');
    }
}