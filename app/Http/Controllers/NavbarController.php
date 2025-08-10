<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Navbar;

class NavbarController extends Controller
{
    public function getByRole($role)
    {
        $menus = Navbar::where('role', $role)->get();
        return response()->json($menus);
    }
}
