<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Tool;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $isManager = $user->canManage();

        $totalTools = Tool::count();
        $totalUnits = (int) Tool::sum('quantity');
        $availableUnits = (int) Tool::sum('quantity_available');
        $borrowedUnits = max(0, $totalUnits - $availableUnits);

        $base = Borrowing::query()
            ->when(! $isManager, fn ($q) => $q->where('user_id', $user->id));

        // Overdue dihitung setelah akhir hari tenggat WIB, bukan tepat jam 00:00.
        $overdueCutoff = now()->timezone(Borrowing::DISPLAY_TIMEZONE)->startOfDay()->utc();

        $overdue = (clone $base)
            ->whereNotIn('status', ['dikembalikan', 'ditolak'])
            ->whereNotNull('due_at')
            ->where('due_at', '<', $overdueCutoff)
            ->count();

        return view('dashboard', [
            'totalTools' => $totalTools,
            'totalUnits' => $totalUnits,
            'availableUnits' => $availableUnits,
            'borrowedUnits' => $borrowedUnits,
            'overdue' => $overdue,
            'activeBorrowings' => (clone $base)->with(['items.tool', 'user'])
                ->whereIn('status', ['dipinjam', 'disetujui'])
                ->latest()
                ->take(8)
                ->get(),
            'recentBorrowings' => (clone $base)->with(['items.tool', 'user'])
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
