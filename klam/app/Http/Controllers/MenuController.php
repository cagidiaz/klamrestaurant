<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $menus = Menu::query()->where('status', 1)
            ->orderBy('position', 'asc')->get();
        
        return view('menu', compact('menus'));
    }
}
