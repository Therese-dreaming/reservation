<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Request Dashboard - PCC</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <!-- Chart.js for statistics -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}">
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
            <a href="{{ route('venue.dashboard') }}" class="flex items-center gap-x-3 text-gray-700">
              <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
              </svg>
              <span>Dashboard</span>
            </a>
          </li>
          <li class="px-4 py-2 hover:bg-gray-100 transition-colors">
            <a href="{{ route('venue.calendar') }}" class="flex items-center gap-x-3 text-gray-700">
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
        <!-- Venue Management -->
        <div class="px-4 py-2 hover:bg-gray-100 transition-colors">
            <a href="{{ route('venue.management') }}" class="flex items-center gap-x-3 text-gray-700">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <span>Manage Venues</span>
          </a>
        </div>
        
        <!-- User Settings -->
        <div class="px-4 py-2 hover:bg-gray-100 transition-colors">
            <a href="{{ route('venue.settings') }}" class="flex items-center gap-x-3 text-gray-700">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span>User Management</span>
          </a>
        </div>
        
        <!-- Admin Profile -->
        <div class="px-4 py-3 bg-gray-50 flex items-center">
            <div>
                <div class="flex items-center">
                    <img class="h-10 w-10 rounded-full border-2 border-gray-300" src="https://ui-avatars.com/api/?name=Admin+User&background=random" alt="Admin">
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-700">Office of the President</p>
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
    <div class="ml-64 w-full p-6">
      <!-- Header -->
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Venue Management Dashboard</h1>
        <div class="flex items-center space-x-4">
          <div class="relative">
            <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <svg class="h-5 w-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </div>
          <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            New Request
          </button>
        </div>
      </div>
      
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Total Venues -->
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500">Total Venues</p>
              <p class="text-3xl font-bold text-gray-800">{{ $totalVenues ?? 12 }}</p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
              <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
              </svg>
            </div>
          </div>
          <div class="mt-4">
            <p class="text-sm text-green-500 flex items-center">
            </p>
          </div>
        </div>
        
        <!-- Pending Requests -->
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500">Pending Requests</p>
              <p class="text-3xl font-bold text-gray-800">{{ $pendingRequests ?? 8 }}</p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
              <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
          </div>
          <div class="mt-4">
            <p class="text-sm text-red-500 flex items-center">
            </p>
          </div>
        </div>
        
        <!-- Approved Requests -->
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500">Approved Requests</p>
              <p class="text-3xl font-bold text-gray-800">{{ $approvedRequests ?? 24 }}</p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
              <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
          </div>
          <div class="mt-4">
            <p class="text-sm text-green-500 flex items-center">
            </p>
          </div>
        </div>
        
        <!-- Rejected Requests -->
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500">Rejected Requests</p>
              <p class="text-3xl font-bold text-gray-800">{{ $rejectedRequests ?? 3 }}</p>
            </div>
            <div class="p-3 bg-red-100 rounded-full">
              <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </div>
          </div>
          <div class="mt-4">
            <p class="text-sm text-gray-500 flex items-center">
            </p>
          </div>
        </div>
      </div>
      
      <!-- Charts and Tables Section -->
      <div class="grid grid-cols-1 gap-6 mb-6">
        <!-- Chart -->
        <div class="bg-white rounded-lg shadow p-6">
          <h2 class="text-lg font-semibold text-gray-800 mb-4">Monthly Venue Bookings</h2>
          <div class="h-80 w-full">
            <canvas id="bookingsChart"></canvas>
          </div>
        </div>
      
      <!-- Recent Requests -->
      <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-lg font-semibold text-gray-800">Recent Venue Reservations</h2>
          <a href="{{ route('venue.request') }}" class="text-blue-600 hover:text-blue-800 text-sm">View All</a>
        </div>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Requester</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Venue</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              @forelse($reservations as $reservation)
              <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name={{ $reservation->user->name ?? 'Unknown' }}&background=random" alt="">
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ $reservation->user->name ?? 'Unknown User' }}</div>
                      <div class="text-sm text-gray-500">{{ $reservation->user->email ?? 'No email' }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ $reservation->venue->name ?? 'Unknown Venue' }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ $reservation->start_time ? date('M d, Y', strtotime($reservation->start_time)) : 'N/A' }}</div>
                  <div class="text-sm text-gray-500">{{ $reservation->start_time ? date('g:i A', strtotime($reservation->start_time)) : '' }} - {{ $reservation->end_time ? date('g:i A', strtotime($reservation->end_time)) : '' }}</div>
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
                    {{ ucfirst($reservation->status ?? 'Pending') }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <button class="text-blue-600 hover:text-blue-900 mr-3 view-details" data-request-id="{{ $reservation->id }}">View</button>
                  @if($reservation->status == 'pending')
                  <button class="text-green-600 hover:text-green-900 mr-3 approve-request" data-request-id="{{ $reservation->id }}">Approve</button>
                  <button class="text-red-600 hover:text-red-900 reject-request" data-request-id="{{ $reservation->id }}">Reject</button>
                  @endif
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="px-6 py-4 text-center text-gray-500">No recent reservations found</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- JavaScript for Charts -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Monthly Bookings Chart
      const ctx = document.getElementById('bookingsChart').getContext('2d');
      const bookingsChart = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
          datasets: [{
            label: 'Venue Bookings',
            data: [65, 59, 80, 81, 56, 55, 40, 45, 60, 70, 75, 90],
            backgroundColor: 'rgba(59, 130, 246, 0.5)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            y: {
              beginAtZero: true
            }
          }
        }
      });
    });
  </script>
  <script src="{{ asset('js/JSVenue/dashboard-venue.js') }}"></script>
</body>
</html>