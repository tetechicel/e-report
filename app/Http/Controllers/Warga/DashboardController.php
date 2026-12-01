<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            'pending' => $user->laporan()->where('status', 'pending')->count(),
            'proses' => $user->laporan()->where('status', 'proses')->count(),
            'selesai' => $user->laporan()->where('status', 'selesai')->count(),
        ];

        $total = array_sum($stats);

        $recent = $user->laporan()->latest()->limit(5)->get();
        return view('warga.dashboard', compact('user', 'stats', 'total', 'recent'));
    }
}
