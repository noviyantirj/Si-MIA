<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Tool;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalTools = Tool::count();
        $totalUnits = (int) Tool::sum('quantity');
        $availableUnits = (int) Tool::sum('quantity_available');
        $borrowedUnits = max(0, $totalUnits - $availableUnits);

        $overdue = Borrowing::whereNotIn('status', ['dikembalikan', 'ditolak'])
            ->whereNotNull('due_at')
            ->where('due_at', '<', now())
            ->count();

        return view('dashboard', [
            'totalTools' => $totalTools,
            'totalUnits' => $totalUnits,
            'availableUnits' => $availableUnits,
            'borrowedUnits' => $borrowedUnits,
            'overdue' => $overdue,
            'activeBorrowings' => Borrowing::with('tool')
                ->whereIn('status', ['dipinjam', 'disetujui'])
                ->latest()
                ->take(8)
                ->get(),
            'recentBorrowings' => Borrowing::with('tool')->latest()->take(8)->get(),
        ]);
    }
}
