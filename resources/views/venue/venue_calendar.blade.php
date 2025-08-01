<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Calendar - PCC</title>

  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <!-- FullCalendar CSS -->
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css" rel="stylesheet">
  <!-- FullCalendar JS -->
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>
  <!-- Moment.js for date handling -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
  
  <link href="{{ asset('venue_calendar-style.css') }}" rel="stylesheet">
  
  <style>
    /* Custom styles for reservation status */
    .reservation-pending {
      background-color: #FCD34D !important;
      border-color: #F59E0B !important;
      color: #92400E !important;
    }
    .reservation-approved {
      background-color: #34D399 !important;
      border-color: #10B981 !important;
      color: #065F46 !important;
    }
    .reservation-rejected {
      background-color: #EF4444 !important;
      border-color: #DC2626 !important;
      color: #991B1B !important;
    }
    .event-tooltip {
      max-width: 300px;
    }
    
    /* Landscape modal styling */
    .landscape-modal .modal-content {
        width: 80vw !important;
        max-width: 900px !important;
        height: auto !important;
        max-height: 80vh !important;
    }
    
    .landscape-modal .modal-body {
        display: flex;
        flex-direction: row;
        gap: 20px;
    }
    
    .landscape-modal .form-column {
        flex: 1;
    }
    
    @media (max-width: 768px) {
        .landscape-modal .modal-body {
            flex-direction: column;
        }
    }
</style>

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
          <li class="px-4 py-2 bg-blue-100 hover:bg-blue-200 transition-colors rounded-md mx-2">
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
      <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-4">
          <h1 class="text-2xl font-bold text-gray-800">Venue Reservation Calendar</h1>
          <div class="flex space-x-2">
            <div class="flex items-center">
              <span class="inline-block w-3 h-3 bg-yellow-400 border border-yellow-500 rounded-full mr-1"></span>
              <span class="text-sm text-gray-600">Pending</span>
            </div>
            <div class="flex items-center">
              <span class="inline-block w-3 h-3 bg-green-400 border border-green-500 rounded-full mr-1"></span>
              <span class="text-sm text-gray-600">Approved</span>
            </div>
            <div class="flex items-center">
              <span class="inline-block w-3 h-3 bg-red-500 border border-red-600 rounded-full mr-1"></span>
              <span class="text-sm text-gray-600">Rejected</span>
            </div>
          </div>
        </div>
        
        <!-- Calendar Container -->
        <div id="calendar" class="mt-4"></div>
        
        <!-- Event Modal -->
        <div id="eventModal" class="hidden fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
          <div class="bg-white rounded-lg shadow-xl p-4 w-full max-w-3xl mx-auto my-10 landscape-modal">
            <div class="flex justify-between items-center mb-3 border-b pb-2">
              <h2 id="modalTitle" class="text-xl font-semibold text-gray-800">Create Reservation</h2>
              <button id="closeModalBtn" class="text-gray-500 hover:text-gray-700 transition-colors">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
            <form id="eventForm">
              <div class="flex flex-col md:flex-row gap-4"> 
                <!-- Left Column -->
                <div class="flex-1 space-y-3">
                  <div>
                    <label class="block text-gray-700 text-xs font-bold mb-1" for="eventTitle">
                      Reservation Title
                    </label>
                    <input class="shadow-sm border border-gray-300 rounded-md w-full py-2 px-3 text-gray-700 text-sm leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" id="eventTitle" type="text" placeholder="Enter reservation title" required>
                  </div>
                  <div>
                    <label class="block text-gray-700 text-xs font-bold mb-1" for="venueSelect">
                      Venue
                    </label>
                    <select class="shadow-sm border border-gray-300 rounded-md w-full py-2 px-3 text-gray-700 text-sm leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" id="venueSelect" required>
                      <option value="">Select a venue</option>
                      @foreach($venues as $venue)
                          <option value="{{ $venue->name }}">{{ $venue->name }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div>
                    <label class="block text-gray-700 text-xs font-bold mb-1" for="eventDescription">
                      Description
                    </label>
                    <textarea class="shadow-sm border border-gray-300 rounded-md w-full py-2 px-3 text-gray-700 text-sm leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" id="eventDescription" placeholder="Enter details about your reservation" rows="3"></textarea>
                  </div>
                </div>
                <!-- Right Column -->
                <div class="flex-1 space-y-3">
                  <div>
                    <label class="block text-gray-700 text-xs font-bold mb-1" for="eventStart">
                      Start Date & Time
                    </label>
                    <input class="shadow-sm border border-gray-300 rounded-md w-full py-2 px-3 text-gray-700 text-sm leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" id="eventStart" type="datetime-local" required>
                  </div>
                  <div>
                    <label class="block text-gray-700 text-xs font-bold mb-1" for="eventEnd">
                      End Date & Time
                    </label>
                    <input class="shadow-sm border border-gray-300 rounded-md w-full py-2 px-3 text-gray-700 text-sm leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" id="eventEnd" type="datetime-local" required>
                  </div>
                </div>
              </div>
              <div class="flex items-center justify-end space-x-2 pt-3 mt-3 border-t">
                <button id="deleteEvent" class="hidden bg-red-500 hover:bg-red-600 text-white font-medium py-1.5 px-3 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors text-sm" type="button">
                  Cancel Reservation
                </button>
                <button id="closeModal" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1.5 px-3 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors text-sm" type="button">
                  Close
                </button>
                <button id="saveEvent" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-1.5 px-3 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors text-sm" type="button">
                  Submit
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Include the calendar JavaScript -->
  <script src="{{ asset('js/JSVenue/calendar-venue.js') }}"></script>
</body>
</html>