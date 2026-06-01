<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->esAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        
        return redirect()->route('catalogo.index');
    }
}