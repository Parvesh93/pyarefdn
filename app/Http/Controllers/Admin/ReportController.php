<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        $from = $validated['from'] ?? now()->startOfYear()->toDateString();
        $to = $validated['to'] ?? now()->toDateString();

        $donations = DB::table('donations')->whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59']);
        if (Schema::hasColumn('donations', 'status')) {
            $donations->where('status', 1);
        }
        if (Schema::hasColumn('donations', 'payment_status')) {
            $donations->where('payment_status', 'completed');
        }

        $summary = [
            'donations' => (clone $donations)->count(),
            'amount' => (float) (clone $donations)->sum('amount'),
            'donors' => Schema::hasTable('donors') ? DB::table('donors')->count() : 0,
            'volunteers' => Schema::hasTable('volunteers') ? DB::table('volunteers')->count() : 0,
            'campaigns' => Schema::hasTable('campaigns') ? DB::table('campaigns')->count() : 0,
            'projects' => Schema::hasTable('projects') ? DB::table('projects')->count() : 0,
        ];

        $monthly = (clone $donations)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as period, COUNT(*) as total, SUM(amount) as amount")
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $campaigns = (clone $donations)
            ->selectRaw("COALESCE(NULLIF(campaign, ''), 'General') as campaign_name, COUNT(*) as total, SUM(amount) as amount")
            ->groupBy('campaign_name')
            ->orderByDesc('amount')
            ->limit(12)
            ->get();

        return view('admin.reports.index', compact('summary', 'monthly', 'campaigns', 'from', 'to'));
    }
}
