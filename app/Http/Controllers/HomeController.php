<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /** Landing page (desain Neo-brutalism Si MIA, konteks Kelompok 3). */
    public function index(): View
    {
        return view('home');
    }
}
