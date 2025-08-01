<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Recent Requests - PCC</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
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
            <a href="{{ route('venue.dashboard') }}" class="flex items-center gap-x-3 text-gray-700">
              <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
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
    <div class="ml-64 p-8 w-full">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Recent Requests</h1>
        <div class="flex items-center gap-x-4">
          <div class="relative">
            <button class="relative p-2 text-gray-400 hover:text-gray-600">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
              </svg>
            </button>
          </div>
        </div>
      </div>
      
      <!-- Request Stats -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-5">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-50 text-blue-500">
              <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h2 class="font-semibold text-gray-600">Total Requests</h2>
              <p class="text-2xl font-bold text-gray-800">{{ $totalRequests }}</p>
            </div>
          </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-5">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-50 text-green-500">
              <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h2 class="font-semibold text-gray-600">Approved</h2>
              <p class="text-2xl font-bold text-green-600">{{ $approvedCount }}</p>
            </div>
          </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-5">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-50 text-yellow-500">
              <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h2 class="font-semibold text-gray-600">Pending</h2>
              <p class="text-2xl font-bold text-yellow-600">{{ $pendingCount }}</p>
            </div>
          </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-5">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-red-50 text-red-500">
              <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h2 class="font-semibold text-gray-600">Rejected</h2>
              <p class="text-2xl font-bold text-red-600">{{ $rejectedCount }}</p>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Search and Filter -->
      <div class="bg-white rounded-lg shadow p-5 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
            <input id="searchInput" type="text" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Search requesters...">
          </div>
          <div class="flex flex-col md:flex-row gap-4">
            <select id="departmentFilter" class="block w-full md:w-auto pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="">All Departments</option>
              <option>BACJ (Bachelor of Arts and Communication Journalism)</option>
              <option>BSA (Bachelor of Science in Accountancy)</option>
              <option>BSBA (Bachelor of Science in Business Administration)</option>
              <option>BSE (Bachelor of Secondary Education)</option>
              <option>BSIT (Bachelor of Science in Information Technology)</option>
              <option>BSP (Bachelor of Science in Psychology)</option>
              <option>CSCB (College Coordinating School Body)</option>
              <option>TCC (The College Crusader)</option>
              <option>TEP (Teacher Education Program)</option>
              <option>Senior High School</option>
              <option>Junior High School</option>
              <option>Grade School</option>
              <option>Kindergarten</option>
            </select>
            <select id="statusFilter" class="block w-full md:w-auto pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="">All Statuses</option>
              <option value="pending">Pending</option>
              <option value="approved">Approved</option>
              <option value="rejected">Rejected</option>
            </select>
            <button id="filterButton" type="button" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
              Filter
            </button>
          </div>
        </div>
      </div>
      
      <!-- Requests Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Requester</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Venue</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Purpose</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody id="requestsTableBody" class="bg-white divide-y divide-gray-200">
            @forelse($recentRequests as $request)
            <tr>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="flex-shrink-0 h-10 w-10">
                    <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name={{ $request->user->name ?? 'Unknown User' }}&background=random" alt="{{ $request->user->name ?? 'Unknown User' }}">
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">{{ $request->user->name ?? 'Unknown User' }}</div>
                    <div class="text-sm text-gray-500">{{ $request->user->email ?? 'No email' }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ $request->venue->name ?? 'Unknown Venue' }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ $request->start_time ? date('F j, Y', strtotime($request->start_time)) : 'TBD' }}</div>
                <div class="text-sm text-gray-500">
                  {{ $request->start_time ? date('g:i A', strtotime($request->start_time)) : '' }} - 
                  {{ $request->end_time ? date('g:i A', strtotime($request->end_time)) : '' }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ $request->purpose ?? 'Not specified' }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                  @if($request->status == 'approved') bg-green-100 text-green-800 
                  @elseif($request->status == 'rejected') bg-red-100 text-red-800 
                  @else bg-yellow-100 text-yellow-800 @endif">
                  {{ ucfirst($request->status ?? 'pending') }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button data-requester-id="{{ $request->user_id }}" class="view-details text-blue-600 hover:text-blue-900 mr-2">View Details</button>
                <div class="inline-block relative">
                  <select data-request-id="{{ $request->id }}" class="status-select appearance-none bg-white border border-gray-300 text-gray-700 py-1 px-2 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500 text-xs">
                    <option value="pending" @if($request->status == 'pending') selected @endif>Pending</option>
                    <option value="approved" @if($request->status == 'approved') selected @endif>Approve</option>
                    <option value="rejected" @if($request->status == 'rejected') selected @endif>Reject</option>
                  </select>
                  <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                  </div>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                No requests found
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      
      <!-- Requester Details Modal -->
      <div id="requesterDetailsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full mx-4">
          <div class="flex justify-between items-center border-b px-6 py-4">
            <h3 id="requesterName" class="text-lg font-semibold text-gray-900">Requester Details</h3>
            <button id="closeModal" class="text-gray-400 hover:text-gray-500">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
          <div class="p-6">
            <div class="flex flex-col md:flex-row gap-6 mb-6">
              <div class="flex-shrink-0">
                <img id="requesterImage" class="h-24 w-24 rounded-full" src="https://ui-avatars.com/api/?name=User&background=random" alt="Requester">
              </div>
              <div>
                <p class="text-sm text-gray-500">Email</p>
                <p id="requesterEmail" class="text-gray-900 font-medium">user@example.com</p>
                <p class="text-sm text-gray-500 mt-2">Department</p>
                <p id="requesterDepartment" class="text-gray-900 font-medium">Department</p>
              </div>
              <div class="grid grid-cols-3 gap-4 ml-auto">
                <div class="text-center">
                  <p class="text-sm text-gray-500">Total Requests</p>
                  <p id="requesterTotalRequests" class="text-xl font-bold text-gray-800">0</p>
                </div>
                <div class="text-center">
                  <p class="text-sm text-gray-500">Approved</p>
                  <p id="requesterApproved" class="text-xl font-bold text-green-600">0</p>
                </div>
                <div class="text-center">
                  <p class="text-sm text-gray-500">Rejected</p>
                  <p id="requesterRejected" class="text-xl font-bold text-red-600">0</p>
                </div>
              </div>
            </div>
            
            <h4 class="font-semibold text-gray-800 mb-2">Recent Requests</h4>
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Facility</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                  </tr>
                </thead>
                <tbody id="requestsList" class="bg-white divide-y divide-gray-200">
                  <!-- Request items will be inserted here by JavaScript -->
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- JavaScript for Modal Functionality -->
  <script src="{{ asset('js/JSVenue/request-venue.js') }}"></script>
</body>
</html>