<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Management - PCC</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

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
        <div class="px-4 py-2 bg-blue-100 hover:bg-blue-200 transition-colors rounded-md mx-2 mt-2">
          <a href="{{ route('user.settings') }}" class="flex items-center gap-x-3 text-blue-700">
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
        <div class="mb-6 border-b-2 border-blue-500 pb-4">
          <h1 class="text-2xl font-bold text-blue-600 mb-2">User Management</h1>
          <p class="text-gray-600">Update your account information and change your password</p>
        </div>
        
        <!-- Success Message (Hidden by default) -->
        <div id="successMessage" class="hidden mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded">
          Your changes have been saved successfully!
        </div>
        
        <!-- Error Message (Hidden by default) -->
        <div id="errorMessage" class="hidden mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded">
          There was an error saving your changes. Please try again.
        </div>
        
        <!-- Combined Profile and Password Section -->
        <div class="bg-blue-50 p-6 rounded-lg border-t-4 border-blue-500">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Profile Information -->
            <div>
              <h2 class="text-xl font-semibold mb-4 text-blue-600">Profile Information</h2>
              <form id="profileForm">
                <div class="mb-4">
                  <label class="block text-gray-700 text-sm font-bold mb-2" for="firstName">
                    First Name
                  </label>
                  <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" id="firstName" type="text" required>
                </div>
                
                <div class="mb-4">
                  <label class="block text-gray-700 text-sm font-bold mb-2" for="lastName">
                    Last Name
                  </label>
                  <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" id="lastName" type="text" required>
                </div>
                
                <div class="mb-4">
                  <label class="block text-gray-700 text-sm font-bold mb-2" for="department">
                    Department/Organization
                  </label>
                  <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" id="department" type="text" placeholder="Enter your department or organization">
                </div>
                
                <div class="mb-4">
                  <label class="block text-gray-700 text-sm font-bold mb-2" for="role">
                    Role
                  </label>
                  <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline bg-gray-100" id="role" type="text" readonly>
                  <p class="text-xs text-gray-500 mt-1">Role cannot be changed</p>
                </div>
                
                <div class="mb-4">
                  <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                    Email
                  </label>
                  <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline bg-gray-100" id="email" type="email" readonly>
                  <p class="text-xs text-gray-500 mt-1">Email cannot be changed</p>
                </div>
              </form>
            </div>
            
            <!-- Password Change -->
            <div class="border-t md:border-t-0 md:border-l border-blue-200 pt-6 md:pt-0 md:pl-6">
              <h2 class="text-xl font-semibold mb-4 text-blue-600">Change Password</h2>
              <form id="passwordForm">
                <div class="mb-4">
                  <label class="block text-gray-700 text-sm font-bold mb-2" for="currentPassword">
                    Current Password
                  </label>
                  <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" id="currentPassword" type="password" placeholder="Enter your current password" required>
                </div>
                
                <div class="mb-4">
                  <label class="block text-gray-700 text-sm font-bold mb-2" for="newPassword">
                    New Password
                  </label>
                  <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" id="newPassword" type="password" placeholder="Enter new password" required>
                </div>
                
                <div class="mb-4">
                  <label class="block text-gray-700 text-sm font-bold mb-2" for="confirmPassword">
                    Confirm New Password
                  </label>
                  <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" id="confirmPassword" type="password" placeholder="Confirm new password" required>
                </div>
              </form>
            </div>
          </div>
          
          <!-- Combined Save Button -->
          <div class="flex items-center justify-end mt-6 pt-6 border-t border-blue-200">
            <button id="saveProfileBtn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="button">
              Save Changes
            </button>
          </div>
        </div>
        
        <!-- Account Security Section -->
        <div class="mt-6 bg-amber-50 p-6 rounded-lg border-t-4 border-amber-500">
          <h2 class="text-xl font-semibold mb-4 text-amber-600">Account Logs</h2>
          
          <div class="mb-4">
            <p class="text-gray-700 mb-2">Last login: <span class="font-medium">May 15, 2023 at 10:30 AM</span></p>
          </div>
          
          <div class="border-t border-gray-200 pt-4 mt-4">
            <h3 class="text-lg font-medium mb-2 text-amber-600">Security Tips</h3>
            <ul class="list-none pl-5 text-gray-700 space-y-2">
              <li class="flex items-start">
                <div class="h-5 w-5 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs mr-2 mt-0.5">1</div>
                Use a strong, unique password that you don't use for other accounts
              </li>
              <li class="flex items-start">
                <div class="h-5 w-5 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs mr-2 mt-0.5">2</div>
                Change your password regularly
              </li>
              <li class="flex items-start">
                <div class="h-5 w-5 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs mr-2 mt-0.5">3</div>
                Never share your login credentials with others
              </li>
              <li class="flex items-start">
                <div class="h-5 w-5 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs mr-2 mt-0.5">4</div>
                Log out when using shared computers
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/JSuser/settings-user.js') }}"></script>
</body>
</html>