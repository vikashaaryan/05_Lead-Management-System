@extends('layout.team-leader')

@section('content')
    <main class="p-6 space-y-6">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">Team Leader Dashboard</h2>
            <p class="text-sm text-gray-500">{{ $leader->name }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-sm border p-5">
                <p class="text-sm text-gray-500">Team Leads</p>
                <h3 class="text-3xl font-bold mt-2">{{ $teamLeadsCount }}</h3>
            </div>

            <div class="bg-white rounded-xl shadow-sm border p-5">
                <p class="text-sm text-gray-500">Team Revenue</p>
                <h3 class="text-3xl font-bold text-green-600 mt-2">₹{{ number_format($teamRevenue, 2) }}</h3>
            </div>

            <div class="bg-white rounded-xl shadow-sm border p-5">
                <p class="text-sm text-gray-500">Pending Follow-ups</p>
                <h3 class="text-3xl font-bold text-yellow-600 mt-2">{{ $pendingFollowups }}</h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border overflow-hidden">
                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Team Leads</h3>
                    <a href="{{ route('teamleader.leads.index') }}" class="text-blue-600 text-sm">View All</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left">Lead ID</th>
                                <th class="px-4 py-3 text-left">Business</th>
                                <th class="px-4 py-3 text-left">Assigned To</th>
                                <th class="px-4 py-3 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($recentLeads as $lead)
                                <tr>
                                    <td class="px-4 py-3">{{ $lead->lead_uid }}</td>
                                    <td class="px-4 py-3">{{ $lead->business_name }}</td>
                                    <td class="px-4 py-3">{{ $lead->assignee->name ?? 'Not Assigned' }}</td>
                                    <td class="px-4 py-3">{{ $lead->current_status }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-4 text-center text-gray-500">No leads found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Team Activity</h3>

                <div class="space-y-4">
                    @forelse($recentActivities as $activity)
                        <div class="border-l-4 border-blue-500 pl-4">
                            <p class="font-medium text-sm">{{ $activity->action }}</p>
                            <p class="text-sm text-gray-500">{{ $activity->description }}</p>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $activity->created_at->diffForHumans() }}
                            </p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No activity found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Sales Performance</h3>

            <div class="space-y-3">
                @forelse($salesPerformance as $item)
                    <div class="border rounded-lg p-4 flex justify-between items-center">
                        <div>
                            <p class="font-semibold">{{ $item->assignee->name ?? 'Unknown User' }}</p>
                            <p class="text-sm text-gray-500">Assigned Leads: {{ $item->total_leads }}</p>
                        </div>
                        <p class="font-bold text-green-600">₹{{ number_format($item->total_revenue ?? 0, 2) }}</p>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No data found.</p>
                @endforelse
            </div>
        </div>

    </main>
@endsection