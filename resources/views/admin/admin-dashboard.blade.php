@extends('layout.admin-layout')

@section('content')
    <main class="p-6 space-y-6">

        <!-- Top Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl shadow-sm p-5 border">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Leads</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalLeads }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-5 border">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Today Leads</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $todayLeads }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-5 border">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Pending Follow-ups</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $pendingFollowups }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-5 border">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Closed Deals</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $closedDeals }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                        <i class="fas fa-circle-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Bar -->
        <div
            class="bg-white rounded-xl shadow-sm border p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.leads.create') }}"
                    class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                    <i class="fas fa-plus mr-2"></i>Add Lead
                </a>

                <button type="button" class="border px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>

                <button type="button" class="border px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-file-export mr-2"></i>Export
                </button>
            </div>

            <div class="text-sm text-gray-500">
                Last updated: {{ now()->format('d M, Y h:i A') }}
            </div>
        </div>

        <!-- Main Sections -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Recent Leads -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border overflow-hidden">
                <div class="px-6 py-4 border-b flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Leads</h3>
                    <a href="{{ route('admin.leads.index') }}" class="text-sm text-purple-600 font-medium">View All</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left">Lead ID</th>
                                <th class="px-4 py-3 text-left">Business</th>
                                <th class="px-4 py-3 text-left">Contact</th>
                                <th class="px-4 py-3 text-left">Assigned</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Follow-up</th>
                                <th class="px-4 py-3 text-left">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($recentLeads as $lead)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium">{{ $lead->lead_uid }}</td>
                                    <td class="px-4 py-3">{{ $lead->business_name }}</td>
                                    <td class="px-4 py-3">{{ $lead->contact_person }}</td>
                                    <td class="px-4 py-3">{{ $lead->assignee->name ?? 'Not Assigned' }}</td>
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
                                    <td class="px-4 py-3 flex gap-3 text-gray-600">
                                        <a href="{{ route('admin.leads.show', $lead->id) }}" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.leads.editStatus', $lead->id) }}" title="Edit Status">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                                        No recent leads found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Activity</h3>
                    <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Live</span>
                </div>

                <div class="space-y-5">
                    @forelse($recentActivities as $activity)
                        <div class="border-l-4 border-purple-500 pl-4">
                            <p class="font-medium text-sm text-gray-800">{{ $activity->action }}</p>
                            <p class="text-sm text-gray-500">{{ $activity->description }}</p>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $activity->created_at->diffForHumans() }}
                                by {{ $activity->user->name ?? 'Admin' }}
                            </p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No recent activity found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Follow-up Alert -->
        <div
            class="bg-orange-50 border border-orange-200 rounded-xl p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-start gap-3">
                <div class="text-orange-500 text-xl mt-1">
                    <i class="fas fa-bell"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Follow-up Reminder</h4>
                    <p class="text-sm text-gray-600">
                        You have {{ $overdueFollowups }} overdue follow-ups and {{ $pendingFollowups }} pending
                        follow-ups.
                    </p>
                </div>
            </div>
            <a href="{{ route('admin.followups') }}" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600">
                View Follow-ups
            </a>
        </div>

    </main>
@endsection