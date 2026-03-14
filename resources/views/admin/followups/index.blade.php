@extends('layout.admin-layout')

@section('content')
    <main class="p-6 space-y-6">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Follow-up Management</h2>
                <p class="text-sm text-gray-500">Track overdue, today and upcoming follow-ups</p>
            </div>

            <a href="{{ route('admin.leads.index') }}"
               class="border px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                Back to Leads
            </a>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="{{ route('admin.followups', ['type' => 'overdue']) }}"
               class="bg-white border rounded-xl p-5 shadow-sm block">
                <p class="text-sm text-gray-500">Overdue</p>
                <h3 class="text-3xl font-bold text-red-600 mt-2">{{ $overdueCount }}</h3>
            </a>

            <a href="{{ route('admin.followups', ['type' => 'today']) }}"
               class="bg-white border rounded-xl p-5 shadow-sm block">
                <p class="text-sm text-gray-500">Today</p>
                <h3 class="text-3xl font-bold text-yellow-600 mt-2">{{ $todayCount }}</h3>
            </a>

            <a href="{{ route('admin.followups', ['type' => 'upcoming']) }}"
               class="bg-white border rounded-xl p-5 shadow-sm block">
                <p class="text-sm text-gray-500">Upcoming</p>
                <h3 class="text-3xl font-bold text-green-600 mt-2">{{ $upcomingCount }}</h3>
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white border rounded-xl shadow-sm p-4">
            <form method="GET" action="{{ route('admin.followups') }}"
                  class="grid grid-cols-1 md:grid-cols-5 gap-4">

                <div>
                    <label class="block text-sm font-medium mb-1">Type</label>
                    <select name="type" class="w-full border rounded-lg px-3 py-2">
                        <option value="">All</option>
                        <option value="overdue" {{ request('type') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                        <option value="today" {{ request('type') == 'today' ? 'selected' : '' }}>Today</option>
                        <option value="upcoming" {{ request('type') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="status" class="w-full border rounded-lg px-3 py-2">
                        <option value="">All Status</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Assigned To</label>
                    <select name="assigned_to" class="w-full border rounded-lg px-3 py-2">
                        <option value="">All Users</option>
                        @foreach($assignedUsers as $user)
                            <option value="{{ $user->id }}" {{ request('assigned_to') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Lead ID / Business / Contact"
                           class="w-full border rounded-lg px-3 py-2">
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                        Filter
                    </button>

                    <a href="{{ route('admin.followups') }}"
                       class="border px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Follow-up Table -->
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Follow-up Leads</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-left">Lead ID</th>
                            <th class="px-4 py-3 text-left">Business</th>
                            <th class="px-4 py-3 text-left">Contact</th>
                            <th class="px-4 py-3 text-left">Assigned To</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Follow-up Date</th>
                            <th class="px-4 py-3 text-left">Type</th>
                            <th class="px-4 py-3 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($followups as $lead)
                            @php
                                $followupDate = \Carbon\Carbon::parse($lead->next_follow_up_date);
                                $today = \Carbon\Carbon::today();

                                if ($followupDate->lt($today)) {
                                    $type = 'Overdue';
                                    $badgeClass = 'bg-red-100 text-red-700';
                                } elseif ($followupDate->eq($today)) {
                                    $type = 'Today';
                                    $badgeClass = 'bg-yellow-100 text-yellow-700';
                                } else {
                                    $type = 'Upcoming';
                                    $badgeClass = 'bg-green-100 text-green-700';
                                }
                            @endphp

                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">{{ $lead->lead_uid }}</td>
                                <td class="px-4 py-3">{{ $lead->business_name }}</td>
                                <td class="px-4 py-3">{{ $lead->contact_person }}</td>
                                <td class="px-4 py-3">{{ $lead->assignee->name ?? 'Not Assigned' }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($lead->current_status == 'New') bg-gray-100 text-gray-700
                                        @elseif($lead->current_status == 'Contacted') bg-blue-100 text-blue-700
                                        @elseif($lead->current_status == 'Follow-up') bg-yellow-100 text-yellow-700
                                        @elseif($lead->current_status == 'Interested') bg-green-100 text-green-700
                                        @elseif($lead->current_status == 'Proposal Sent') bg-purple-100 text-purple-700
                                        @elseif($lead->current_status == 'Negotiation') bg-red-100 text-red-700
                                        @else bg-gray-100 text-gray-700
                                        @endif">
                                        {{ $lead->current_status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $followupDate->format('d M, Y') }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                        {{ $type }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 flex gap-3 text-gray-600">
                                    <a href="{{ route('admin.leads.show', $lead->id) }}" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.leads.editStatus', $lead->id) }}" title="Update Status">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="{{ route('admin.leads.createNote', $lead->id) }}" title="Add Note">
                                        <i class="fas fa-sticky-note"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-4 text-center text-gray-500">
                                    No follow-ups found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $followups->withQueryString()->links() }}
            </div>
        </div>

    </main>
@endsection