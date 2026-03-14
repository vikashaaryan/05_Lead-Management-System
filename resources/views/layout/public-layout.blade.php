<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LeadMaster Pro - Lead Management System</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom styles for additional Tailwind classes -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .hover-scale {
            transition: transform 0.3s ease;
        }
        
        .hover-scale:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Navigation Bar -->
    <nav class="gradient-bg text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <i class="fas fa-chart-line text-3xl"></i>
                    <div>
                        <h1 class="text-2xl font-bold">LeadMaster Pro</h1>
                        <p class="text-xs text-gray-200">Enterprise Lead Management</p>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#" class="hover:text-gray-200 transition">Dashboard</a>
                    <a href="#" class="hover:text-gray-200 transition">Features</a>
                    <a href="#" class="hover:text-gray-200 transition">Pricing</a>
                    <a href="#" class="hover:text-gray-200 transition">About</a>
                    <a href="#" class="bg-white text-purple-600 px-6 py-2 rounded-full font-semibold hover:shadow-lg transition transform hover:-translate-y-1">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-2xl">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="gradient-bg text-white py-20">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-5xl font-bold mb-6">Smart Lead Management for<br>Modern Businesses</h2>
            <p class="text-xl mb-10 max-w-3xl mx-auto opacity-90">Track, manage, and convert leads with complete transparency. Role-based access, real-time timeline tracking, and powerful analytics.</p>
            
            <!-- Stats Bar -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 max-w-4xl mx-auto mt-16">
                <div class="text-center">
                    <div class="text-4xl font-bold">10K+</div>
                    <div class="text-sm opacity-80">Active Leads</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold">500+</div>
                    <div class="text-sm opacity-80">Sales Teams</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold">95%</div>
                    <div class="text-sm opacity-80">Closure Rate</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold">24/7</div>
                    <div class="text-sm opacity-80">Support</div>
                </div>
            </div>

            <div class="mt-12 flex justify-center space-x-4">
                <a href="#" class="bg-white text-purple-600 px-8 py-4 rounded-full font-semibold hover:shadow-xl transition transform hover:-translate-y-1">
                    <i class="fas fa-play-circle mr-2"></i>Live Demo
                </a>
                <a href="#" class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold hover:bg-white hover:text-purple-600 transition transform hover:-translate-y-1">
                    <i class="fas fa-calendar-alt mr-2"></i>Schedule Demo
                </a>
            </div>
        </div>
    </section>

    <!-- Key Features Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <h3 class="text-3xl font-bold text-center mb-4">Complete Lead Management Solution</h3>
            <p class="text-gray-600 text-center mb-16 max-w-2xl mx-auto">Everything you need to manage your sales pipeline with complete transparency and control</p>

            <!-- Role Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20">
                <!-- Admin Card -->
                <div class="bg-purple-50 rounded-2xl p-8 hover-scale cursor-pointer border-2 border-purple-100 hover:border-purple-400">
                    <div class="bg-purple-600 w-16 h-16 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-crown text-white text-3xl"></i>
                    </div>
                    <h4 class="text-2xl font-bold mb-4">Admin Dashboard</h4>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>View all leads system-wide</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>Assign to Team Leaders/Sales</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>Full timeline history access</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>Franchise & sales reports</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>User management</li>
                    </ul>
                </div>

                <!-- Team Leader Card -->
                <div class="bg-blue-50 rounded-2xl p-8 hover-scale cursor-pointer border-2 border-blue-100 hover:border-blue-400">
                    <div class="bg-blue-600 w-16 h-16 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-users text-white text-3xl"></i>
                    </div>
                    <h4 class="text-2xl font-bold mb-4">Team Leader</h4>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>View team leads</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>Assign to sales persons</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>Monitor team performance</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>Full timeline access</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>Add new leads</li>
                    </ul>
                </div>

                <!-- Sales Person Card -->
                <div class="bg-green-50 rounded-2xl p-8 hover-scale cursor-pointer border-2 border-green-100 hover:border-green-400">
                    <div class="bg-green-600 w-16 h-16 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-user-tie text-white text-3xl"></i>
                    </div>
                    <h4 class="text-2xl font-bold mb-4">Sales Person</h4>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>View assigned leads only</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>Add new leads</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>Update status & follow-ups</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>Add follow-up notes</li>
                        <li class="flex items-center"><i class="fas fa-times-circle text-red-500 mr-3"></i>Cannot delete leads</li>
                    </ul>
                </div>
            </div>

            <!-- Timeline Feature Highlight -->
            <div class="bg-gray-50 rounded-3xl p-10 mb-20">
                <div class="flex flex-col md:flex-row items-center gap-10">
                    <div class="flex-1">
                        <h4 class="text-3xl font-bold mb-4">📊 Immutable Timeline History</h4>
                        <p class="text-gray-600 mb-6">Every action is automatically logged with timestamp and user details. Complete transparency with zero data manipulation.</p>
                        
                        <!-- Timeline Example -->
                        <div class="space-y-4">
                            <div class="flex items-start space-x-4">
                                <div class="bg-purple-600 text-white px-3 py-1 rounded-lg text-sm">12 Feb</div>
                                <div class="flex-1 bg-white p-3 rounded-lg shadow-sm">Lead Created by Sales Person A</div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="bg-purple-600 text-white px-3 py-1 rounded-lg text-sm">12 Feb</div>
                                <div class="flex-1 bg-white p-3 rounded-lg shadow-sm">Status changed to Contacted</div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="bg-purple-600 text-white px-3 py-1 rounded-lg text-sm">13 Feb</div>
                                <div class="flex-1 bg-white p-3 rounded-lg shadow-sm">Follow-up note added</div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="bg-purple-600 text-white px-3 py-1 rounded-lg text-sm">15 Feb</div>
                                <div class="flex-1 bg-white p-3 rounded-lg shadow-sm">Proposal Sent</div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="bg-purple-600 text-white px-3 py-1 rounded-lg text-sm">18 Feb</div>
                                <div class="flex-1 bg-white p-3 rounded-lg shadow-sm font-semibold text-green-600">Status changed to Closed Won</div>
                            </div>
                        </div>
                        <p class="text-sm text-gray-500 mt-4"><i class="fas fa-lock mr-2"></i>Cannot be edited or deleted - Full log integrity maintained</p>
                    </div>
                    <div class="flex-1">
                        <img src="https://placehold.co/600x400/667eea/white?text=Timeline+Analytics" alt="Timeline Analytics" class="rounded-2xl shadow-2xl">
                    </div>
                </div>
            </div>

            <!-- Dashboard Previews -->
            <h4 class="text-3xl font-bold text-center mb-12">Role-Based Dashboards</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20">
                <div class="bg-white rounded-2xl shadow-xl p-6 border">
                    <div class="flex items-center justify-between mb-4">
                        <h5 class="font-bold text-lg">Admin Dashboard</h5>
                        <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-sm">Full Access</span>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span>Total Leads</span>
                            <span class="font-bold">2,847</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Today's Leads</span>
                            <span class="font-bold">48</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Revenue</span>
                            <span class="font-bold text-green-600">$1.2M</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Pending Follow-ups</span>
                            <span class="font-bold text-orange-600">156</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-6 border">
                    <div class="flex items-center justify-between mb-4">
                        <h5 class="font-bold text-lg">Team Leader View</h5>
                        <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm">Team Access</span>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span>Team Leads</span>
                            <span class="font-bold">156</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Team Revenue</span>
                            <span class="font-bold">$425K</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Team Performance</span>
                            <span class="font-bold text-green-600">+23%</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Pending Tasks</span>
                            <span class="font-bold text-orange-600">34</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-6 border">
                    <div class="flex items-center justify-between mb-4">
                        <h5 class="font-bold text-lg">Sales Person View</h5>
                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">Personal</span>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span>My Leads</span>
                            <span class="font-bold">24</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Closed Deals</span>
                            <span class="font-bold">12</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>My Commission</span>
                            <span class="font-bold text-green-600">$8,450</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Today's Follow-ups</span>
                            <span class="font-bold text-orange-600">5</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lead Fields Section -->
            <div class="bg-gray-50 rounded-3xl p-10">
                <h4 class="text-2xl font-bold mb-6">Complete Lead Data Fields</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Lead ID</span> (Auto)</div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Date/Time</span> (Auto)</div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Created By</span></div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Assigned To</span></div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Business Name</span></div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Contact Person</span></div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Mobile/WhatsApp</span></div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Email</span></div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">City</span></div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Service Required</span></div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Lead Source</span></div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Budget</span></div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Current Status</span></div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Next Follow-up</span></div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Deal Value</span></div>
                    <div class="bg-white p-3 rounded-lg shadow-sm"><span class="font-semibold">Commission</span></div>
                </div>
            </div>

            <!-- Status Options -->
            <div class="mt-10 flex flex-wrap gap-3 justify-center">
                <span class="bg-gray-200 text-gray-700 px-4 py-2 rounded-full">New</span>
                <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full">Contacted</span>
                <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full">Follow-up</span>
                <span class="bg-purple-100 text-purple-700 px-4 py-2 rounded-full">Interested</span>
                <span class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full">Proposal Sent</span>
                <span class="bg-orange-100 text-orange-700 px-4 py-2 rounded-full">Negotiation</span>
                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full">Closed Won</span>
                <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full">Closed Lost</span>
            </div>
        </div>
    </section>

    <!-- Core Features Grid -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <h3 class="text-3xl font-bold text-center mb-4">Powerful Features for Sales Teams</h3>
            <p class="text-gray-600 text-center mb-16">Everything you need to streamline your sales process</p>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl text-center shadow-md hover:shadow-xl transition">
                    <i class="fas fa-sign-in-alt text-3xl text-purple-600 mb-3"></i>
                    <h5 class="font-semibold">Role-based Login</h5>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-md hover:shadow-xl transition">
                    <i class="fas fa-user-plus text-3xl text-purple-600 mb-3"></i>
                    <h5 class="font-semibold">Add Lead</h5>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-md hover:shadow-xl transition">
                    <i class="fas fa-user-tag text-3xl text-purple-600 mb-3"></i>
                    <h5 class="font-semibold">Assign Lead</h5>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-md hover:shadow-xl transition">
                    <i class="fas fa-sync-alt text-3xl text-purple-600 mb-3"></i>
                    <h5 class="font-semibold">Update Status</h5>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-md hover:shadow-xl transition">
                    <i class="fas fa-sticky-note text-3xl text-purple-600 mb-3"></i>
                    <h5 class="font-semibold">Add Notes</h5>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-md hover:shadow-xl transition">
                    <i class="fas fa-history text-3xl text-purple-600 mb-3"></i>
                    <h5 class="font-semibold">Timeline Tracking</h5>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-md hover:shadow-xl transition">
                    <i class="fas fa-search text-3xl text-purple-600 mb-3"></i>
                    <h5 class="font-semibold">Search & Filter</h5>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-md hover:shadow-xl transition">
                    <i class="fas fa-file-excel text-3xl text-purple-600 mb-3"></i>
                    <h5 class="font-semibold">Export to Excel</h5>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-md hover:shadow-xl transition">
                    <i class="fas fa-calculator text-3xl text-purple-600 mb-3"></i>
                    <h5 class="font-semibold">Commission Calculation</h5>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-md hover:shadow-xl transition">
                    <i class="fas fa-bell text-3xl text-purple-600 mb-3"></i>
                    <h5 class="font-semibold">Follow-up Reminders</h5>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-md hover:shadow-xl transition">
                    <i class="fas fa-shield-alt text-3xl text-purple-600 mb-3"></i>
                    <h5 class="font-semibold">Security Rules</h5>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-md hover:shadow-xl transition">
                    <i class="fas fa-chart-bar text-3xl text-purple-600 mb-3"></i>
                    <h5 class="font-semibold">Performance Tracking</h5>
                </div>
            </div>
        </div>
    </section>

    <!-- Security Rules Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="bg-red-50 border-l-8 border-red-500 rounded-2xl p-8">
                <h4 class="text-2xl font-bold mb-4 flex items-center">
                    <i class="fas fa-shield-alt text-red-500 mr-3"></i>
                    Security & Access Rules
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center text-red-700">
                        <i class="fas fa-times-circle mr-3 text-red-500"></i>
                        Sales cannot see other sales leads
                    </div>
                    <div class="flex items-center text-red-700">
                        <i class="fas fa-times-circle mr-3 text-red-500"></i>
                        Team Leaders cannot see other teams
                    </div>
                    <div class="flex items-center text-red-700">
                        <i class="fas fa-check-circle mr-3 text-green-500"></i>
                        Only Admin can delete users
                    </div>
                    <div class="flex items-center text-red-700">
                        <i class="fas fa-history mr-3 text-blue-500"></i>
                        All actions logged permanently
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="gradient-bg text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h5 class="font-bold text-lg mb-4">LeadMaster Pro</h5>
                    <p class="text-sm opacity-80">Complete transparency, performance tracking, and lead management solution for modern businesses.</p>
                </div>
                <div>
                    <h5 class="font-bold text-lg mb-4">Quick Links</h5>
                    <ul class="space-y-2 text-sm opacity-80">
                        <li><a href="#" class="hover:opacity-100">About Us</a></li>
                        <li><a href="#" class="hover:opacity-100">Features</a></li>
                        <li><a href="#" class="hover:opacity-100">Pricing</a></li>
                        <li><a href="#" class="hover:opacity-100">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold text-lg mb-4">Support</h5>
                    <ul class="space-y-2 text-sm opacity-80">
                        <li><a href="#" class="hover:opacity-100">Help Center</a></li>
                        <li><a href="#" class="hover:opacity-100">Documentation</a></li>
                        <li><a href="#" class="hover:opacity-100">API Status</a></li>
                        <li><a href="#" class="hover:opacity-100">Security</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold text-lg mb-4">Contact</h5>
                    <ul class="space-y-2 text-sm opacity-80">
                        <li><i class="fas fa-phone mr-2"></i>+1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope mr-2"></i>info@leadmasterpro.com</li>
                        <li><i class="fas fa-map-marker mr-2"></i>San Francisco, CA</li>
                    </ul>
                </div>
            </div>
            <hr class="border-white border-opacity-20 my-8">
            <div class="text-center text-sm opacity-80">
                <p>&copy; 2026 LeadMaster Pro. All rights reserved. Full transparency & performance tracking guaranteed.</p>
            </div>
        </div>
    </footer>

    <!-- Floating Action Button (Demo) -->
    <div class="fixed bottom-8 right-8">
        <button class="bg-purple-600 text-white w-16 h-16 rounded-full shadow-2xl hover:bg-purple-700 transition transform hover:scale-110">
            <i class="fas fa-headset text-2xl"></i>
        </button>
    </div>
</body>
</html>