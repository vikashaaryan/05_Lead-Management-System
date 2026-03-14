<?php

namespace App\Http\Controllers\teamleader;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadTimeline;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
  public function dashboard()
    {
        // Abhi testing ke liye hardcoded team leader
        // login ke baad auth()->user() kar dena
        $leader = User::where('role', 'team_leader')->firstOrFail();

        $teamUserIds = User::where('leader_id', $leader->id)
            ->where('role', 'sales')
            ->pluck('id');

        $today = Carbon::today();

        $teamLeadsCount = Lead::whereIn('assigned_to', $teamUserIds)->count();

        $teamRevenue = Lead::whereIn('assigned_to', $teamUserIds)
            ->where('current_status', 'Closed Won')
            ->sum('deal_value');

        $pendingFollowups = Lead::whereIn('assigned_to', $teamUserIds)
            ->whereNotNull('next_follow_up_date')
            ->whereDate('next_follow_up_date', '<=', $today)
            ->whereNotIn('current_status', ['Closed Won', 'Closed Lost'])
            ->count();

        $recentLeads = Lead::with('assignee')
            ->whereIn('assigned_to', $teamUserIds)
            ->latest()
            ->take(8)
            ->get();

        $recentActivities = LeadTimeline::with(['user', 'lead'])
            ->whereHas('lead', function ($q) use ($teamUserIds) {
                $q->whereIn('assigned_to', $teamUserIds);
            })
            ->latest()
            ->take(8)
            ->get();

        $salesPerformance = Lead::select(
                'assigned_to',
                DB::raw('COUNT(*) as total_leads'),
                DB::raw("SUM(CASE WHEN current_status = 'Closed Won' THEN deal_value ELSE 0 END) as total_revenue")
            )
            ->whereIn('assigned_to', $teamUserIds)
            ->groupBy('assigned_to')
            ->with('assignee:id,name')
            ->get();

        return view('teamleader.dashboard', compact(
            'leader',
            'teamLeadsCount',
            'teamRevenue',
            'pendingFollowups',
            'recentLeads',
            'recentActivities',
            'salesPerformance'
        ));
    }
}
