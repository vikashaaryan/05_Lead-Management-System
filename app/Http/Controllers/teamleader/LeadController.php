<?php

namespace App\Http\Controllers\teamleader;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadTimeline;
use App\Models\User;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    private function getLeader()
    {
        // login ke baad auth()->user() use karna
        return User::where('role', 'team_leader')->firstOrFail();
    }

    private function getTeamSalesIds($leaderId)
    {
        return User::where('leader_id', $leaderId)
            ->where('role', 'sales')
            ->pluck('id');
    }

    public function index(Request $request)
    {
        $leader = $this->getLeader();
        $teamUserIds = $this->getTeamSalesIds($leader->id);

        $query = Lead::with(['assignee', 'creator'])
            ->whereIn('assigned_to', $teamUserIds)
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('lead_uid', 'like', "%{$search}%")
                    ->orWhere('business_name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('mobile_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('current_status', $request->status);
        }

        $leads = $query->paginate(10)->withQueryString();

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

        $salesUsers = User::where('leader_id', $leader->id)
            ->where('role', 'sales')
            ->get();

        return view('teamleader.leads.index', compact('leads', 'statuses', 'salesUsers'));
    }

    public function show($id)
    {
        $leader = $this->getLeader();
        $teamUserIds = $this->getTeamSalesIds($leader->id);

        $lead = Lead::with(['assignee', 'creator', 'timelines.user', 'notes.user'])
            ->whereIn('assigned_to', $teamUserIds)
            ->findOrFail($id);

        return view('teamleader.leads.show', compact('lead'));
    }

    public function create()
    {
        $leader = $this->getLeader();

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

        $salesUsers = User::where('leader_id', $leader->id)
            ->where('role', 'sales')
            ->get();

        return view('teamleader.leads.create', compact('statuses', 'salesUsers'));
    }

    public function store(Request $request)
    {
        $leader = $this->getLeader();

        $request->validate([
            'business_name'       => 'required|string|max:255',
            'contact_person'      => 'required|string|max:255',
            'mobile_number'       => 'required|string|max:20',
            'whatsapp_number'     => 'nullable|string|max:20',
            'email'               => 'nullable|email|max:255',
            'city'                => 'nullable|string|max:255',
            'service_required'    => 'nullable|string|max:255',
            'lead_source'         => 'nullable|string|max:255',
            'budget'              => 'nullable|numeric',
            'current_status'      => 'required|string|max:100',
            'next_follow_up_date' => 'nullable|date',
            'deal_value'          => 'nullable|numeric',
            'commission'          => 'nullable|numeric',
            'remarks'             => 'nullable|string',
            'assigned_to'         => 'nullable|exists:users,id',
        ]);

        $lastId = Lead::max('id') + 1;
        $leadUid = 'LD-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);

        $lead = Lead::create([
            'lead_uid'             => $leadUid,
            'created_by'           => $leader->id,
            'assigned_to'          => $request->assigned_to,
            'assigned_by'          => $request->assigned_to ? $leader->id : null,
            'business_name'        => $request->business_name,
            'contact_person'       => $request->contact_person,
            'mobile_number'        => $request->mobile_number,
            'whatsapp_number'      => $request->whatsapp_number,
            'email'                => $request->email,
            'city'                 => $request->city,
            'service_required'     => $request->service_required,
            'lead_source'          => $request->lead_source,
            'budget'               => $request->budget,
            'current_status'       => $request->current_status,
            'next_follow_up_date'  => $request->next_follow_up_date,
            'deal_value'           => $request->deal_value,
            'commission'           => $request->commission,
            'remarks'              => $request->remarks,
        ]);

        LeadTimeline::create([
            'lead_id' => $lead->id,
            'user_id' => $leader->id,
            'action' => 'Lead Created',
            'description' => "Lead {$lead->lead_uid} created by Team Leader",
        ]);

        if ($lead->assigned_to) {
            LeadTimeline::create([
                'lead_id' => $lead->id,
                'user_id' => $leader->id,
                'action' => 'Lead Assigned',
                'description' => "Lead assigned by Team Leader",
            ]);
        }

        return redirect()->route('teamleader.leads.index')->with('success', 'Lead created successfully.');
    }

    public function editStatus($id)
    {
        $leader = $this->getLeader();
        $teamUserIds = $this->getTeamSalesIds($leader->id);

        $lead = Lead::whereIn('assigned_to', $teamUserIds)->findOrFail($id);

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

        return view('teamleader.leads.edit-status', compact('lead', 'statuses'));
    }

    public function updateStatus(Request $request, $id)
    {
        $leader = $this->getLeader();
        $teamUserIds = $this->getTeamSalesIds($leader->id);

        $lead = Lead::whereIn('assigned_to', $teamUserIds)->findOrFail($id);

        $request->validate([
            'current_status' => 'required|string|max:100',
            'next_follow_up_date' => 'nullable|date',
            'remarks' => 'nullable|string',
        ]);

        $oldStatus = $lead->current_status;
        $newStatus = $request->current_status;

        $lead->update([
            'current_status' => $newStatus,
            'next_follow_up_date' => $request->next_follow_up_date,
            'remarks' => $request->remarks,
        ]);

        LeadTimeline::create([
            'lead_id' => $lead->id,
            'user_id' => $leader->id,
            'action' => 'Status Updated',
            'description' => "Status changed from {$oldStatus} to {$newStatus} by Team Leader",
        ]);

        return redirect()->route('teamleader.leads.show', $lead->id)
            ->with('success', 'Lead status updated successfully.');
    }

    public function assignForm($id)
    {
        $leader = $this->getLeader();
        $teamUserIds = $this->getTeamSalesIds($leader->id);

        $lead = Lead::with('assignee')
            ->whereIn('assigned_to', $teamUserIds)
            ->orWhereNull('assigned_to')
            ->findOrFail($id);

        $salesUsers = User::where('leader_id', $leader->id)
            ->where('role', 'sales')
            ->get();

        return view('teamleader.leads.assign', compact('lead', 'salesUsers'));
    }

    public function assignLead(Request $request, $id)
    {
        $leader = $this->getLeader();
        $salesUsers = User::where('leader_id', $leader->id)
            ->where('role', 'sales')
            ->pluck('id');

        $lead = Lead::findOrFail($id);

        $request->validate([
            'assigned_to' => 'required|in:' . $salesUsers->implode(','),
        ]);

        $oldAssignee = $lead->assignee->name ?? 'Not Assigned';
        $newUser = User::findOrFail($request->assigned_to);

        $lead->update([
            'assigned_to' => $newUser->id,
            'assigned_by' => $leader->id,
        ]);

        LeadTimeline::create([
            'lead_id' => $lead->id,
            'user_id' => $leader->id,
            'action' => 'Lead Reassigned',
            'description' => "Lead reassigned from {$oldAssignee} to {$newUser->name} by Team Leader",
        ]);

        return redirect()->route('teamleader.leads.show', $lead->id)
            ->with('success', 'Lead assigned successfully.');
    }
}