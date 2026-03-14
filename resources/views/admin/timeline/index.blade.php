@extends('layout.admin-layout')

@section('content')
    <main class="p-6 space-y-6">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Full Timeline Log</h2>
                <p class="text-sm text-gray-500">View all lead activities across the system</p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="border px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                Back to Dashboard
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm border p-4">
            <form method="GET" action="{{ route('admin.timeline.index') }}"
                  class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">

                <div>
                    <label class="block text-sm font-medium mb-1">Action</label>
                    <select name="action" class="w-full border rounded-lg px-3 py-2">
                        <option value="">All Actions</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                {{ $action }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">User</label>
                    <select name="user_id" class="w-full border rounded-lg px-3 py-2">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Lead ID</label>
                    <input type="text" name="lead_id" value="{{ request('lead_id') }}"
                           placeholder="LD-0001"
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

                <div class="lg:col-span-5 flex gap-2">
                    <button type="submit"
                            class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                        Filter
                    </button>

                    <a href="{{ route('admin.timeline.index') }}"
                       class="border px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Timeline Table -->
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Timeline Activities</h3>
                <span class="text-sm text-gray-500">Total: {{ $timelines->total() }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-left">Date & Time</th>
                            <th class="px-4 py-3 text-left">Lead ID</th>
                            <th class="px-4 py-3 text-left">Business</th>
                            <th class="px-4 py-3 text-left">User</th>
                            <th class="px-4 py-3 text-left">Action</th>
                            <th class="px-4 py-3 text-left">Description</th>
                            <th class="px-4 py-3 text-left">View</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($timelines as $timeline)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    {{ $timeline->created_at->format('d M Y, h:i A') }}
                                </td>

                                <td class="px-4 py-3 font-medium">
                                    {{ $timeline->lead->lead_uid ?? '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $timeline->lead->business_name ?? '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $timeline->user->name ?? 'System/Admin' }}
                                </td>

                                <td class="px-4 py-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                                        {{ $timeline->action }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-gray-600">
                                    {{ $timeline->description }}
                                </td>

                                <td class="px-4 py-3">
                                    @if($timeline->lead)
                                        <a href="{{ route('admin.leads.show', $timeline->lead->id) }}"
                                           class="text-purple-600 hover:underline">
                                            View Lead
                                        </a>
                                    @else
                                        <span class="text-gray-400">N/A</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                                    No timeline records found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $timelines->links() }}
            </div>
        </div>

    </main>
@endsection