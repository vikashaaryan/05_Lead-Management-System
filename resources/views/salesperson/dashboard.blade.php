@extends('layout.sales-person-layouts')

@section('content')
      <!-- Page Content -->
            <main class="p-6 space-y-6">

                <!-- Stats -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-xl shadow-sm p-5 border">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">My Leads</p>
                                <h3 class="text-3xl font-bold text-gray-800 mt-2">15</h3>
                            </div>
                            <div class="w-12 h-12 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-5 border">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Closed Deals</p>
                                <h3 class="text-3xl font-bold text-gray-800 mt-2">12</h3>
                            </div>
                            <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                <i class="fas fa-circle-check"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-5 border">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Commission</p>
                                <h3 class="text-3xl font-bold text-gray-800 mt-2">$8,450</h3>
                            </div>
                            <div class="w-12 h-12 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-5 border">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Today Follow-ups</p>
                                <h3 class="text-3xl font-bold text-gray-800 mt-2">5</h3>
                            </div>
                            <div class="w-12 h-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Bar -->
                <div class="bg-white rounded-xl shadow-sm border p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex flex-wrap gap-3">
                        <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                            <i class="fas fa-plus mr-2"></i>Add Lead
                        </button>
                        <button class="border px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-note-sticky mr-2"></i>Add Note
                        </button>
                        <button class="border px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-filter mr-2"></i>Filter
                        </button>
                    </div>

                    <div>
                        <select class="border rounded-lg px-3 py-2 text-sm text-gray-700">
                            <option>All Status</option>
                            <option>New</option>
                            <option>Contacted</option>
                            <option>Follow-up</option>
                            <option>Interested</option>
                            <option>Proposal Sent</option>
                            <option>Negotiation</option>
                            <option>Closed Won</option>
                        </select>
                    </div>
                </div>

                <!-- Priority Followups -->
                <div class="bg-orange-50 border border-orange-200 rounded-xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Today's Priority Follow-ups</h3>
                        <span class="text-xs bg-orange-500 text-white px-2 py-1 rounded-full">3 Pending</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-white border rounded-lg p-4">
                            <p class="font-semibold text-gray-800">TechCorp Solutions</p>
                            <p class="text-sm text-gray-500">John Davis</p>
                            <p class="text-xs text-orange-600 mt-2">Today 3:00 PM</p>
                            <button class="mt-3 w-full bg-green-600 text-white py-2 rounded-lg text-sm hover:bg-green-700">
                                Call Now
                            </button>
                        </div>

                        <div class="bg-white border rounded-lg p-4">
                            <p class="font-semibold text-gray-800">Global Retail</p>
                            <p class="text-sm text-gray-500">Mike Peters</p>
                            <p class="text-xs text-orange-600 mt-2">Today 5:30 PM</p>
                            <button class="mt-3 w-full border border-green-600 text-green-600 py-2 rounded-lg text-sm hover:bg-green-50">
                                Send Email
                            </button>
                        </div>

                        <div class="bg-white border rounded-lg p-4">
                            <p class="font-semibold text-gray-800">StartUp Hub</p>
                            <p class="text-sm text-gray-500">Lisa Ray</p>
                            <p class="text-xs text-orange-600 mt-2">Today 6:00 PM</p>
                            <button class="mt-3 w-full bg-green-600 text-white py-2 rounded-lg text-sm hover:bg-green-700">
                                Call Now
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Main Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- My Leads Table -->
                    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border overflow-hidden">
                        <div class="px-6 py-4 border-b flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-800">My Leads</h3>
                            <a href="#" class="text-sm text-green-600 font-medium">View All</a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 text-gray-600">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Lead ID</th>
                                        <th class="px-4 py-3 text-left">Business</th>
                                        <th class="px-4 py-3 text-left">Status</th>
                                        <th class="px-4 py-3 text-left">Follow-up</th>
                                        <th class="px-4 py-3 text-left">Value</th>
                                        <th class="px-4 py-3 text-left">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 font-medium">LD-2401</td>
                                        <td class="px-4 py-3">
                                            <div>TechCorp Solutions</div>
                                            <div class="text-xs text-gray-500">John Davis</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="status-badge bg-yellow-100 text-yellow-700">Follow-up</span>
                                        </td>
                                        <td class="px-4 py-3">Today 3:00 PM</td>
                                        <td class="px-4 py-3">$45,000</td>
                                        <td class="px-4 py-3 flex gap-3 text-gray-600">
                                            <button><i class="fas fa-phone"></i></button>
                                            <button><i class="fas fa-pen"></i></button>
                                            <button><i class="fas fa-eye"></i></button>
                                        </td>
                                    </tr>

                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 font-medium">LD-2402</td>
                                        <td class="px-4 py-3">
                                            <div>Global Retail Inc</div>
                                            <div class="text-xs text-gray-500">Mike Peters</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="status-badge bg-green-100 text-green-700">Interested</span>
                                        </td>
                                        <td class="px-4 py-3">Tomorrow 11:00 AM</td>
                                        <td class="px-4 py-3">$78,000</td>
                                        <td class="px-4 py-3 flex gap-3 text-gray-600">
                                            <button><i class="fas fa-phone"></i></button>
                                            <button><i class="fas fa-pen"></i></button>
                                            <button><i class="fas fa-eye"></i></button>
                                        </td>
                                    </tr>

                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 font-medium">LD-2403</td>
                                        <td class="px-4 py-3">
                                            <div>StartUp Hub</div>
                                            <div class="text-xs text-gray-500">Lisa Ray</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="status-badge bg-purple-100 text-purple-700">Proposal Sent</span>
                                        </td>
                                        <td class="px-4 py-3">Mar 5, 2026</td>
                                        <td class="px-4 py-3">$32,000</td>
                                        <td class="px-4 py-3 flex gap-3 text-gray-600">
                                            <button><i class="fas fa-phone"></i></button>
                                            <button><i class="fas fa-pen"></i></button>
                                            <button><i class="fas fa-eye"></i></button>
                                        </td>
                                    </tr>

                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 font-medium">LD-2405</td>
                                        <td class="px-4 py-3">
                                            <div>EduTech Solutions</div>
                                            <div class="text-xs text-gray-500">Prof. James Wilson</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="status-badge bg-red-100 text-red-700">Negotiation</span>
                                        </td>
                                        <td class="px-4 py-3">Today 5:00 PM</td>
                                        <td class="px-4 py-3">$120,000</td>
                                        <td class="px-4 py-3 flex gap-3 text-gray-600">
                                            <button><i class="fas fa-phone"></i></button>
                                            <button><i class="fas fa-pen"></i></button>
                                            <button><i class="fas fa-eye"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Notes / Timeline -->
                    <div class="bg-white rounded-xl shadow-sm border p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-5">Recent Notes</h3>

                        <div class="space-y-4">
                            <div class="border rounded-lg p-4">
                                <p class="font-medium text-sm text-gray-800">TechCorp Solutions</p>
                                <p class="text-sm text-gray-500 mt-1">Client asked for enterprise pricing details.</p>
                                <p class="text-xs text-gray-400 mt-2">2 hours ago</p>
                            </div>

                            <div class="border rounded-lg p-4">
                                <p class="font-medium text-sm text-gray-800">Global Retail</p>
                                <p class="text-sm text-gray-500 mt-1">Demo completed. Waiting for integration questions.</p>
                                <p class="text-xs text-gray-400 mt-2">Yesterday</p>
                            </div>

                            <div class="border rounded-lg p-4">
                                <p class="font-medium text-sm text-gray-800">EduTech Solutions</p>
                                <p class="text-sm text-gray-500 mt-1">Negotiation ongoing for long-term contract discount.</p>
                                <p class="text-xs text-gray-400 mt-2">2 days ago</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <!-- Activity Timeline -->
                    <div class="bg-white rounded-xl shadow-sm border p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-5">My Activity Timeline</h3>

                        <div class="space-y-4">
                            <div class="border-l-4 border-green-500 pl-4">
                                <p class="font-medium text-sm text-gray-800">Lead created</p>
                                <p class="text-sm text-gray-500">TechStart Inc added</p>
                                <p class="text-xs text-gray-400 mt-1">Today, 10:30 AM</p>
                            </div>

                            <div class="border-l-4 border-blue-500 pl-4">
                                <p class="font-medium text-sm text-gray-800">Status updated</p>
                                <p class="text-sm text-gray-500">HealthPlus moved to Contacted</p>
                                <p class="text-xs text-gray-400 mt-1">Yesterday, 2:15 PM</p>
                            </div>

                            <div class="border-l-4 border-yellow-500 pl-4">
                                <p class="font-medium text-sm text-gray-800">Follow-up note added</p>
                                <p class="text-sm text-gray-500">TechCorp note saved</p>
                                <p class="text-xs text-gray-400 mt-1">Yesterday, 11:30 AM</p>
                            </div>

                            <div class="border-l-4 border-purple-500 pl-4">
                                <p class="font-medium text-sm text-gray-800">Proposal sent</p>
                                <p class="text-sm text-gray-500">StartUp Hub proposal shared</p>
                                <p class="text-xs text-gray-400 mt-1">Mar 1, 2026</p>
                            </div>
                        </div>
                    </div>

                    <!-- Commission Summary -->
                    <div class="bg-white rounded-xl shadow-sm border p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-5">Commission Summary</h3>

                        <div class="space-y-4">
                            <div class="flex justify-between items-center border rounded-lg p-4">
                                <span class="text-sm text-gray-600">This Month</span>
                                <span class="font-bold text-green-600">$8,450</span>
                            </div>

                            <div class="flex justify-between items-center border rounded-lg p-4">
                                <span class="text-sm text-gray-600">Pending</span>
                                <span class="font-bold text-orange-600">$3,250</span>
                            </div>

                            <div class="flex justify-between items-center border rounded-lg p-4">
                                <span class="text-sm text-gray-600">Paid</span>
                                <span class="font-bold text-blue-600">$5,200</span>
                            </div>

                            <button class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700">
                                View Details
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Security Notice -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <div class="text-gray-500 text-xl mt-1">
                            <i class="fas fa-shield-halved"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">Security Notice</h4>
                            <p class="text-sm text-gray-600">You can only view and manage leads assigned to you. All actions are recorded in timeline history.</p>
                        </div>
                    </div>
                    <button class="border px-4 py-2 rounded-lg text-gray-700 hover:bg-white">
                        View Timeline
                    </button>
                </div>

            </main>
@endsection