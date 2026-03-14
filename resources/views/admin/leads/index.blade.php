@extends('layout.admin-layout')

@section('content')
    <main class="p-6 space-y-6">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">All Leads</h2>
                <p class="text-sm text-gray-500">Manage, search and filter all leads</p>
            </div>

            <a href="{{ route('admin.leads.create') }}"
                class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                <i class="fas fa-plus mr-2"></i>Add Lead
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm border p-4">
            <form method="GET" action="{{ route('admin.leads.index') }}"
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                <div>
                    <label class="block text-sm font-medium mb-1">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Lead ID / Business / Contact / Mobile"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="status" class="w-full border rounded-lg px-3 py-2">
                        <option value="">All Status</option>
                        @foreach ($statuses as $status)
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
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ request('assigned_to') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">City</label>
                    <input type="text" name="city" value="{{ request('city') }}" placeholder="City"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Lead Source</label>
                    <input type="text" name="lead_source" value="{{ request('lead_source') }}"
                        placeholder="Website / Facebook / Referral"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                        <i class="fas fa-filter mr-2"></i>Filter
                    </button>

                    <a href="{{ route('admin.leads.index') }}"
                        class="border px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Leads Table -->
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Lead List</h3>
                <span class="text-sm text-gray-500">Total: {{ $leads->total() }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-left">Lead ID</th>
                            <th class="px-4 py-3 text-left">Business</th>
                            <th class="px-4 py-3 text-left">Contact</th>
                            <th class="px-4 py-3 text-left">Assigned To</th>
                            <th class="px-4 py-3 text-left">City</th>
                            <th class="px-4 py-3 text-left">Source</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Follow-up</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($leads as $lead)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">{{ $lead->lead_uid }}</td>

                                <td class="px-4 py-3">
                                    <div>{{ $lead->business_name }}</div>
                                    <div class="text-xs text-gray-500">
                                        {{ $lead->created_at->format('d M, Y') }}
                                    </div>
                                </td>

                                <td class="px-4 py-3">
                                    <div>{{ $lead->contact_person }}</div>
                                    <div class="text-xs text-gray-500">{{ $lead->mobile_number }}</div>
                                </td>

                                <td class="px-4 py-3">
                                    {{ $lead->assignee->name ?? 'Not Assigned' }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $lead->city ?? '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $lead->lead_source ?? '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if ($lead->current_status == 'New') bg-gray-100 text-gray-700
                                        @elseif ($lead->current_status == 'Contacted') bg-blue-100 text-blue-700
                                        @elseif ($lead->current_status == 'Follow-up') bg-yellow-100 text-yellow-700
                                        @elseif ($lead->current_status == 'Interested') bg-green-100 text-green-700
                                        @elseif ($lead->current_status == 'Proposal Sent') bg-purple-100 text-purple-700
                                        @elseif ($lead->current_status == 'Negotiation') bg-red-100 text-red-700
                                        @elseif ($lead->current_status == 'Closed Won') bg-green-100 text-green-800
                                        @elseif ($lead->current_status == 'Closed Lost') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ $lead->current_status }}
                                    </span>
                                </td>

                                <td class="px-4 py-3">
                                    {{ $lead->next_follow_up_date ? \Carbon\Carbon::parse($lead->next_follow_up_date)->format('d M, Y') : '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3 text-gray-600">
                                        <a href="{{ route('admin.leads.show', $lead->id) }}" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.leads.edit', $lead->id) }}" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <a href="{{ route('admin.leads.editStatus', $lead->id) }}" title="Update Status">
                                            <i class="fas fa-pen"></i>
                                        </a>

                                        <form action="{{ route('admin.leads.destroy', $lead->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this lead?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete" class="text-red-600">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-4 text-center text-gray-500">
                                    No leads found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $leads->links() }}
            </div>
        </div>

    </main>
@endsection