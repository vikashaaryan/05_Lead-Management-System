@extends('layout.team-leader')

@section('content')
    <main class="p-6 space-y-6">

        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Team Leads</h2>
                <p class="text-sm text-gray-500">Only your team leads</p>
            </div>

            <a href="{{ route('teamleader.leads.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Add New Lead
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-4">
            <form method="GET" action="{{ route('teamleader.leads.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search lead"
                    class="border rounded-lg px-3 py-2">

                <select name="status" class="border rounded-lg px-3 py-2">
                    <option value="">All Status</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>

                <button class="bg-blue-600 text-white rounded-lg px-4 py-2">Filter</button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Lead ID</th>
                        <th class="px-4 py-3 text-left">Business</th>
                        <th class="px-4 py-3 text-left">Assigned To</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Follow-up</th>
                        <th class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($leads as $lead)
                        <tr>
                            <td class="px-4 py-3">{{ $lead->lead_uid }}</td>
                            <td class="px-4 py-3">{{ $lead->business_name }}</td>
                            <td class="px-4 py-3">{{ $lead->assignee->name ?? 'Not Assigned' }}</td>
                            <td class="px-4 py-3">{{ $lead->current_status }}</td>
                            <td class="px-4 py-3">{{ $lead->next_follow_up_date ?? '-' }}</td>
                            <td class="px-4 py-3 flex gap-3">
                                <a href="{{ route('teamleader.leads.show', $lead->id) }}" class="text-blue-600">View</a>
                                <a href="{{ route('teamleader.leads.editStatus', $lead->id) }}" class="text-green-600">Status</a>
                                <a href="{{ route('teamleader.leads.assignForm', $lead->id) }}" class="text-purple-600">Assign</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-4 text-center text-gray-500">No leads found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4">
                {{ $leads->links() }}
            </div>
        </div>

    </main>
@endsection