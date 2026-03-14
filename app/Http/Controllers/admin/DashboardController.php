<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadTimeline;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();

        $totalLeads = Lead::count();

        $todayLeads = Lead::whereDate('created_at', $today)->count();

        $pendingFollowups = Lead::whereNotNull('next_follow_up_date')
            ->whereDate('next_follow_up_date', '>=', $today)
            ->whereNotIn('current_status', ['Closed Won', 'Closed Lost'])
            ->count();

        $overdueFollowups = Lead::whereNotNull('next_follow_up_date')
            ->whereDate('next_follow_up_date', '<', $today)
            ->whereNotIn('current_status', ['Closed Won', 'Closed Lost'])
            ->count();

        $closedDeals = Lead::where('current_status', 'Closed Won')->count();

        $recentLeads = Lead::with('assignee')
            ->latest()
            ->take(5)
            ->get();

        $recentActivities = LeadTimeline::with(['user', 'lead'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.admin-dashboard', compact(
            'totalLeads',
            'todayLeads',
            'pendingFollowups',
            'overdueFollowups',
            'closedDeals',
            'recentLeads',
            'recentActivities'
        ));
    }

    public function followups(Request $request)
    {
        $today = Carbon::today();

        $query = Lead::with('assignee')
            ->whereNotNull('next_follow_up_date')
            ->whereNotIn('current_status', ['Closed Won', 'Closed Lost']);

        if ($request->filled('type')) {
            if ($request->type == 'overdue') {
                $query->whereDate('next_follow_up_date', '<', $today);
            } elseif ($request->type == 'today') {
                $query->whereDate('next_follow_up_date', $today);
            } elseif ($request->type == 'upcoming') {
                $query->whereDate('next_follow_up_date', '>', $today);
            }
        }

        if ($request->filled('status')) {
            $query->where('current_status', $request->status);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('lead_uid', 'like', "%{$search}%")
                    ->orWhere('business_name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%");
            });
        }

        $followups = $query->orderBy('next_follow_up_date', 'asc')->paginate(10);

        $statuses = [
            'New',
            'Contacted',
            'Follow-up',
            'Interested',
            'Proposal Sent',
            'Negotiation',
            'Closed Won',
            'Closed Lost',
        ];

        $assignedUsers = \App\Models\User::whereIn('role', ['team_leader', 'sales'])
            ->select('id', 'name')
            ->get();

        $overdueCount = Lead::whereNotNull('next_follow_up_date')
            ->whereDate('next_follow_up_date', '<', $today)
            ->whereNotIn('current_status', ['Closed Won', 'Closed Lost'])
            ->count();

        $todayCount = Lead::whereNotNull('next_follow_up_date')
            ->whereDate('next_follow_up_date', $today)
            ->whereNotIn('current_status', ['Closed Won', 'Closed Lost'])
            ->count();

        $upcomingCount = Lead::whereNotNull('next_follow_up_date')
            ->whereDate('next_follow_up_date', '>', $today)
            ->whereNotIn('current_status', ['Closed Won', 'Closed Lost'])
            ->count();

        return view('admin.followups.index', compact(
            'followups',
            'statuses',
            'assignedUsers',
            'overdueCount',
            'todayCount',
            'upcomingCount'
        ));
    }
}