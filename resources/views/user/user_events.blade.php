<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Events - PCC</title>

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
          <li class="px-4 py-2 bg-blue-100 hover:bg-blue-200 transition-colors rounded-md mx-2">
            <a href="{{ route('user.events') }}" class="flex items-center gap-x-3 text-blue-700">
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
          </li>
          <li class="px-4 py-2 hover:bg-gray-100 transition-colors">
            <a href="{{ route('user.history') }}" class="flex items-center gap-x-3 text-gray-700">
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
        <div class="flex justify-between items-center mb-6">
          <h1 class="text-2xl font-bold text-gray-800">Upcoming Events</h1>
          <div class="flex space-x-2">
            <div class="relative">
              <input type="text" placeholder="Search events..." class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
              <svg class="h-5 w-5 absolute right-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
            <select class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
              <option>All Events</option>
              <option>This Week</option>
              <option>This Month</option>
            </select>
          </div>
        </div>
        
        <!-- Event summary cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
          <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 flex items-center">
            <div class="rounded-full bg-blue-100 p-3 mr-4">
              <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
            <div>
              <p class="text-sm text-gray-500">Total Events</p>
              <p class="text-xl font-bold text-gray-800">3</p>
            </div>
          </div>
          <div class="bg-green-50 p-4 rounded-lg border border-green-100 flex items-center">
            <div class="rounded-full bg-green-100 p-3 mr-4">
              <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div>
              <p class="text-sm text-gray-500">Approved Events</p>
              <p class="text-xl font-bold text-gray-800">3</p>
            </div>
          </div>
          <div class="bg-purple-50 p-4 rounded-lg border border-purple-100 flex items-center">
            <div class="rounded-full bg-purple-100 p-3 mr-4">
              <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div>
              <p class="text-sm text-gray-500">This Week</p>
              <p class="text-xl font-bold text-gray-800">2</p>
            </div>
          </div>
        </div>
        
        <!-- Events list -->
        <div class="mt-4">
          <div class="overflow-x-auto rounded-lg border border-gray-200">
            <table class="min-w-full bg-white">
              <thead>
                <tr class="bg-gradient-to-r from-blue-50 to-blue-100">
                  <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Event Name</th>
                  <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Venue</th>
                  <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Date</th>
                  <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Time</th>
                  <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Requester</th>
                  <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Details</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                <!-- Sample event data - would be replaced with actual data from database -->
                <tr class="hover:bg-gray-50">
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Faculty Meeting</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Conference Room A</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">June 15, 2023</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">10:00 AM - 12:00 PM</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Dean Smith</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="openEventModal(1)" class="text-blue-600 hover:text-blue-900">View Details</button>
                  </td>
                </tr>
                <tr class="hover:bg-gray-50">
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Graduation Rehearsal</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Gymnasium</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">June 20, 2023</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">9:00 AM - 4:00 PM</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Events Committee</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="openEventModal(2)" class="text-blue-600 hover:text-blue-900">View Details</button>
                  </td>
                </tr>
                <tr class="hover:bg-gray-50">
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Final Exams</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Classroom 101</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">June 22, 2023</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">8:00 AM - 11:00 AM</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Prof. Johnson</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="openEventModal(3)" class="text-blue-600 hover:text-blue-900">View Details</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Event Details Modal -->
  <div id="eventDetailsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 w-full max-w-2xl mx-auto my-10 max-h-[85vh] overflow-y-auto">
      <div class="flex justify-between items-center mb-6 sticky top-0 bg-white pt-2 z-10">
        <h2 id="modalTitle" class="text-2xl font-bold text-gray-800">Event Details</h2>
        <button id="closeModalBtn" class="text-gray-500 hover:text-gray-700">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <div id="eventDetails" class="space-y-6">
        <!-- Event details will be populated here -->
      </div>
      
      <div class="mt-8 flex justify-end sticky bottom-0 bg-white pb-2 pt-4 border-t border-gray-100">
        <button id="closeDetailsBtn" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline">
          Close
        </button>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/JSuser/events-user.js') }}"></script>
</body>
</html>