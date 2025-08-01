document.addEventListener('DOMContentLoaded', function() {
  // Load user profile data on page load
  loadUserProfile();
  
  // Profile form submission
  const saveProfileBtn = document.getElementById('saveProfileBtn');
  saveProfileBtn.addEventListener('click', function() {
    // Check if user wants to update profile or password based on which fields are filled
    const currentPassword = document.getElementById('currentPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    
    // If any password field is filled, validate and update password
    if (currentPassword || newPassword || confirmPassword) {
      updatePassword();
    } else {
      updateProfile();
    }
  });
  
  // Function to load user profile data
  function loadUserProfile() {
    fetch('/api/user/profile', {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Populate form fields with user data
        document.getElementById('firstName').value = data.data.first_name || '';
        document.getElementById('lastName').value = data.data.last_name || '';
        document.getElementById('email').value = data.data.email || '';
        document.getElementById('role').value = data.data.role || '';
        document.getElementById('department').value = data.data.department || '';
        
        // Update last login display
        const lastLoginSpan = document.querySelector('.text-amber-600').parentElement.querySelector('span');
        if (lastLoginSpan && data.data.last_login) {
          lastLoginSpan.textContent = data.data.last_login;
        }
      } else {
        showError('Error loading profile data: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error loading profile:', error);
      showError('Error loading profile data. Please refresh the page.');
    });
  }
  
  // Function to update user profile
  function updateProfile() {
    const firstName = document.getElementById('firstName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();
    const role = document.getElementById('role').value.trim();
    const department = document.getElementById('department').value.trim();
    
    // Validate required fields
    if (!firstName || !lastName || !role || !department) {
      showError('First name, last name, role, and department are required fields.');
      return;
    }
    
    // Show loading state
    const saveBtn = document.getElementById('saveProfileBtn');
    const originalText = saveBtn.textContent;
    saveBtn.textContent = 'Saving...';
    saveBtn.disabled = true;
    
    fetch('/api/user/profile', {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({
        first_name: firstName,
        last_name: lastName,
        role: role,
        department: department
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        showSuccess(data.message || 'Profile updated successfully!');
        // Update the sidebar display
        updateSidebarDisplay(data.data);
      } else {
        showError(data.message || 'Error updating profile.');
      }
    })
    .catch(error => {
      console.error('Error updating profile:', error);
      showError('An error occurred while updating your profile. Please try again.');
    })
    .finally(() => {
      // Reset button state
      saveBtn.textContent = originalText;
      saveBtn.disabled = false;
    });
  }
  
  // Function to update password
  function updatePassword() {
    const currentPassword = document.getElementById('currentPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    
    // Validate inputs
    if (!currentPassword || !newPassword || !confirmPassword) {
      showError('All password fields are required');
      return;
    }
    
    if (newPassword !== confirmPassword) {
      showError('New passwords do not match');
      return;
    }
    
    if (newPassword.length < 8) {
      showError('Password must be at least 8 characters long');
      return;
    }
    
    // Show loading state
    const saveBtn = document.getElementById('saveProfileBtn');
    const originalText = saveBtn.textContent;
    saveBtn.textContent = 'Updating Password...';
    saveBtn.disabled = true;
    
    fetch('/api/user/password', {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({
        current_password: currentPassword,
        new_password: newPassword,
        new_password_confirmation: confirmPassword
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        showSuccess(data.message || 'Password updated successfully!');
        // Clear password fields
        document.getElementById('currentPassword').value = '';
        document.getElementById('newPassword').value = '';
        document.getElementById('confirmPassword').value = '';
      } else {
        showError(data.message || 'Error updating password.');
      }
    })
    .catch(error => {
      console.error('Error updating password:', error);
      showError('An error occurred while updating your password. Please try again.');
    })
    .finally(() => {
      // Reset button state
      saveBtn.textContent = originalText;
      saveBtn.disabled = false;
    });
  }
  
  // Function to update sidebar display
  function updateSidebarDisplay(userData) {
    const nameElement = document.querySelector('.px-4.py-3.bg-gray-50 .text-sm.font-medium.text-gray-700');
    const roleElement = document.querySelector('.px-4.py-3.bg-gray-50 .text-xs.text-gray-500');
    
    if (nameElement && userData.first_name && userData.last_name) {
      nameElement.textContent = userData.first_name + ' ' + userData.last_name;
    }
    
    if (roleElement && userData.role) {
      roleElement.textContent = userData.role;
    }
  }
  
  // Logout button functionality
  const logoutBtn = document.getElementById('logoutBtn');
  if (logoutBtn) {
    logoutBtn.addEventListener('click', function() {
      // Show confirmation dialog
      if (confirm('Are you sure you want to logout?')) {
        // Send POST request to logout endpoint
        fetch('/logout', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
        })
        .then(response => {
          if (response.ok) {
            // Redirect to login page after successful logout
            window.location.href = '/login';
          } else {
            showError('Logout failed. Please try again.');
          }
        })
        .catch(error => {
          console.error('Error:', error);
          showError('An error occurred during logout.');
        });
      }
    });
  }

  // Helper functions for showing messages
  function showSuccess(message) {
    const successMessage = document.getElementById('successMessage');
    successMessage.textContent = message;
    successMessage.classList.remove('hidden');
    
    // Hide error message if visible
    document.getElementById('errorMessage').classList.add('hidden');
    
    // Auto-hide after 5 seconds
    setTimeout(function() {
      successMessage.classList.add('hidden');
    }, 5000);
  }
  
  function showError(message) {
    const errorMessage = document.getElementById('errorMessage');
    errorMessage.textContent = message;
    errorMessage.classList.remove('hidden');
    
    // Hide success message if visible
    document.getElementById('successMessage').classList.add('hidden');
    
    // Auto-hide after 5 seconds
    setTimeout(function() {
      errorMessage.classList.add('hidden');
    }, 5000);
  }
});