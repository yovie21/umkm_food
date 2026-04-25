<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class CartController extends Controller
{
    /**
     * Add a menu item to the session-based cart.
     * If the item already exists, increase its quantity.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function add($id)
    {
        $menu = Menu::findOrFail($id);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'nama' => $menu->nama,
                'harga' => $menu->harga,
                'qty' => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect('/cart');
    }

    /**
     * Show the shopping cart page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('cart');
    }
}
