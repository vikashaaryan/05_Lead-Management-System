@extends('layout.admin-layout')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Lead Details -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border p-6">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Lead Details</h2>

            <div class="flex gap-2 flex-wrap">
                <a href="{{ route('admin.leads.edit', $lead->id) }}"
                    class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
                    Edit Lead
                </a>

                <a href="{{ route('admin.leads.editStatus', $lead->id) }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Update Status
                </a>

                <a href="{{ route('admin.leads.assignForm', $lead->id) }}"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                    Assign Lead
                </a>

                <a href="{{ route('admin.leads.createNote', $lead->id) }}"
                    class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                    Add Note
                </a>

                <form action="{{ route('admin.leads.destroy', $lead->id) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this lead?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                        Delete Lead
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

            <div><strong>Lead ID:</strong> {{ $lead->lead_uid }}</div>
            <div><strong>Business Name:</strong> {{ $lead->business_name }}</div>

            <div><strong>Contact Person:</strong> {{ $lead->contact_person }}</div>
            <div><strong>Mobile:</strong> {{ $lead->mobile_number }}</div>

            <div><strong>WhatsApp:</strong> {{ $lead->whatsapp_number }}</div>
            <div><strong>Email:</strong> {{ $lead->email }}</div>

            <div><strong>City:</strong> {{ $lead->city }}</div>
            <div><strong>Service:</strong> {{ $lead->service_required }}</div>

            <div><strong>Lead Source:</strong> {{ $lead->lead_source }}</div>
            <div><strong>Status:</strong> {{ $lead->current_status }}</div>

            <div><strong>Budget:</strong> {{ $lead->budget }}</div>
            <div><strong>Deal Value:</strong> {{ $lead->deal_value }}</div>

            <div><strong>Commission:</strong> {{ $lead->commission }}</div>
            <div><strong>Assigned To:</strong> {{ $lead->assignee->name ?? 'Not Assigned' }}</div>

            <div><strong>Assigned By:</strong> {{ $lead->assigner->name ?? '-' }}</div>
            <div><strong>Created By:</strong> {{ $lead->creator->name ?? 'Admin' }}</div>

            <div><strong>Next Follow-up:</strong> {{ $lead->next_follow_up_date ?? '-' }}</div>

            <div class="md:col-span-2">
                <strong>Remarks:</strong> {{ $lead->remarks ?? '-' }}
            </div>

        </div>
    </div>


    <!-- Right Section -->
    <div class="space-y-6">

        <!-- Timeline -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Timeline</h3>

            <div class="space-y-4">
                @forelse($lead->timelines as $timeline)
                    <div class="border-l-4 border-purple-500 pl-4">
                        <p class="font-medium text-sm">{{ $timeline->action }}</p>
                        <p class="text-sm text-gray-500">{{ $timeline->description }}</p>
                        <p class="text-xs text-gray-400 mt-1">
                            {{ $timeline->created_at->format('d M Y, h:i A') }}
                            @if ($timeline->user)
                                by {{ $timeline->user->name }}
                            @endif
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No timeline records.</p>
                @endforelse
            </div>
        </div>


        <!-- Follow-up Notes -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Follow-up Notes</h3>

            <div class="space-y-4">
                @forelse($lead->notes as $note)
                    <div class="border rounded-lg p-4">
                        <p class="text-sm text-gray-700">{{ $note->note }}</p>

                        <div class="mt-2 text-xs text-gray-500 flex justify-between">
                            <span>
                                Added on {{ $note->created_at->format('d M Y, h:i A') }}
                                @if ($note->user)
                                    by {{ $note->user->name }}
                                @endif
                            </span>

                            <span>
                                Next Follow-up: {{ $note->next_follow_up_date ?? '-' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No follow-up notes found.</p>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection