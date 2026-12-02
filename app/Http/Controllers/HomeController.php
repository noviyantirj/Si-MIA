<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Tool;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /** Landing page (desain Neo-brutalism Si MIA, konteks Kelompok 3). */
    public function index(): View
    {
        $stats = [
            'tools' => Tool::count(),
            'categories' => Tool::distinct()->count('category'),
            'available' => (int) Tool::sum('quantity_available'),
            'active' => Borrowing::whereIn('status', ['diajukan', 'disetujui', 'dipinjam'])->count(),
            'returned' => Borrowing::where('status', 'dikembalikan')->count(),
        ];

        return view('home', compact('stats'));
    }
}
