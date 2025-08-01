<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reservation History - Ms. Mhadel - PCC</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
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
                    <li class="px-4 py-2 hover:bg-gray-100 transition-colors">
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
                    <li class="px-4 py-2 bg-blue-100 hover:bg-blue-200 transition-colors rounded-md mx-2">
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
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Reservation History</h1>
                <p class="text-gray-600 mt-2">Complete history of all venue reservations</p>
            </div>
            
            <!-- Reservation History Table -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-800">All Reservations</h2>
                    <p class="text-sm text-gray-600 mt-1">Total: {{ $reservations->count() }} reservations</p>
                </div>
                
                <div class="overflow-x-auto">
                    @if($reservations->count() > 0)
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Venue</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Requester</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Capacity</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($reservations as $reservation)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $reservation->title }}</div>
                                            <div class="text-sm text-gray-500">{{ Str::limit($reservation->purpose, 50) }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $reservation->venue ? $reservation->venue->name : 'Unknown Venue' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $reservation->user ? $reservation->user->name : 'Unknown User' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <div>{{ \Carbon\Carbon::parse($reservation->start_time)->format('M d, Y') }}</div>
                                            <div class="text-gray-500">
                                                {{ \Carbon\Carbon::parse($reservation->start_time)->format('h:i A') }} - 
                                                {{ \Carbon\Carbon::parse($reservation->end_time)->format('h:i A') }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $reservation->capacity }} people
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($reservation->status === 'approved')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    Approved
                                                </span>
                                            @elseif($reservation->status === 'rejected')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    Rejected
                                                </span>
                                            @elseif($reservation->status === 'pending_mhadel')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    Pending Final Approval
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ \Carbon\Carbon::parse($reservation->created_at)->format('M d, Y h:i A') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewReservationDetails({{ $reservation->id }})" class="text-blue-600 hover:text-blue-900">View Details</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="px-6 py-8 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No reservations found</h3>
                            <p class="mt-1 text-sm text-gray-500">No reservations have been created yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Reservation Details Modal -->
    <div id="reservationModal" class="hidden fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold">Reservation Details</h2>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div id="reservationDetails"></div>
        </div>
    </div>

    <script>
        function viewReservationDetails(id) {
            fetch(`/api/mhadel/reservations/${id}`)
                .then(response => response.json())
                .then(data => {
                    const details = document.getElementById('reservationDetails');
                    details.innerHTML = `
                        <div class="space-y-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Event Title</h3>
                                <p class="mt-1 text-lg font-semibold text-gray-900">${data.title}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Venue</h3>
                                <p class="mt-1 text-md text-gray-900">${data.venue ? data.venue.name : 'Unknown Venue'}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Requester</h3>
                                <p class="mt-1 text-md text-gray-900">${data.user ? data.user.name : 'Unknown User'}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Date & Time</h3>
                                <p class="mt-1 text-md text-gray-900">
                                    ${moment(data.start_time).format('MMMM D, YYYY')}<br>
                                    ${moment(data.start_time).format('h:mm A')} - ${moment(data.end_time).format('h:mm A')}
                                </p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Capacity</h3>
                                <p class="mt-1 text-md text-gray-900">${data.capacity} people</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Purpose</h3>
                                <p class="mt-1 text-md text-gray-900">${data.purpose || 'No purpose provided'}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Status</h3>
                                <p class="mt-1 text-md text-gray-900">${data.status}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Created</h3>
                                <p class="mt-1 text-md text-gray-900">${moment(data.created_at).format('MMMM D, YYYY h:mm A')}</p>
                            </div>
                        </div>
                    `;
                    document.getElementById('reservationModal').classList.remove('hidden');
                    document.getElementById('reservationModal').classList.add('flex');
                });
        }

        function closeModal() {
            document.getElementById('reservationModal').classList.add('hidden');
            document.getElementById('reservationModal').classList.remove('flex');
        }
    </script>
</body>
</html> 