<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class MenuController extends Controller
{
    /**
     * Display the home page with the list of available menu items.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $menus = Menu::all();

        return view('home', compact('menus'));
    }
}
