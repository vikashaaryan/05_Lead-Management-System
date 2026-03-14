<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\LeadTimeline;
use App\Models\User;
use Illuminate\Http\Request;

class TimelineController extends Controller
{
      public function index(Request $request)
    {
        $query = LeadTimeline::with(['user', 'lead'])->latest();

        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('lead_id')) {
            $query->whereHas('lead', function ($q) use ($request) {
                $q->where('lead_uid', 'like', '%' . $request->lead_id . '%');
            });
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $timelines = $query->paginate(15)->withQueryString();

        $users = User::select('id', 'name')->get();

        $actions = LeadTimeline::select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('admin.timeline.index', compact('timelines', 'users', 'actions'));
    }
}
