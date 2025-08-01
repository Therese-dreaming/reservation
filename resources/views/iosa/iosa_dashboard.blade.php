<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>IOSA Dashboard - PCC</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Add Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Add ApexCharts for more advanced charts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Sidebar -->
    <div class="flex">
        <!-- Sidebar navigation -->
        <div class="w-64 bg-white shadow-lg h-screen fixed left-0 top-0 overflow-y-auto">
            <div class="p-4 border-b border-gray-200">
                <div class="flex items-center gap-x-3">
                     <img class="h-30 w-30" src="{{ asset('pcclogo.png') }}" alt="PCC Logo" />
                    <div>
                    </div>
                </div>
            </div>
            
            <!-- Navigation Links -->
            <nav class="mt-4">
                <ul>
                    <li class="px-4 py-2 bg-blue-100 hover:bg-blue-200 transition-colors rounded-md mx-2">
                            <a href="{{ route('iosa.dashboard') }}" class="flex items-center gap-x-3 text-gray-700">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="px-4 py-2 hover:bg-gray-100 transition-colors">
                        <a href="{{ route('iosa.calendar') }}" class="flex items-center gap-x-3 text-gray-700">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span>Calendar</span>
                        </a>
                    </li>
                </ul>
            </nav>
             
            <!-- Admin Section at bottom of sidebar -->
            <div class="absolute bottom-0 left-0 w-full border-t border-gray-200">
                <!-- Admin Profile -->
                <div class="px-4 py-3 bg-gray-50 flex items-center">
                    <div>
                        <div class="flex items-center">
                            <img class="h-10 w-10 rounded-full border-2 border-gray-300" src="https://ui-avatars.com/api/?name=Admin+User&background=random" alt="Admin">
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-700">IOSA College</p>
                                <p class="text-xs text-gray-500">System Administrator</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="px-2 py-0.5 text-xs text-red-600 hover:text-red-800 hover:bg-red-100 rounded-md transition-colors inline-flex items-center">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    <span class="ml-1">Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main content -->
        <div class="ml-64 p-8 w-full">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">IOSA Dashboard</h1>
                    <div class="flex items-center space-x-4">
                        <div class="text-sm text-gray-500">
                            <span id="currentDate"></span>
                        </div>
                    </div>
                </div>
                
                <!-- Dashboard Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-6">
                    <!--Pending Activities Card -->
                    <div class="bg-yellow-50 p-6 rounded-lg shadow hover:shadow-md transition-shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-500 bg-opacity-10">
                                <svg class="h-8 w-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h2 class="font-semibold text-gray-600">Pending Activities</h2>
                                <p class="text-2xl font-bold text-gray-800">{{ $pendingCount }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Today's Events Card -->
                    <div class="bg-purple-50 p-6 rounded-lg shadow hover:shadow-md transition-shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-500 bg-opacity-10">
                                <svg class="h-8 w-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h2 class="font-semibold text-gray-600">Today's Events</h2>
                                <p class="text-2xl font-bold text-gray-800">{{ $todayCount }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Approved Reservations Card -->
                    <div class="bg-green-50 p-6 rounded-lg shadow hover:shadow-md transition-shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-500 bg-opacity-10">
                                <svg class="h-8 w-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h2 class="font-semibold text-gray-600">Approved</h2>
                                <p class="text-2xl font-bold text-gray-800">{{ $approvedCount ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Rejected Reservations Card -->
                    <div class="bg-red-50 p-6 rounded-lg shadow hover:shadow-md transition-shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-red-500 bg-opacity-10">
                                <svg class="h-8 w-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h2 class="font-semibold text-gray-600">Rejected</h2>
                                <p class="text-2xl font-bold text-gray-800">{{ $rejectedCount ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Total Reservations Card -->
                    <div class="bg-blue-50 p-6 rounded-lg shadow hover:shadow-md transition-shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-500 bg-opacity-10">
                                <svg class="h-8 w-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h2 class="font-semibold text-gray-600">Total Reservations</h2>
                                <p class="text-2xl font-bold text-gray-800">{{ $totalCount ?? count($recentReservations) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Charts Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Reservation Status Chart -->
                    <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Reservation Status</h2>
                        <div class="h-72">
                            <canvas id="reservationStatusChart" 
                                data-pending="{{ $pendingCount }}" 
                                data-approved="{{ $approvedCount }}" 
                                data-rejected="{{ $rejectedCount }}">
                            </canvas>
                        </div>
                    </div>
                    
                    <!-- Reservations by Venue Chart -->
                    <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Reservations by Venue</h2>
                        <div class="h-72">
                            <canvas id="reservationsByVenueChart" 
                                data-venues="{{ json_encode($venueStats) }}">
                            </canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Additional Charts Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Monthly Trends Chart -->
                    <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Monthly Reservation Trends</h2>
                        <div class="h-72">
                            <canvas id="monthlyTrendsChart" 
                                data-monthly="{{ json_encode($monthlyStats) }}">
                            </canvas>
                        </div>
                    </div>
                    
                    <!-- Time Distribution Chart -->
                    <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Time Distribution</h2>
                        <div class="h-72">
                            <canvas id="timeDistributionChart" 
                                data-times="{{ json_encode($timeStats) }}">
                            </canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Reservations Section -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Recent Reservations</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Activity</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Venue</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Requester</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($recentReservations as $reservation)
                                <tr data-id="{{ $reservation->id }}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $reservation->title }}</div>
                                        <div class="text-sm text-gray-500">{{ $reservation->purpose ?? 'Event' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $reservation->venue->name ?? 'Unknown Venue' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $reservation->start_time ? date('F j, Y', strtotime($reservation->start_time)) : 'TBD' }}</div>
                                        <div class="text-sm text-gray-500">
                                            {{ $reservation->start_time ? date('g:i A', strtotime($reservation->start_time)) : '' }} - 
                                            {{ $reservation->end_time ? date('g:i A', strtotime($reservation->end_time)) : '' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                         <p class="text-sm font-medium text-gray-700">{{ session('user_name') ?? 'Name of the User' }}</p>
                                         <p class="text-xs text-gray-500">{{ session('user_role') ?? 'Requester' }}</p>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $reservation->user->email ?? '' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusClass = 'bg-yellow-100 text-yellow-800';
                                            if($reservation->status == 'approved') {
                                                $statusClass = 'bg-green-100 text-green-800';
                                            } elseif($reservation->status == 'rejected') {
                                                $statusClass = 'bg-red-100 text-red-800';
                                            }
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                            {{ ucfirst($reservation->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="viewRequesterDetails({{ $reservation->id }})" class="text-blue-600 hover:text-blue-900 mr-3" title="View Details">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </button>
                                        @if($reservation->status == 'rejected' || $reservation->status == 'approved')
                                        <button onclick="confirmDelete({{ $reservation->id }})" class="text-red-600 hover:text-red-900" title="Delete">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        No reservations found
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md mx-auto my-8">
            <div class="flex justify-between items-center p-4 bg-red-50 rounded-t-lg border-b border-red-100">
                <h2 class="text-lg font-bold text-red-800">Confirm Deletion</h2>
                <button onclick="closeDeleteModal()" class="text-gray-500 hover:text-gray-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="p-6">
                <p class="text-gray-700 mb-4">Are you sure you want to delete this reservation? This action cannot be undone.</p>
                
                <div class="flex justify-end space-x-3">
                    <button onclick="closeDeleteModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50 transition-colors">
                        Cancel
                    </button>
                    <button id="confirmDeleteBtn" class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50 transition-colors">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Requester Details Modal -->
    <div id="requesterModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-2">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl mx-auto my-8 transform transition-all border-2 border-blue-600 overflow-hidden">
            <div class="flex flex-col md:flex-row h-[80vh]">
                <!-- Left Section -->
                <div class="w-full md:w-1/2 border-r border-gray-200 flex flex-col">
                    <div class="flex justify-between items-center px-4 py-3 bg-gradient-to-r from-blue-500 to-blue-600">
                        <h2 id="modalTitle" class="text-lg font-bold text-white">Requester & Activity Details</h2>
                    </div>
                    <div class="flex-1 overflow-y-auto">
                        <!-- Requester Details Section -->
                        <div class="px-4 py-3 space-y-2">
                            <h3 class="text-base font-semibold text-gray-800 mb-2">Requester Information</h3>
                            <div id="requesterDetails" class="space-y-2 bg-gray-50 p-3 rounded-lg text-sm">
                                <!-- Requester details will be populated by JavaScript -->
                            </div>
                        </div>
                        <!-- Activity Details Section -->
                        <div class="px-4 py-3 space-y-2">
                            <h3 class="text-base font-semibold text-gray-800 mb-2">Activity Information</h3>
                            <div id="activityDetails" class="space-y-2 bg-blue-50 p-3 rounded-lg text-sm">
                                <!-- Activity details will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Section -->
                <div class="w-full md:w-1/2 flex flex-col">
                    <div class="flex justify-between items-center px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700">
                        <h2 class="text-lg font-bold text-white">Review & Decision</h2>
                        <button id="closeModalBtn" class="text-white hover:text-gray-200 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <!-- Comment Section -->
                    <div class="flex-1 px-4 py-3 flex flex-col">
                        <div class="flex-1">
                            <label for="commentInput" class="block text-base font-semibold text-gray-800 mb-2">Add Comment</label>
                            <textarea 
                                id="commentInput" 
                                rows="5" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none text-sm"
                                placeholder="Enter your feedback or comments here..."></textarea>
                        </div>
                        <!-- Decision Buttons -->
                        <div id="approvalButtons" class="flex justify-end space-x-2 mt-4">
                            <button id="disapproveBtn" 
                                class="flex items-center px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white font-semibold rounded-lg hover:from-red-600 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50 transition-all"
                                type="button">
                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Disapprove
                            </button>
                            <button id="approveBtn" 
                                class="flex items-center px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold rounded-lg hover:from-green-600 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 transition-all"
                                type="button">
                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Approve
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/JSiosa/dashboard-iosa.js') }}"></script>
</body>
</html>