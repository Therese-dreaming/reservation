document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const addInquirerBtn = document.getElementById('addInquirerBtn');
    const inquirerModal = document.getElementById('inquirerModal');
    const closeInquirerModalBtn = document.getElementById('closeInquirerModalBtn');
    const closeInquirerModal = document.getElementById('closeInquirerModal');
    const inquirerForm = document.getElementById('inquirerForm');
    const inquirerModalTitle = document.getElementById('inquirerModalTitle');
    const saveInquirerBtn = document.getElementById('saveInquirer');
    const deleteModal = document.getElementById('deleteModal');
    const cancelDeleteBtn = document.getElementById('cancelDelete');
    const confirmDeleteBtn = document.getElementById('confirmDelete');
    const searchInquirerInput = document.getElementById('searchInquirer');
    const roleFilterSelect = document.getElementById('roleFilter');
    const statusFilterSelect = document.getElementById('statusFilter');
    
    let currentInquirerId = null;
    
    // Show Add Inquirer Modal
    if (addInquirerBtn) {
        addInquirerBtn.addEventListener('click', function() {
            inquirerModalTitle.textContent = 'Add New Inquirer';
            inquirerForm.reset();
            document.getElementById('inquirerId').value = '';
            document.getElementById('inquirerPassword').required = true;
            inquirerModal.classList.remove('hidden');
            inquirerModal.classList.add('flex');
        });
    }
    
    // Close Inquirer Modal
    function closeModal() {
        inquirerModal.classList.add('hidden');
        inquirerModal.classList.remove('flex');
        if (deleteModal) {
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');
        }
    }
    
    if (closeInquirerModalBtn) {
        closeInquirerModalBtn.addEventListener('click', closeModal);
    }
    
    if (closeInquirerModal) {
        closeInquirerModal.addEventListener('click', closeModal);
    }
    
    // Save Inquirer (Create or Update)
    if (saveInquirerBtn) {
        saveInquirerBtn.addEventListener('click', function() {
            if (!inquirerForm.checkValidity()) {
                inquirerForm.reportValidity();
                return;
            }
            
            // Disable the save button to prevent multiple submissions
            saveInquirerBtn.disabled = true;
            saveInquirerBtn.textContent = 'Saving...';
            
            const inquirerId = document.getElementById('inquirerId').value;
            const firstName = document.getElementById('inquirerFirstName').value;
            const lastName = document.getElementById('inquirerLastName').value;
            const email = document.getElementById('inquirerEmail').value;
            const password = document.getElementById('inquirerPassword').value;
            const role = document.getElementById('inquirerRole').value;
            const status = document.getElementById('inquirerStatus').value;
            
            const inquirerData = {
                first_name: firstName,
                last_name: lastName,
                email: email,
                role: role,
                status: status
            };
            
            if (password) {
                inquirerData.password = password;
            }
            
            const url = inquirerId ? `/inquirers/${inquirerId}` : '/inquirers';
            const method = inquirerId ? 'PUT' : 'POST';
            
            // CSRF token
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(inquirerData)
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || 'An error occurred');
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert('Inquirer saved successfully!');
                    closeModal();
                    // Reload the page to show updated data
                    window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                    // Re-enable the save button
                    saveInquirerBtn.disabled = false;
                    saveInquirerBtn.textContent = 'Save Inquirer';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while saving the inquirer: ' + error.message);
                // Re-enable the save button
                saveInquirerBtn.disabled = false;
                saveInquirerBtn.textContent = 'Save Inquirer';
            });
        });
    }
    
    // Edit Inquirer
    document.addEventListener('click', function(e) {
        if (e.target.closest('.edit-inquirer')) {
            const inquirerId = e.target.closest('.edit-inquirer').dataset.id;
            currentInquirerId = inquirerId;
            
            fetch(`/inquirers/${inquirerId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to fetch inquirer data');
                    }
                    return response.json();
                })
                .then(inquirer => {
                    inquirerModalTitle.textContent = 'Edit Inquirer';
                    document.getElementById('inquirerId').value = inquirer.id;
                    document.getElementById('inquirerFirstName').value = inquirer.first_name;
                    document.getElementById('inquirerLastName').value = inquirer.last_name;
                    document.getElementById('inquirerEmail').value = inquirer.email;
                    document.getElementById('inquirerPassword').value = '';
                    document.getElementById('inquirerPassword').required = false;
                    document.getElementById('inquirerRole').value = inquirer.role;
                    document.getElementById('inquirerStatus').value = inquirer.status;
                    
                    inquirerModal.classList.remove('hidden');
                    inquirerModal.classList.add('flex');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while fetching inquirer data: ' + error.message);
                });
        }
    });
    
    // Delete Inquirer
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-inquirer')) {
            const inquirerId = e.target.closest('.delete-inquirer').dataset.id;
            currentInquirerId = inquirerId;
            
            if (deleteModal) {
                deleteModal.classList.remove('hidden');
                deleteModal.classList.add('flex');
            }
        }
    });
    
    // Cancel Delete
    if (cancelDeleteBtn) {
        cancelDeleteBtn.addEventListener('click', closeModal);
    }
    
    // Confirm Delete
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function() {
            if (!currentInquirerId) return;
            
            // Disable the delete button to prevent multiple submissions
            confirmDeleteBtn.disabled = true;
            confirmDeleteBtn.textContent = 'Deleting...';
            
            // CSRF token
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch(`/inquirers/${currentInquirerId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || 'An error occurred');
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert('Inquirer deleted successfully!');
                    closeModal();
                    // Reload the page to show updated data
                    window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                    // Re-enable the delete button
                    confirmDeleteBtn.disabled = false;
                    confirmDeleteBtn.textContent = 'Delete Inquirer';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while deleting the inquirer: ' + error.message);
                // Re-enable the delete button
                confirmDeleteBtn.disabled = false;
                confirmDeleteBtn.textContent = 'Delete Inquirer';
            });
        });
    }
    
    // Search and Filter functionality
    function filterInquirers() {
        const searchTerm = searchInquirerInput ? searchInquirerInput.value.toLowerCase() : '';
        const roleFilter = roleFilterSelect ? roleFilterSelect.value : 'All Departments';
        const statusFilter = statusFilterSelect ? statusFilterSelect.value : '';
        
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const nameCell = row.querySelector('td:nth-child(1)');
            const emailCell = row.querySelector('td:nth-child(2)');
            const roleCell = row.querySelector('td:nth-child(3)');
            const statusCell = row.querySelector('td:nth-child(4)');
            
            if (!nameCell || !emailCell || !roleCell || !statusCell) return;
            
            const name = nameCell.textContent.toLowerCase();
            const email = emailCell.textContent.toLowerCase();
            const role = roleCell.textContent.toLowerCase();
            const status = statusCell.textContent.toLowerCase();
            
            const matchesSearch = name.includes(searchTerm) || email.includes(searchTerm);
            const matchesRole = roleFilter === 'All Departments' || role.includes(roleFilter.toLowerCase());
            const matchesStatus = statusFilter === '' || status.includes(statusFilter.toLowerCase());
            
            if (matchesSearch && matchesRole && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    if (searchInquirerInput) {
        searchInquirerInput.addEventListener('input', filterInquirers);
    }
    
    if (roleFilterSelect) {
        roleFilterSelect.addEventListener('change', filterInquirers);
    }
    
    if (statusFilterSelect) {
        statusFilterSelect.addEventListener('change', filterInquirers);
    }
});