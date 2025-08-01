<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Inquirer Settings - PCC</title>

  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 min-h-screen">
  <!-- Sidebar -->
  <div class="flex">
    <!-- Sidebar navigation -->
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
        <div class="px-4 py-2 bg-blue-100 hover:bg-blue-200 transition-colors rounded-md mx-2">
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
        <div class="flex justify-between items-center mb-6">
          <h1 class="text-2xl font-bold text-gray-800">Inquirer Management</h1>
          <button id="addInquirerBtn" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center gap-x-2 transition-colors">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            <span>Add Inquirer</span>
          </button>
        </div>
        
        <!-- Replace the entire static table with the dynamic one -->
        <!-- Search and Filter -->
        <div class="mb-6 flex items-center justify-between">
          <div class="relative w-64">
            <input type="text" id="searchInquirer" class="w-full pl-10 pr-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Search inquirers...">
            <div class="absolute left-3 top-2.5 text-gray-400">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
          </div>
          
          <div class="flex items-center gap-x-4">
            <select id="roleFilter" class="border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option>All Departments</option>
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
              <option>IOSA</option>
              <option>Office of the President</option>
              <option>Dr. Javier</option>
              <option>GSU</option>
            </select>
            
            <select id="statusFilter" class="border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="">All Status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>
        
        <!-- Inquirers Table - KEEP ONLY THIS TABLE -->
        <div class="overflow-x-auto">
          <table class="min-w-full bg-white border border-gray-200">
            <thead>
              <tr class="bg-gray-50">
                <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Name</th>
                <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Email</th>
                <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Role</th>
                <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Status</th>
                <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Last Login</th>
                <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              @forelse($inquirers as $inquirer)
              <tr>
                <td class="py-3 px-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="h-10 w-10 flex-shrink-0">
                      <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name={{ $inquirer->first_name }}+{{ $inquirer->last_name }}&background=random" alt="User">
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ $inquirer->first_name }} {{ $inquirer->last_name }}</div>
                      <div class="text-sm text-gray-500">ID: {{ $inquirer->id }}</div>
                    </div>
                  </div>
                </td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ $inquirer->email }}</div>
                </td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">{{ $inquirer->role }}</span>
                </td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $inquirer->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ ucfirst($inquirer->status) }}</span>
                </td>
                <td class="py-3 px-4 whitespace-nowrap text-sm text-gray-500">
                  {{ $inquirer->last_login ? $inquirer->last_login : 'Never' }}
                </td>
                <td class="py-3 px-4 whitespace-nowrap text-sm font-medium">
                  <div class="flex space-x-2">
                    <button class="text-indigo-600 hover:text-indigo-900 edit-inquirer" data-id="{{ $inquirer->id }}">
                      <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                      </svg>
                    </button>
                    <button class="text-red-600 hover:text-red-900 delete-inquirer" data-id="{{ $inquirer->id }}">
                      <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="py-3 px-4 text-center text-gray-500">No inquirers found</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        
        <!-- Pagination -->
        <div class="mt-4 flex items-center justify-between">
          <div class="text-sm text-gray-700">
            Showing <span class="font-medium">{{ $inquirers->count() > 0 ? $inquirers->firstItem() : 0 }}</span> to <span class="font-medium">{{ $inquirers->count() > 0 ? $inquirers->lastItem() : 0 }}</span> of <span class="font-medium">{{ $inquirers->total() }}</span> inquirers
          </div>
          <div class="flex space-x-2">
            <button class="px-3 py-1 border rounded-md bg-white text-gray-500 hover:bg-gray-50 disabled:opacity-50" {{ $inquirers->onFirstPage() ? 'disabled' : '' }}>Previous</button>
            <button class="px-3 py-1 border rounded-md bg-white text-gray-500 hover:bg-gray-50 disabled:opacity-50" {{ !$inquirers->hasMorePages() ? 'disabled' : '' }}>Next</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Add/Edit Inquirer Modal -->
  <div id="inquirerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
      <div class="flex justify-between items-center mb-4">
        <h2 id="inquirerModalTitle" class="text-xl font-bold">Add New Inquirer</h2>
        <button id="closeInquirerModalBtn" class="text-gray-500 hover:text-gray-700">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      <form id="inquirerForm">
        <input type="hidden" id="inquirerId" value="">
        
        <div class="mb-4">
          <label class="block text-gray-700 text-sm font-bold mb-2" for="inquirerFirstName">
            First Name
          </label>
          <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="inquirerFirstName" type="text" placeholder="Enter first name" required>
        </div>
        
        <div class="mb-4">
          <label class="block text-gray-700 text-sm font-bold mb-2" for="inquirerLastName">
            Last Name
          </label>
          <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="inquirerLastName" type="text" placeholder="Enter last name" required>
        </div>
        
        <div class="mb-4">
          <label class="block text-gray-700 text-sm font-bold mb-2" for="inquirerEmail">
            Email
          </label>
          <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="inquirerEmail" type="email" placeholder="Enter email address" required>
        </div>
        
        <div class="mb-4">
          <label class="block text-gray-700 text-sm font-bold mb-2" for="inquirerPassword">
            Password
          </label>
          <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="inquirerPassword" type="password" placeholder="Enter password">
          <p class="text-xs text-gray-500 mt-1">Leave blank to keep current password when editing</p>
        </div>
        
        <div class="mb-4">
          <label class="block text-gray-700 text-sm font-bold mb-2" for="inquirerRole">
            Role
          </label>
          <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="inquirerRole" required>
            <option value="">Select a role</option>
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
            <option>IOSA</option>
            <option>Office of the President</option>
            <option>Dr. Javier</option>
            <option>GSU</option>
          </select>
        </div>
        
        <div class="mb-4">
          <label class="block text-gray-700 text-sm font-bold mb-2" for="inquirerStatus">
            Status
          </label>
          <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="inquirerStatus" required>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
        
        <div class="flex items-center justify-between">
          <button id="saveInquirer" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="button">
            Save Inquirer
          </button>
          <button id="closeInquirerModal" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="button">
            Cancel
          </button>
        </div>
      </form>
    </div>
  </div>
  
  <!-- Delete Confirmation Modal -->
  <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
      <div class="mb-4">
        <h2 class="text-xl font-bold text-gray-800">Confirm Deletion</h2>
        <p class="text-gray-600 mt-2">Are you sure you want to delete this user? This action cannot be undone.</p>
      </div>
      <div class="flex items-center justify-end space-x-4">
        <button id="cancelDelete" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
          Cancel
        </button>
        <button id="confirmDelete" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
          Delete User
        </button>
      </div>
    </div>
  </div>

    <script src="{{ asset('js/JSVenue/inquirer-management.js') }}"></script>
</body>
</html>