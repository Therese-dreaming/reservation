document.addEventListener('DOMContentLoaded', function() {
  // DOM Elements
  const addUserBtn = document.getElementById('addUserBtn');
  const userModal = document.getElementById('userModal');
  const closeUserModalBtn = document.getElementById('closeUserModalBtn');
  const closeUserModal = document.getElementById('closeUserModal');
  const userForm = document.getElementById('userForm');
  const userModalTitle = document.getElementById('userModalTitle');
  const saveUser = document.getElementById('saveUser');
  const deleteModal = document.getElementById('deleteModal');
  const cancelDelete = document.getElementById('cancelDelete');
  const confirmDelete = document.getElementById('confirmDelete');
  
  let currentUserId = null;
  
  // Open modal to add new user
  addUserBtn.addEventListener('click', function() {
    userModalTitle.textContent = 'Add New User';
    userForm.reset();
    document.getElementById('userId').value = '';
    document.getElementById('userPassword').required = true;
    userModal.classList.remove('hidden');
    userModal.classList.add('flex');
  });
  
  // Close user modal
  closeUserModalBtn.addEventListener('click', closeUserModalFunction);
  closeUserModal.addEventListener('click', closeUserModalFunction);
  
  function closeUserModalFunction() {
    userModal.classList.add('hidden');
    userModal.classList.remove('flex');
  }
  
  // Edit user
  document.querySelectorAll('.edit-user').forEach(button => {
    button.addEventListener('click', function() {
      const userId = this.getAttribute('data-id');
      currentUserId = userId;
      
      // In a real application, you would fetch user data from the server
      // For this example, we'll use the table data
      const row = this.closest('tr');
      const fullName = row.querySelector('.text-sm.font-medium.text-gray-900').textContent;
      const nameParts = fullName.split(' ');
      const firstName = nameParts[0];
      const lastName = nameParts.slice(1).join(' ');
      const email = row.querySelector('.text-sm.text-gray-900').textContent;
      const role = row.querySelector('.rounded-full').textContent.toLowerCase();
      const status = row.querySelector('td:nth-child(4) .rounded-full').textContent.toLowerCase();
      
      userModalTitle.textContent = 'Edit User';
      document.getElementById('userId').value = userId;
      document.getElementById('userFirstName').value = firstName;
      document.getElementById('userLastName').value = lastName;
      document.getElementById('userEmail').value = email;
      document.getElementById('userRole').value = role;
      document.getElementById('userStatus').value = status;
      document.getElementById('userPassword').required = false;
      
      userModal.classList.remove('hidden');
      userModal.classList.add('flex');
    });
  });
  
  // Delete user
  document.querySelectorAll('.delete-user').forEach(button => {
    button.addEventListener('click', function() {
      const userId = this.getAttribute('data-id');
      currentUserId = userId;
      
      deleteModal.classList.remove('hidden');
      deleteModal.classList.add('flex');
    });
  });
  
  // Cancel delete
  cancelDelete.addEventListener('click', function() {
    deleteModal.classList.add('hidden');
    deleteModal.classList.remove('flex');
  });
  
  // Confirm delete
  confirmDelete.addEventListener('click', function() {
    // In a real application, you would send a request to the server to delete the user
    // For this example, we'll just remove the row from the table
    const row = document.querySelector(`.delete-user[data-id="${currentUserId}"]`).closest('tr');
    row.remove();
    
    // Close the modal
    deleteModal.classList.add('hidden');
    deleteModal.classList.remove('flex');
    
    // Update the pagination info
    updatePaginationInfo();
  });
  
  // Save user
  saveUser.addEventListener('click', function() {
    // Validate the form
    if (!userForm.checkValidity()) {
      userForm.reportValidity();
      return;
    }
    
    const userId = document.getElementById('userId').value;
    const firstName = document.getElementById('userFirstName').value;
    const lastName = document.getElementById('userLastName').value;
    const fullName = `${firstName} ${lastName}`;
    const email = document.getElementById('userEmail').value;
    const role = document.getElementById('userRole').value;
    const status = document.getElementById('userStatus').value;
    
    // In a real application, you would send a request to the server to save the user
    // For this example, we'll just update the table
    
    if (userId) {
      // Edit existing user
      const row = document.querySelector(`.edit-user[data-id="${userId}"]`).closest('tr');
      
      row.querySelector('.text-sm.font-medium.text-gray-900').textContent = fullName;
      row.querySelector('.text-sm.text-gray-900').textContent = email;
      
      // Update role badge
      const roleBadge = row.querySelector('td:nth-child(3) .rounded-full');
      roleBadge.textContent = role.charAt(0).toUpperCase() + role.slice(1);
      roleBadge.className = getRoleBadgeClass(role);
      
      // Update status badge
      const statusBadge = row.querySelector('td:nth-child(4) .rounded-full');
      statusBadge.textContent = status.charAt(0).toUpperCase() + status.slice(1);
      statusBadge.className = getStatusBadgeClass(status);
    } else {
      // Add new user
      const tbody = document.querySelector('tbody');
      const newRow = document.createElement('tr');
      
      // Generate a new user ID
      const newUserId = Date.now().toString();
      
      newRow.innerHTML = `
        <td class="py-3 px-4 whitespace-nowrap">
          <div class="flex items-center">
            <div class="h-10 w-10 flex-shrink-0">
              <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name=${encodeURIComponent(fullName)}&background=random" alt="User">
            </div>
            <div class="ml-4">
              <div class="text-sm font-medium text-gray-900">${fullName}</div>
              <div class="text-sm text-gray-500">ID: ${newUserId}</div>
            </div>
          </div>
        </td>
        <td class="py-3 px-4 whitespace-nowrap">
          <div class="text-sm text-gray-900">${email}</div>
        </td>
        <td class="py-3 px-4 whitespace-nowrap">
          <span class="${getRoleBadgeClass(role)}">${role.charAt(0).toUpperCase() + role.slice(1)}</span>
        </td>
        <td class="py-3 px-4 whitespace-nowrap">
          <span class="${getStatusBadgeClass(status)}">${status.charAt(0).toUpperCase() + status.slice(1)}</span>
        </td>
        <td class="py-3 px-4 whitespace-nowrap text-sm text-gray-500">
          ${getCurrentDateTime()}
        </td>
        <td class="py-3 px-4 whitespace-nowrap text-sm font-medium">
          <div class="flex space-x-2">
            <button class="text-indigo-600 hover:text-indigo-900 edit-user" data-id="${newUserId}">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
              </svg>
            </button>
            <button class="text-red-600 hover:text-red-900 delete-user" data-id="${newUserId}">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
            </button>
          </div>
        </td>
      `;
      
      tbody.appendChild(newRow);
      
      // Add event listeners to the new buttons
      const editButton = newRow.querySelector('.edit-user');
      const deleteButton = newRow.querySelector('.delete-user');
      
      editButton.addEventListener('click', function() {
        const userId = this.getAttribute('data-id');
        currentUserId = userId;
        
        const row = this.closest('tr');
        const fullName = row.querySelector('.text-sm.font-medium.text-gray-900').textContent;
        const nameParts = fullName.split(' ');
        const firstName = nameParts[0];
        const lastName = nameParts.slice(1).join(' ');
        const email = row.querySelector('.text-sm.text-gray-900').textContent;
        const role = row.querySelector('.rounded-full').textContent.toLowerCase();
        const status = row.querySelector('td:nth-child(4) .rounded-full').textContent.toLowerCase();
        
        userModalTitle.textContent = 'Edit User';
        document.getElementById('userId').value = userId;
        document.getElementById('userFirstName').value = firstName;
        document.getElementById('userLastName').value = lastName;
        document.getElementById('userEmail').value = email;
        document.getElementById('userRole').value = role;
        document.getElementById('userStatus').value = status;
        document.getElementById('userPassword').required = false;
        
        userModal.classList.remove('hidden');
        userModal.classList.add('flex');
      });
      
      deleteButton.addEventListener('click', function() {
        const userId = this.getAttribute('data-id');
        currentUserId = userId;
        
        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
      });
      
      // Update the pagination info
      updatePaginationInfo();
    }
    
    // Close the modal
    closeUserModalFunction();
  });
  
  // Search functionality
  document.getElementById('searchUser').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
      const name = row.querySelector('.text-sm.font-medium.text-gray-900').textContent.toLowerCase();
      const email = row.querySelector('.text-sm.text-gray-900').textContent.toLowerCase();
      
      if (name.includes(searchTerm) || email.includes(searchTerm)) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
    
    updatePaginationInfo();
  });
  
  // Filter by role
  document.getElementById('roleFilter').addEventListener('change', function() {
    filterUsers();
  });
  
  // Filter by status
  document.getElementById('statusFilter').addEventListener('change', function() {
    filterUsers();
  });
  
  function filterUsers() {
    const roleFilter = document.getElementById('roleFilter').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
      const role = row.querySelector('td:nth-child(3) .rounded-full').textContent.toLowerCase();
      const status = row.querySelector('td:nth-child(4) .rounded-full').textContent.toLowerCase();
      
      const roleMatch = !roleFilter || roleFilter === 'all departments' || role === roleFilter;
      const statusMatch = !statusFilter || status === statusFilter;
      
      if (roleMatch && statusMatch) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
    
    updatePaginationInfo();
  }
  
  // Helper functions
  function getRoleBadgeClass(role) {
    switch (role.toLowerCase()) {
      case 'admin':
        return 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800';
      case 'staff':
        return 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800';
      case 'faculty':
        return 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800';
      case 'student':
        return 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800';
      default:
        return 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800';
    }
  }
  
  function getStatusBadgeClass(status) {
    return status === 'active'
      ? 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800'
      : 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800';
  }
  
  function getCurrentDateTime() {
    const now = new Date();
    const date = now.toLocaleDateString('en-US', { year: 'numeric', month: '2-digit', day: '2-digit' });
    const time = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
    return `${date.replace(/\//g, '-')} ${time}`;
  }
  
  function updatePaginationInfo() {
    const visibleRows = document.querySelectorAll('tbody tr:not([style*="display: none"])');
    const totalRows = visibleRows.length;
    
    document.querySelector('.text-sm.text-gray-700').innerHTML = `
      Showing <span class="font-medium">1</span> to <span class="font-medium">${totalRows}</span> of <span class="font-medium">${totalRows}</span> users
    `;
  }
});