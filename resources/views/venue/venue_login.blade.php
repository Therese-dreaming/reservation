<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PCC</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .bg-maroon {
            background-color: #8B1818;
        }
        .btn-maroon {
            background-color: #8B1818;
            color: white;
        }
        .btn-maroon:hover {
            background-color: #6B1212;
        }
        .logo-glow {
            filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.3));
        }
    </style>
</head>
<body class="h-screen">
    <div class="flex h-full">
        <!-- Left side with logo -->
        <div class="w-1/2 bg-maroon flex items-center justify-center">
            <div class="text-center">
                <img src="{{ asset('pcclogo.png') }}" alt="PCC Logo" class="w-100 h-100 mx-auto logo-glow">
            </div>
        </div>
        
        <!-- Right side with form -->
        <div class="w-1/2 bg-white bg-opacity-90 flex items-center justify-center" 
             style="background-image: url('{{ asset('venue/pcc-building.jpg') }}'); background-size: cover; background-blend-mode: lighten;">
            <div class="w-4/5 max-w-md">
                <h2 class="text-3xl font-bold text-maroon mb-8 text-center">Login</h2>
                
                <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="username" name="username" required 
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-maroon focus:border-maroon">
                        @error('username')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input type="password" id="password" name="password" required 
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-maroon focus:border-maroon">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="pt-4">
                        <button type="submit" class="w-full btn-maroon py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-maroon">
                            Login
                        </button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>

    <script>
        // Add event listener for logout button
        document.addEventListener('DOMContentLoaded', function() {
            const logoutBtn = document.getElementById('logoutBtn');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.location.href = "{{ route('logout') }}";
                });
            }
        });
    </script>
</body>
</html>