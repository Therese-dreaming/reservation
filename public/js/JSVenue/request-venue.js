document.addEventListener('DOMContentLoaded', function() {
    // Modal functionality
    const modal = document.getElementById('requesterDetailsModal');
    const closeModal = document.getElementById('closeModal');
    const viewDetailsButtons = document.querySelectorAll('.view-details');
    
    // Open modal when "View Details" is clicked
    viewDetailsButtons.forEach(button => {
        button.addEventListener('click', function() {
            const requesterId = this.getAttribute('data-requester-id');
            fetchRequesterDetails(requesterId);
            modal.classList.remove('hidden');
        });
    });
    
    // Close modal when X is clicked
    closeModal.addEventListener('click', function() {
        modal.classList.add('hidden');
    });
    
    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.classList.add('hidden');
        }
    });
    
    // Status change functionality
    const statusSelects = document.querySelectorAll('.status-select');
    statusSelects.forEach(select => {
        select.addEventListener('change', function() {
            const requestId = this.getAttribute('data-request-id');
            const newStatus = this.value;
            updateRequestStatus(requestId, newStatus);
        });
    });
    
    // Search and filter functionality
    const searchInput = document.getElementById('searchInput');
    const departmentFilter = document.getElementById('departmentFilter');
    const statusFilter = document.getElementById('statusFilter');
    const filterButton = document.getElementById('filterButton');
    
    filterButton.addEventListener('click', function() {
        filterRequests();
    });
    
    // Function to fetch requester details
    function fetchRequesterDetails(requesterId) {
        fetch(`/api/requester/${requesterId}`)
            .then(response => response.json())
            .then(data => {
                // Update modal with requester details
                document.getElementById('requesterName').textContent = data.user.name || 'Requester Details';
                document.getElementById('requesterEmail').textContent = data.user.email || 'No email';
                document.getElementById('requesterDepartment').textContent = data.user.department || 'Not specified';
                document.getElementById('requesterImage').src = `https://ui-avatars.com/api/?name=${data.user.name || 'User'}&background=random`;
                
                // Update stats
                document.getElementById('requesterTotalRequests').textContent = data.stats.total;
                document.getElementById('requesterApproved').textContent = data.stats.approved;
                document.getElementById('requesterRejected').textContent = data.stats.rejected;
                
                // Populate requests list
                const requestsList = document.getElementById('requestsList');
                requestsList.innerHTML = '';
                
                data.requests.forEach(request => {
                    const row = document.createElement('tr');
                    
                    // Format date
                    const date = new Date(request.start_time);
                    const formattedDate = date.toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric'
                    });
                    
                    // Status class
                    let statusClass = '';
                    if (request.status === 'approved') {
                        statusClass = 'bg-green-100 text-green-800';
                    } else if (request.status === 'rejected') {
                        statusClass = 'bg-red-100 text-red-800';
                    } else {
                        statusClass = 'bg-yellow-100 text-yellow-800';
                    }
                    
                    row.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${request.id}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${request.purpose || 'Not specified'}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formattedDate}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${request.venue ? request.venue.name : 'Unknown'}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusClass}">
                                ${request.status ? request.status.charAt(0).toUpperCase() + request.status.slice(1) : 'Pending'}
                            </span>
                        </td>
                    `;
                    
                    requestsList.appendChild(row);
                });
            })
            .catch(error => {
                console.error('Error fetching requester details:', error);
            });
    }
    
    // Function to update request status
    function updateRequestStatus(requestId, status) {
        fetch(`/api/iosa/reservations/${requestId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // You could add a notification here
                console.log('Status updated successfully');
            }
        })
        .catch(error => {
            console.error('Error updating status:', error);
        });
    }
    
    // Function to filter requests
    function filterRequests() {
        const searchTerm = searchInput.value.toLowerCase();
        const department = departmentFilter.value;
        const status = statusFilter.value;
        
        const rows = document.querySelectorAll('#requestsTableBody tr');
        
        rows.forEach(row => {
            const requesterName = row.querySelector('td:first-child .text-sm.font-medium').textContent.toLowerCase();
            const requesterEmail = row.querySelector('td:first-child .text-sm.text-gray-500').textContent.toLowerCase();
            const rowStatus = row.querySelector('td:nth-child(5) span').textContent.toLowerCase();
            
            // Department filtering would require additional data in the table
            
            const matchesSearch = requesterName.includes(searchTerm) || requesterEmail.includes(searchTerm);
            const matchesStatus = status === '' || rowStatus === status.toLowerCase();
            
            if (matchesSearch && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
});