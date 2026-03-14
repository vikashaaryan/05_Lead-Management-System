@extends('layout.admin-layout')

@section('content')
    <main class="p-6 space-y-6">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Reports</h2>
                <p class="text-sm text-gray-500">Sales-wise, status-wise and revenue summary</p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="border px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                Back to Dashboard
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm border p-4">
            <form method="GET" action="{{ route('admin.reports.index') }}"
                  class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
                        Apply
                    </button>

                    <a href="{{ route('admin.reports.index') }}"
                       class="border px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white rounded-xl shadow-sm border p-5">
                <p class="text-sm text-gray-500">Total Leads</p>
                <h3 class="text-3xl font-bold mt-2">{{ $totalLeads }}</h3>
            </div>

            <div class="bg-white rounded-xl shadow-sm border p-5">
                <p class="text-sm text-gray-500">Closed Won</p>
                <h3 class="text-3xl font-bold mt-2 text-green-600">{{ $closedWon }}</h3>
            </div>

            <div class="bg-white rounded-xl shadow-sm border p-5">
                <p class="text-sm text-gray-500">Closed Lost</p>
                <h3 class="text-3xl font-bold mt-2 text-red-600">{{ $closedLost }}</h3>
            </div>

            <div class="bg-white rounded-xl shadow-sm border p-5">
                <p class="text-sm text-gray-500">Total Revenue</p>
                <h3 class="text-3xl font-bold mt-2 text-blue-600">₹{{ number_format($totalRevenue, 2) }}</h3>
            </div>

            <div class="bg-white rounded-xl shadow-sm border p-5">
                <p class="text-sm text-gray-500">Total Commission</p>
                <h3 class="text-3xl font-bold mt-2 text-purple-600">₹{{ number_format($totalCommission, 2) }}</h3>
            </div>
        </div>

        <!-- Status Summary -->
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Status Summary</h3>
            </div>

            <div class="p-6 grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @forelse($statusSummary as $status)
                    <div class="border rounded-lg p-4 text-center">
                        <p class="text-sm text-gray-500">{{ $status->current_status }}</p>
                        <h4 class="text-2xl font-bold mt-2">{{ $status->total }}</h4>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No status data found.</p>
                @endforelse
            </div>
        </div>

        <!-- Sales Person Performance -->
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Sales Person Performance</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-left">Sales Person</th>
                            <th class="px-4 py-3 text-left">Total Leads</th>
                            <th class="px-4 py-3 text-left">Won Leads</th>
                            <th class="px-4 py-3 text-left">Revenue</th>
                            <th class="px-4 py-3 text-left">Commission</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($salesSummary as $row)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">{{ $row->assignee->name ?? 'Unknown User' }}</td>
                                <td class="px-4 py-3">{{ $row->total_leads }}</td>
                                <td class="px-4 py-3">{{ $row->won_leads }}</td>
                                <td class="px-4 py-3 text-green-600 font-medium">₹{{ number_format($row->revenue, 2) }}</td>
                                <td class="px-4 py-3 text-purple-600 font-medium">₹{{ number_format($row->commission, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                                    No sales summary found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- City Summary -->
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-800">City-wise Summary</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-left">City</th>
                            <th class="px-4 py-3 text-left">Total Leads</th>
                            <th class="px-4 py-3 text-left">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($citySummary as $row)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">{{ $row->city }}</td>
                                <td class="px-4 py-3">{{ $row->total_leads }}</td>
                                <td class="px-4 py-3 text-green-600 font-medium">₹{{ number_format($row->revenue, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                                    No city summary found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
@endsection