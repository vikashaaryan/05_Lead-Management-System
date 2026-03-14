<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\LeadTimeline;
use App\Models\User;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
{
    $query = Lead::with(['creator', 'assignee'])->latest();

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('lead_uid', 'like', "%{$search}%")
                ->orWhere('business_name', 'like', "%{$search}%")
                ->orWhere('contact_person', 'like', "%{$search}%")
                ->orWhere('mobile_number', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        });
    }

    if ($request->filled('status')) {
        $query->where('current_status', $request->status);
    }

    if ($request->filled('assigned_to')) {
        $query->where('assigned_to', $request->assigned_to);
    }

    if ($request->filled('city')) {
        $query->where('city', 'like', '%' . $request->city . '%');
    }

    if ($request->filled('lead_source')) {
        $query->where('lead_source', 'like', '%' . $request->lead_source . '%');
    }

    if ($request->filled('from_date')) {
        $query->whereDate('created_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('created_at', '<=', $request->to_date);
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

    $users = User::whereIn('role', ['team_leader', 'sales'])
        ->select('id', 'name')
        ->get();

    return view('admin.leads.index', compact('leads', 'statuses', 'users'));
}

    public function create()
    {
        $users = User::select('id', 'name')->get();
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

        return view('admin.leads.create', compact('users', 'statuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_name'        => 'required|string|max:255',
            'contact_person'       => 'required|string|max:255',
            'mobile_number'        => 'required|string|max:20',
            'whatsapp_number'      => 'nullable|string|max:20',
            'email'                => 'nullable|email|max:255',
            'city'                 => 'nullable|string|max:255',
            'service_required'     => 'nullable|string|max:255',
            'lead_source'          => 'nullable|string|max:255',
            'budget'               => 'nullable|numeric',
            'current_status'       => 'required|string|max:100',
            'next_follow_up_date'  => 'nullable|date',
            'deal_value'           => 'nullable|numeric',
            'commission'           => 'nullable|numeric',
            'remarks'              => 'nullable|string',
            'assigned_to'          => 'nullable|exists:users,id',
        ]);

        $lastId = Lead::max('id') + 1;
        $leadUid = 'LD-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);

        $lead = Lead::create([
            'lead_uid'             => $leadUid,
            'created_by'           => auth()->id() ?? 1,
            'assigned_to'          => $request->assigned_to,
             'assigned_by'          => $request->assigned_to ? (auth()->id() ?? 1) : null,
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
            'lead_id'     => $lead->id,
            'user_id'     => auth()->id() ?? 1,
            'action'      => 'Lead Created',
            'description' => "Lead {$lead->lead_uid} created with status {$lead->current_status}",
        ]);

        if ($lead->assigned_to) {
            LeadTimeline::create([
                'lead_id'     => $lead->id,
                'user_id'     => auth()->id() ?? 1,
                'action'      => 'Lead Assigned',
                'description' => "Lead assigned to user ID {$lead->assigned_to}",
            ]);
        }

        return redirect()->route('admin.leads.index')->with('success', 'Lead added successfully.');
    }

    public function show($id)
    {
      $lead = Lead::with([
        'creator',
        'assignee',
        'assigner',
        'timelines.user',
        'notes.user'
    ])->findOrFail($id);

    return view('admin.leads.show', compact('lead'));
    }
    public function editStatus($id)
{
    $lead = Lead::findOrFail($id);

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

    return view('admin.leads.edit-status', compact('lead', 'statuses'));
}
public function updateStatus(Request $request, $id)
{
    $lead = Lead::findOrFail($id);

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
        'lead_id'     => $lead->id,
        'user_id'     => auth()->id() ?? 1,
        'action'      => 'Status Updated',
        'description' => "Status changed from {$oldStatus} to {$newStatus}",
    ]);

    if ($request->filled('remarks')) {
        LeadTimeline::create([
            'lead_id'     => $lead->id,
            'user_id'     => auth()->id() ?? 1,
            'action'      => 'Remarks Updated',
            'description' => "Remarks/follow-up note updated by admin",
        ]);
    }

    return redirect()->route('admin.leads.show', $lead->id)
        ->with('success', 'Lead status updated successfully.');
}
public function assignForm($id)
{
    $lead = Lead::with('assignee')->findOrFail($id);

    $users = User::whereIn('role', ['team_leader', 'sales'])
        ->select('id', 'name', 'role')
        ->get();

    return view('admin.leads.assign', compact('lead', 'users'));
}

