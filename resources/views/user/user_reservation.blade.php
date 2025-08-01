<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Reservations - PCC</title>

  <link href="{{ asset('user_reservation-style.css') }}" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <!-- FullCalendar CSS -->
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css" rel="stylesheet">
  <!-- FullCalendar JS -->
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>
  <!-- Moment.js for date handling -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
  <!-- Moment Timezone for timezone handling -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.43/moment-timezone-with-data.min.js"></script>
  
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
            <a href="{{ route('user.events') }}" class="flex items-center gap-x-3 text-gray-700">
              <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
              <span>Upcoming Events</span>
            </a>
          </li>
          <li class="px-4 py-2 bg-blue-100 hover:bg-blue-200 transition-colors rounded-md mx-2">
            <a href="{{ route('user.reservation') }}" class="flex items-center gap-x-3 text-blue-700">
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
        <div class="flex justify-between items-center mb-4">
          <h1 class="text-2xl font-bold text-gray-800">Make a Reservation</h1>
        </div>
        
        <!-- Calendar Container -->
        <div class="mt-6 bg-white rounded-lg shadow-md overflow-hidden border border-gray-200">
          <div class="p-4 bg-gradient-to-r from-blue-50 to-blue-100 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-blue-800">Facility Availability Calendar</h2>
            <p class="text-sm text-gray-600 mt-1">Click on a date to make a reservation. Dates must be at least 3 days in advance.</p>
          </div>
          <div id="calendar" class="p-4"></div>
          
          <!-- Reservation Details Modal -->
        <div id="reservationDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
          <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <div id="reservationDetailsContent"></div>
        </div>
          </div>
          
          <!-- Event Modal - Landscape Layout -->
          <div id="eventModal" class="hidden fixed inset-0 bg-gray-700 bg-opacity-60 flex items-center justify-center z-50 p-1 sm:p-2">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl sm:max-w-3xl mx-auto overflow-y-auto border-2 border-blue-600 relative max-h-[90vh]">
              <!-- Modal Header -->
              <div class="bg-gradient-to-r from-blue-700 to-blue-500 px-3 sm:px-4 py-2 sm:py-3 flex justify-between items-center">
                <h2 id="modalTitle" class="text-base sm:text-lg font-bold text-white tracking-wide">Create Reservation</h2>
                <button id="closeModalBtn" class="absolute top-2 right-2 sm:top-3 sm:right-3 text-blue-200 hover:text-white transition-colors">
                  <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                  </svg>
                </button>
              </div>
              <!-- Modal Body - Two Column Layout -->
              <div class="flex flex-col md:flex-row overflow-y-auto max-h-[75vh]">
                <!-- Left Column - Main Form -->
                <div class="md:w-7/12 p-3 sm:p-4 bg-white border-r-2 border-gray-200">
                  <form id="eventForm" class="space-y-3">
                    <!-- Hidden field for event ID when editing -->
                    <input type="hidden" id="eventId" name="eventId" value="">
                    
                    <!-- Event Details -->
                    <div>
                      <h3 class="text-sm font-semibold text-blue-700 mb-1">Event Details</h3>
                      <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <div>
                          <label class="block text-gray-700 text-xs font-medium mb-0.5" for="eventTitle">Event Title</label>
                          <input class="border border-gray-300 rounded-md w-full py-1 px-2 text-gray-700 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500" id="eventTitle" type="text" placeholder="Enter event title" required>
                        </div>
                        <div>
                          <label class="block text-gray-700 text-xs font-medium mb-0.5" for="capacity">Capacity</label>
                          <input class="border border-gray-300 rounded-md w-full py-1 px-2 text-gray-700 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500" id="capacity" type="number" placeholder="Expected capacity" required>
                        </div>
                      </div>
                    </div>
                    <!-- Venue and Purpose -->
                    <div>
                      <h3 class="text-sm font-semibold text-blue-700 mb-1">Venue & Purpose</h3>
                      <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <div>
                          <label class="block text-gray-700 text-xs font-medium mb-0.5" for="venueSelect">Venue</label>
                          <select class="border border-gray-300 rounded-md w-full py-1 px-2 text-gray-700 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-100" id="venueSelect" required disabled>
                            <option value="">Venue will be automatically selected based on capacity</option>
                            @foreach($venues as $venue)
                              <option value="{{ $venue->id }}">{{ $venue->name }} (Capacity: {{ $venue->capacity }})</option>
                            @endforeach
                          </select>
                          <p class="text-xs text-gray-500 mt-1">Venue will be automatically selected based on your capacity requirement</p>
                        </div>
                        <div>
                          <label class="block text-gray-700 text-xs font-medium mb-0.5" for="eventPurpose">Purpose</label>
                          <textarea class="border border-gray-300 rounded-md w-full py-1 px-2 text-gray-700 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500" id="eventPurpose" placeholder="Purpose of your event" rows="1"></textarea>
                        </div>
                      </div>
                    </div>
                    <!-- Date/Time Row -->
                    <div>
                      <h3 class="text-sm font-semibold text-blue-700 mb-1">Date & Time</h3>
                      <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <div>
                          <label class="block text-gray-700 text-xs font-medium mb-0.5" for="eventStart">Start Date & Time</label>
                          <input class="border border-gray-300 rounded-md w-full py-1 px-2 text-gray-700 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500" id="eventStart" type="datetime-local" required>
                        </div>
                        <div>
                          <label class="block text-gray-700 text-xs font-medium mb-0.5" for="eventEnd">End Date & Time</label>
                          <input class="border border-gray-300 rounded-md w-full py-1 px-2 text-gray-700 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500" id="eventEnd" type="datetime-local" required>
                        </div>
                      </div>
                    </div>
                    <!-- Equipment Selection -->
                    <div class="border border-blue-100 rounded-lg p-2 bg-blue-50">
                      <label class="block text-blue-800 text-xs font-semibold mb-1">Equipment Selection</label>
                      <div class="flex space-x-2">
                        <select class="border border-gray-300 rounded-md py-1 px-2 text-gray-700 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 flex-grow" id="equipmentSelect">
                          <option value="">Select equipment</option>
                        </select>
                        <input type="number" id="equipmentQty" min="1" value="1" placeholder="Qty" class="border border-gray-300 rounded-md w-16 py-1 px-1 text-gray-700 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <button type="button" id="addEquipment" class="bg-blue-600 hover:bg-blue-700 text-white px-2 py-1 rounded-md text-xs transition-colors">Add</button>
                      </div>
                    </div>
                    <!-- Modal Footer -->
                    <div class="flex items-center justify-end pt-2 border-t border-gray-200">
                      <button id="closeModal" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-1 px-2 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 mr-1 text-xs transition-colors" type="button">
                        Cancel
                      </button>
                      <button id="saveEvent" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-1 px-2 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 text-xs transition-colors" type="button">
                        Submit
                      </button>
                    </div>
                  </form>
                </div>
                <!-- Right Column - Equipment List and File Upload -->
                <div class="md:w-5/12 p-3 sm:p-4 bg-blue-50 flex flex-col justify-between">
                  <!-- Selected Equipment List -->
                  <div>
                    <label class="block text-blue-800 text-xs font-semibold mb-1">Selected Equipment</label>
                    <div id="selectedEquipmentList" class="bg-white border border-gray-200 rounded-md p-2 min-h-[60px] max-h-[100px] overflow-y-auto">
                      <p class="text-gray-500 text-xs italic">No equipment selected</p>
                      <!-- Selected items will be added here by JS -->
                    </div>
                  </div>
                  <!-- File Attachment Section -->
                  <div class="mt-3">
                    <label class="block text-blue-800 text-xs font-semibold mb-1">Upload Activity Grid</label>
                    <div class="space-y-2">
                      <div class="flex items-center justify-center w-full">
                        <label for="fileUpload" class="flex flex-col items-center justify-center w-full h-12 border-2 border-blue-300 border-dashed rounded-lg cursor-pointer bg-white hover:bg-blue-100">
                          <div class="flex items-center space-x-1 px-2 py-1">
                            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            <div>
                              <p class="text-xs text-blue-600"><span class="font-semibold">Click to upload</span></p>
                            </div>
                          </div>
                          <input id="fileUpload" type="file" class="hidden" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" multiple />
                        </label>
                      </div>
                      <div id="fileList" class="bg-white border border-gray-200 rounded-md p-1 min-h-[30px] max-h-[60px] overflow-y-auto">
                        <p class="text-gray-500 text-xs italic" id="noFilesMessage">No files attached</p>
                        <ul id="attachedFilesList" class="list-disc pl-3 space-y-0.5"></ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  <!-- Date Options Modal -->
  <div id="dateOptionsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
      <div class="flex justify-between items-center mb-4">
        <h2 id="dateOptionsTitle" class="text-xl font-bold">Select an Option</h2>
        <button id="closeDateOptionsBtn" class="text-gray-500 hover:text-gray-700">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <div id="dateOptionsContent" class="mb-4">
        <p class="text-gray-600 mb-4">Selected Date: <span id="selectedDateDisplay" class="font-semibold"></span></p>
        
        <div class="space-y-3">
          <button id="viewEventsBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg flex items-center justify-center transition-colors">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>
            View Reservations
          </button>
          
          <button id="createReservationBtn" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 px-4 rounded-lg flex items-center justify-center transition-colors">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Create New Reservation
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Events List Modal -->
  <div id="eventsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
      <div class="flex justify-between items-center mb-4">
        <h2 id="eventsModalTitle" class="text-xl font-bold">Reservations</h2>
        <button id="closeEventsBtn" class="text-gray-500 hover:text-gray-700">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <div id="eventsModalContent" class="mb-4">
        <!-- Content will be inserted here by JavaScript -->
      </div>
      
      <div class="flex justify-end space-x-2">
        <button id="backToDateOptionsBtn" class="bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 px-4 rounded transition-colors">
          Back
        </button>
        <button id="createNewReservationBtn" class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded transition-colors">
          Create Reservation
        </button>
      </div>
    </div>
  </div>
  
  <!-- Update the JavaScript path to use asset helper -->
  <script src="{{ asset('js/JSuser/reservation-user.js') }}"></script>
</html>
