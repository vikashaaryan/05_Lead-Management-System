<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::query();

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $filteredLeadIds = (clone $query)->pluck('id');

        $totalLeads = Lead::whereIn('id', $filteredLeadIds)->count();

        $closedWon = Lead::whereIn('id', $filteredLeadIds)
            ->where('current_status', 'Closed Won')
            ->count();

        $closedLost = Lead::whereIn('id', $filteredLeadIds)
            ->where('current_status', 'Closed Lost')
            ->count();

        $totalRevenue = Lead::whereIn('id', $filteredLeadIds)
            ->where('current_status', 'Closed Won')
            ->sum('deal_value');

        $totalCommission = Lead::whereIn('id', $filteredLeadIds)
            ->where('current_status', 'Closed Won')
            ->sum('commission');

        $statusSummary = Lead::whereIn('id', $filteredLeadIds)
            ->select('current_status', DB::raw('COUNT(*) as total'))
            ->groupBy('current_status')
            ->orderBy('current_status')
            ->get();

        $salesSummary = Lead::whereIn('id', $filteredLeadIds)
            ->select(
                'assigned_to',
                DB::raw('COUNT(*) as total_leads'),
                DB::raw("SUM(CASE WHEN current_status = 'Closed Won' THEN 1 ELSE 0 END) as won_leads"),
                DB::raw("SUM(CASE WHEN current_status = 'Closed Won' THEN deal_value ELSE 0 END) as revenue"),
                DB::raw("SUM(CASE WHEN current_status = 'Closed Won' THEN commission ELSE 0 END) as commission")
            )
            ->whereNotNull('assigned_to')
            ->groupBy('assigned_to')
            ->with('assignee:id,name')
            ->get();

        $citySummary = Lead::whereIn('id', $filteredLeadIds)
            ->select(
                'city',
                DB::raw('COUNT(*) as total_leads'),
                DB::raw("SUM(CASE WHEN current_status = 'Closed Won' THEN deal_value ELSE 0 END) as revenue")
            )
            ->whereNotNull('city')
            ->groupBy('city')
            ->orderByDesc('total_leads')
            ->get();

        return view('admin.reports.index', compact(
            'totalLeads',
            'closedWon',
            'closedLost',
            'totalRevenue',
            'totalCommission',
            'statusSummary',
            'salesSummary',
            'citySummary'
        ));
    }
}