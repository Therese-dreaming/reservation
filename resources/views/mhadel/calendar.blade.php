<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ms. Mhadel Calendar - PCC</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css" rel="stylesheet">
    <!-- FullCalendar JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>
    <!-- Moment.js for date handling -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    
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
        .reservation-pending_mhadel {
            background-color: #3B82F6 !important;
            border-color: #2563EB !important;
            color: #1E40AF !important;
        }
        .event-tooltip {
            max-width: 300px;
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
                        <a href="{{ route('mhadel.dashboard') }}" class="flex items-center gap-x-3 text-gray-700">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="px-4 py-2 bg-blue-100 hover:bg-blue-200 transition-colors rounded-md mx-2">
                        <a href="{{ route('mhadel.calendar') }}" class="flex items-center gap-x-3 text-gray-700">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span>Calendar</span>
                        </a>
                    </li>
                    <li class="px-4 py-2 hover:bg-gray-100 transition-colors">
                        <a href="{{ route('mhadel.pending') }}" class="flex items-center gap-x-3 text-gray-700">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Pending Reservations</span>
                        </a>
                    </li>
                    <li class="px-4 py-2 hover:bg-gray-100 transition-colors">
                        <a href="{{ route('mhadel.history') }}" class="flex items-center gap-x-3 text-gray-700">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <span>Reservation History</span>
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
                            <img class="h-10 w-10 rounded-full border-2 border-gray-300" src="https://ui-avatars.com/api/?name=Ms+Mhadel&background=random" alt="Ms. Mhadel">
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-700">Ms. Mhadel</p>
                                <p class="text-xs text-gray-500">Final Approver</p>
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
                </div>
                
                <!-- Calendar Container -->
                <div id="calendar" class="mt-4"></div>
                
                <!-- Event Details Modal (View Only) -->
                <div id="eventModal" class="hidden fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
                    <div class="bg-white rounded-lg p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                        <div class="flex justify-between items-center mb-4">
                            <h2 id="modalTitle" class="text-xl font-bold">Reservation Details</h2>
                            <button id="closeModalBtn" class="text-gray-500 hover:text-gray-700">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <div id="eventDetails" class="space-y-4">
                            <!-- Event details will be populated by JavaScript -->
                        </div>
                        
                        <div class="mt-6 flex justify-end">
                            <button id="closeModal" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="button">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/JSmhadel/calendar-mhadel.js') }}"></script>
</body>
</html> 