public function assignLead(Request $request, $id)
{
    $lead = Lead::findOrFail($id);

    $request->validate([
        'assigned_to' => 'required|exists:users,id',
    ]);

    $wasAssigned = !is_null($lead->assigned_to);
    $oldAssignedUser = $lead->assignee ? $lead->assignee->name : 'Not Assigned';
    $newUser = User::findOrFail($request->assigned_to);

    $lead->update([
        'assigned_to' => $newUser->id,
        'assigned_by' => auth()->id() ?? 1,
    ]);

    LeadTimeline::create([
        'lead_id'     => $lead->id,
        'user_id'     => auth()->id() ?? 1,
        'action'      => $wasAssigned ? 'Lead Reassigned' : 'Lead Assigned',
        'description' => "Lead {$lead->lead_uid} assigned from {$oldAssignedUser} to {$newUser->name}",
    ]);

    return redirect()->route('admin.leads.show', $lead->id)
        ->with('success', 'Lead assigned successfully.');
}
public function createNote($id)
{
    $lead = Lead::findOrFail($id);

    return view('admin.leads.add-note', compact('lead'));
}
public function storeNote(Request $request, $id)
{
    $lead = Lead::findOrFail($id);

    $request->validate([
        'note' => 'required|string',
        'next_follow_up_date' => 'nullable|date',
    ]);

    $note = LeadNote::create([
        'lead_id' => $lead->id,
        'user_id' => auth()->id() ?? 1,
        'note' => $request->note,
        'next_follow_up_date' => $request->next_follow_up_date,
    ]);

    if ($request->filled('next_follow_up_date')) {
        $lead->update([
            'next_follow_up_date' => $request->next_follow_up_date,
        ]);
    }

    LeadTimeline::create([
        'lead_id' => $lead->id,
        'user_id' => auth()->id() ?? 1,
        'action' => 'Follow-up Note Added',
        'description' => 'Follow-up note added for lead ' . $lead->lead_uid,
    ]);

    if ($request->filled('next_follow_up_date')) {
        LeadTimeline::create([
            'lead_id' => $lead->id,
            'user_id' => auth()->id() ?? 1,
            'action' => 'Follow-up Scheduled',
            'description' => 'Next follow-up date set to ' . $request->next_follow_up_date,
        ]);
    }

    return redirect()->route('admin.leads.show', $lead->id)
        ->with('success', 'Follow-up note added successfully.');
}
 public function edit($id)
    {
        $lead = Lead::findOrFail($id);

        $users = User::whereIn('role', ['team_leader', 'sales'])
            ->select('id', 'name', 'role')
            ->get();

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

        return view('admin.leads.edit', compact('lead', 'users', 'statuses'));
    }

    public function update(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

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

        $changes = [];

        if ($lead->business_name != $request->business_name) {
            $changes[] = "Business Name: {$lead->business_name} → {$request->business_name}";
        }

        if ($lead->contact_person != $request->contact_person) {
            $changes[] = "Contact Person: {$lead->contact_person} → {$request->contact_person}";
        }

        if ($lead->mobile_number != $request->mobile_number) {
            $changes[] = "Mobile: {$lead->mobile_number} → {$request->mobile_number}";
        }

        if ($lead->email != $request->email) {
            $changes[] = "Email updated";
        }

        if ($lead->city != $request->city) {
            $changes[] = "City: {$lead->city} → {$request->city}";
        }

        if ($lead->current_status != $request->current_status) {
            $changes[] = "Status: {$lead->current_status} → {$request->current_status}";
        }

        if ($lead->next_follow_up_date != $request->next_follow_up_date) {
            $changes[] = "Next Follow-up Date updated";
        }

        if ($lead->assigned_to != $request->assigned_to) {
            $oldAssignee = optional($lead->assignee)->name ?? 'Not Assigned';
            $newAssignee = $request->assigned_to
                ? optional(User::find($request->assigned_to))->name
                : 'Not Assigned';

            $changes[] = "Assigned To: {$oldAssignee} → {$newAssignee}";
        }

        $lead->update([
            'business_name'       => $request->business_name,
            'contact_person'      => $request->contact_person,
            'mobile_number'       => $request->mobile_number,
            'whatsapp_number'     => $request->whatsapp_number,
            'email'               => $request->email,
            'city'                => $request->city,
            'service_required'    => $request->service_required,
            'lead_source'         => $request->lead_source,
            'budget'              => $request->budget,
            'current_status'      => $request->current_status,
            'next_follow_up_date' => $request->next_follow_up_date,
            'deal_value'          => $request->deal_value,
            'commission'          => $request->commission,
            'remarks'             => $request->remarks,
            'assigned_to'         => $request->assigned_to,
            'assigned_by'         => $request->assigned_to ? (auth()->id() ?? 1) : null,
        ]);

        LeadTimeline::create([
            'lead_id'     => $lead->id,
            'user_id'     => auth()->id() ?? 1,
            'action'      => 'Lead Updated',
            'description' => count($changes)
                ? 'Updated fields: ' . implode(', ', $changes)
                : 'Lead details updated',
        ]);

        return redirect()->route('admin.leads.show', $lead->id)
            ->with('success', 'Lead updated successfully.');
    }
    public function destroy($id)
{
    $lead = Lead::with('assignee')->findOrFail($id);

    $leadUid = $lead->lead_uid;
    $businessName = $lead->business_name;
    $assignedTo = $lead->assignee->name ?? 'Not Assigned';

    // delete se pehle timeline entry
    LeadTimeline::create([
        'lead_id'     => $lead->id,
        'user_id'     => auth()->id() ?? 1,
        'action'      => 'Lead Deleted',
        'description' => "Lead {$leadUid} ({$businessName}) assigned to {$assignedTo} was deleted by admin",
    ]);

    $lead->delete();

    return redirect()->route('admin.leads.index')
        ->with('success', 'Lead deleted successfully.');
}
}
