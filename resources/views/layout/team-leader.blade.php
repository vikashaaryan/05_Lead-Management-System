<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Simple Team Leader Dashboard - Lead CRM</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .sidebar-link:hover {
            background-color: #eff6ff;
        }
        .status-badge {
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
    </style>
</head>
<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r hidden md:block">
            <div class="p-6 border-b">
                <h1 class="text-2xl font-bold text-blue-700">Lead CRM</h1>
                <p class="text-sm text-gray-500">Team Leader Panel</p>
            </div>

            <div class="p-4 border-b">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                        TL
                    </div>
                    <div>
                        <p class="font-semibold text-sm">Sarah Johnson</p>
                        <p class="text-xs text-gray-500">Team Alpha</p>
                    </div>
                </div>
            </div>

            <nav class="p-4 space-y-2">
                <a href="{{ route('teamleader.dashboard') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg bg-blue-100 text-blue-700 font-medium">
                    <i class="fas fa-table-columns"></i>
                    Dashboard
                </a>
                <a href="{{ route('teamleader.leads.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700">
                    <i class="fas fa-users"></i>
                    Team Leads
                </a>
                <a href="{{ route('teamleader.leads.create') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700">
                    <i class="fas fa-user-plus"></i>
                    Add Lead
                </a>
                <a href="" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700">
                    <i class="fas fa-user-tag"></i>
                    Assign Leads
                </a>
                <a href="#" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700">
                    <i class="fas fa-arrow-right-arrow-left"></i>
                    Reassign Leads
                </a>
                <a href="#" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700">
                    <i class="fas fa-clock-rotate-left"></i>
                    Timeline
                </a>
                <a href="#" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700">
                    <i class="fas fa-chart-line"></i>
                    Team Report
                </a>
                <a href="#" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-red-600">
                    <i class="fas fa-right-from-bracket"></i>
                    Logout
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">

            <!-- Header -->
            <header class="bg-white border-b px-6 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Team Leader Dashboard</h2>
                    <p class="text-sm text-gray-500">Manage your team leads and follow-ups</p>
                </div>

                <div class="flex items-center gap-4">
                    <div class="relative">
                        <input type="text" placeholder="Search team leads..." class="border rounded-lg pl-10 pr-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400 text-sm"></i>
                    </div>

                    <button class="relative text-gray-600">
                        <i class="fas fa-bell text-lg"></i>
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] rounded-full px-1.5 py-0.5">5</span>
                    </button>

                    <div class="text-sm text-gray-500 hidden sm:block">
                        March 3, 2026
                    </div>
                </div>
            </header>
            @section('content')
            
            @show
        </div>
    </div>

</body>
</html>