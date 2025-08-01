<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservation History - PCC</title>

  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <!-- Additional CSS can be added here -->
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
          <li class="px-4 py-2 hover:bg-gray-100 transition-colors">
            <a href="{{ route('user.events') }}" class="flex items-center gap-x-3 text-gray-700">
              <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
              <span>Upcoming Events</span>
            </a>
          </li>
          <li class="px-4 py-2 hover:bg-gray-100 transition-colors">
            <a href="{{ route('user.reservation') }}" class="flex items-center gap-x-3 text-gray-700">
              <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
              </svg>
              <span>Reservation</span>
            </a>
          <!-- Update this link if needed -->
          <li class="px-4 py-2 bg-blue-100 hover:bg-blue-200 transition-colors rounded-md mx-2">
            <a href="{{ route('user.history') }}" class="flex items-center gap-x-3 text-blue-700">
              <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <span>History</span>
            </a>
          </li>
        </ul>
      </nav>
      
      <!-- Admin Section at bottom of sidebar -->
      <div class="absolute bottom-0 left-0 w-full border-t border-gray-200">
        <!-- User Settings -->
        <div class="px-4 py-2 hover:bg-gray-100 transition-colors">
          <a href="{{ route('user.settings') }}" class="flex items-center gap-x-3 text-gray-700">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span>User Management</span>
          </a>
        </div>
        
        <!-- Admin Profile -->
        <div class="px-4 py-3 bg-gray-50">
          <div class="flex flex-col">
            <div class="flex items-center">
              <img class="h-10 w-10 rounded-full border-2 border-gray-300" src="https://ui-avatars.com/api/?name=Admin+User&background=random" alt="Admin">
              <div class="ml-3">
                <p class="text-sm font-medium text-gray-700">{{ session('user_name') ?? 'Name of the User' }}</p>
                <p class="text-xs text-gray-500">{{ session('user_role') ?? 'Requester' }}</p>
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
        <div class="flex justify-between items-center mb-4">
          <h1 class="text-2xl font-bold text-gray-800">Reservation History</h1>
          
          <!-- Search and filter options -->
          <div class="flex space-x-2">
            <div class="relative">
              <input type="text" placeholder="Search reservations..." class="border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
              <svg class="h-5 w-5 absolute right-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
            <select class="border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
              <option value="all">All Status</option>
              <option value="approved">Approved</option>
              <option value="pending">Pending</option>
              <option value="rejected">Rejected</option>
            </select>
          </div>
        </div>
        
        <!-- Reservation history table -->
        <!-- Reservation history table -->
        <div class="mt-4 overflow-x-auto rounded-lg border border-gray-200 shadow">
          <table class="min-w-full divide-y divide-gray-200">
            <thead>
              <tr class="bg-gradient-to-r from-blue-50 to-blue-100">
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">Event Name</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">Venue</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">Date Requested</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">Event Date</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-blue-800 uppercase tracking-wider">Status</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-blue-800 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              @forelse($reservations as $reservation)
              <tr class="hover:bg-gray-50 transition-colors duration-200" data-id="{{ $reservation->id }}">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">{{ $reservation->title }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <svg class="h-4 w-4 text-blue-500 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <div class="text-sm text-gray-700">{{ $reservation->venue->name ?? 'Unknown Venue' }}</div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500">{{ date('M d, Y', strtotime($reservation->created_at)) }}</div>
                  <div class="text-xs text-gray-400">{{ date('g:i A', strtotime($reservation->created_at)) }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500">{{ date('M d, Y', strtotime($reservation->start_time)) }}</div>
                  <div class="text-xs text-gray-400">{{ date('g:i A', strtotime($reservation->start_time)) }} - {{ date('g:i A', strtotime($reservation->end_time)) }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                  @php
                    $statusClass = 'bg-yellow-100 text-yellow-800 border-yellow-200';
                    if($reservation->status == 'approved') {
                        $statusClass = 'bg-green-100 text-green-800 border-green-200';
                    } elseif($reservation->status == 'rejected') {
                        $statusClass = 'bg-red-100 text-red-800 border-red-200';
                    }
                  @endphp
                  <span class="px-2.5 py-1 inline-flex items-center justify-center text-xs leading-5 font-semibold rounded-full {{ $statusClass }} border">
                    {{ ucfirst($reservation->status) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                  <button onclick="viewDetails({{ $reservation->id }})" class="inline-flex items-center text-blue-600 hover:text-blue-900 transition-colors">
                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    View Details
                  </button>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                  No reservation history found
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
          
          <!-- Pagination (you can implement this later) -->
          <div class="bg-gray-50 px-6 py-3 flex items-center justify-between border-t border-gray-200">
            <div class="text-sm text-gray-700">
              Showing <span class="font-medium">{{ $reservations->count() }}</span> results
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Reservation Details Modal -->
  <div id="reservationDetailsModal" class="hidden fixed inset-0 bg-black bg-opacity-60 items-center justify-center z-50 backdrop-blur-sm transition-all duration-300 overflow-y-auto py-4">
    <div id="modalContainer" class="bg-white rounded-xl shadow-2xl p-0 w-full max-w-4xl mx-auto my-4 max-h-[85vh] overflow-hidden transition-all duration-300 ease-in-out transform scale-100">
      <!-- Modal Header -->
      <div class="bg-gradient-to-r from-blue-50 to-blue-100 px-4 sm:px-6 py-3 flex justify-between items-center sticky top-0 z-10 border-b border-blue-100">
        <h2 class="text-lg sm:text-xl font-bold text-blue-800">Reservation Details</h2>
        <div class="flex space-x-3">
          <button onclick="minimizeModal()" class="text-blue-500 hover:text-blue-700 transition-colors" title="Minimize">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6"></path>
            </svg>
          </button>
          <button onclick="closeModal()" class="text-blue-500 hover:text-blue-700 transition-colors" title="Close">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
      </div>
        
      <!-- Modal Content -->
      <div id="reservationDetails" class="p-4 sm:p-6 overflow-y-auto max-h-[calc(85vh-120px)]">
        <!-- Reservation details will be populated here -->
      </div>
        
      <!-- Modal Footer -->
      <div class="px-4 sm:px-6 py-3 bg-gray-50 flex justify-end sticky bottom-0 border-t border-gray-200">
        <button onclick="closeModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-5 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition-colors text-sm">
          Close
        </button>
      </div>
    </div>
    
    <!-- Minimized Modal Bar -->
    <div id="minimizedBar" class="hidden fixed bottom-0 left-1/2 transform -translate-x-1/2 bg-blue-600 text-white px-5 py-2.5 rounded-t-lg shadow-lg cursor-pointer z-50 hover:bg-blue-700 transition-colors" onclick="maximizeModal()">
      <div class="flex items-center space-x-2">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
        </svg>
        <span class="font-medium text-sm">Reservation Details</span>
      </div>
    </div>
  </div>
  
  <script src="{{ asset('js/JSuser/history-user.js') }}"></script>
</body>
</html>