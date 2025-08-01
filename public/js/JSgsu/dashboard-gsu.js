document.addEventListener('DOMContentLoaded', function() {
    // Set current date
    const now = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const currentDateElement = document.getElementById('currentDate');
    if (currentDateElement) {
        currentDateElement.textContent = now.toLocaleDateString('en-US', options);
    }
    
    // Modal functionality
    const modal = document.getElementById('requestDetailsModal');
    const closeModalBtn = document.getElementById('closeModal');
    const viewDetailsBtns = document.querySelectorAll('button.view-details');
    const modalContent = document.getElementById('modalContent');
    
    // View details button
    if (viewDetailsBtns.length > 0) {
        viewDetailsBtns.forEach(button => {
            button.addEventListener('click', function() {
                const requestId = this.getAttribute('data-request-id');
                // Fetch request details and show in modal
                fetch(`/api/reservations/${requestId}`)
                    .then(response => response.json())
                    .then(data => {
                        showRequestDetailsModal(data);
                    })
                    .catch(error => {
                        console.error('Error fetching request details:', error);
                        alert('Failed to load request details. Please try again.');
                    });
            });
        });
    }
    
    // Approve request button
    const approveButtons = document.querySelectorAll('.approve-request');
    if (approveButtons.length > 0) {
        approveButtons.forEach(button => {
            button.addEventListener('click', function() {
                const requestId = this.getAttribute('data-request-id');
                if (confirm('Are you sure you want to approve this reservation?')) {
                    updateReservationStatus(requestId, 'approved');
                }
            });
        });
    }
    
    // Reject request button
    const rejectButtons = document.querySelectorAll('.reject-request');
    if (rejectButtons.length > 0) {
        rejectButtons.forEach(button => {
            button.addEventListener('click', function() {
                const requestId = this.getAttribute('data-request-id');
                if (confirm('Are you sure you want to reject this reservation?')) {
                    updateReservationStatus(requestId, 'rejected');
                }
            });
        });
    }
    
    // Close modal
    if (closeModalBtn && modal) {
        closeModalBtn.addEventListener('click', function() {
            modal.classList.add('hidden');
        });
        
        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target === modal) {
                modal.classList.add('hidden');
            }
        });
    }
    
    // Function to update reservation status
    function updateReservationStatus(id, status) {
        fetch(`/api/reservations/${id}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`Reservation ${status} successfully!`);
                location.reload(); // Refresh the page to show updated data
            } else {
                alert('Failed to update reservation status: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error updating reservation status:', error);
            alert('An error occurred while updating the reservation status. Please try again.');
        });
    }
    
    // Function to show request details in a modal
    function showRequestDetailsModal(reservation) {
        if (!modal || !modalContent) return;
        
        // Format dates
        const startDate = new Date(reservation.start_time);
        const endDate = new Date(reservation.end_time);
        const formattedStartDate = startDate.toLocaleDateString('en-US', { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        });
        const formattedStartTime = startDate.toLocaleTimeString('en-US', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
        const formattedEndTime = endDate.toLocaleTimeString('en-US', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
        
        // Parse equipment if it's a string
        let equipmentList = reservation.equipment;
        if (typeof equipmentList === 'string') {
            try {
                equipmentList = JSON.parse(equipmentList);
            } catch (e) {
                equipmentList = [equipmentList];
            }
        }
        
        // If equipment is null or undefined, set to empty array
        if (!equipmentList) {
            equipmentList = [];
        }
        
        // Build modal content
        modalContent.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <h4 class="font-semibold text-gray-700">Event Details</h4>
                    <div class="mt-2 space-y-2">
                        <p><span class="font-medium">Title:</span> ${reservation.title}</p>
                        <p><span class="font-medium">Purpose:</span> ${reservation.purpose}</p>
                        <p><span class="font-medium">Date:</span> ${formattedStartDate}</p>
                        <p><span class="font-medium">Time:</span> ${formattedStartTime} - ${formattedEndTime}</p>
                        <p><span class="font-medium">Status:</span> 
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                            ${reservation.status === 'approved' ? 'bg-green-100 text-green-800' : 
                              reservation.status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                              'bg-red-100 text-red-800'}">
                                ${reservation.status.charAt(0).toUpperCase() + reservation.status.slice(1)}
                            </span>
                        </p>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-700">Venue Information</h4>
                    <div class="mt-2 space-y-2">
                        <p><span class="font-medium">Venue:</span> ${reservation.venue ? reservation.venue.name : 'Unknown'}</p>
                        <p><span class="font-medium">Capacity:</span> ${reservation.capacity}</p>
                        <p><span class="font-medium">Requester:</span> ${reservation.user ? reservation.user.name : 'Unknown'}</p>
                        <p><span class="font-medium">Equipment:</span></p>
                        <ul class="list-disc pl-5 text-sm">
                            ${Array.isArray(equipmentList) && equipmentList.length > 0 ? 
                                equipmentList.map(item => `<li>${item}</li>`).join('') : 
                                '<li>No equipment requested</li>'}
                        </ul>
                    </div>
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                ${reservation.status === 'pending' ? `
                <button class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 approve-modal" data-id="${reservation.id}">
                    Approve
                </button>
                <button class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 reject-modal" data-id="${reservation.id}">
                    Reject
                </button>
                ` : ''}
            </div>
        `;
        
        // Show modal
        modal.classList.remove('hidden');
        
        // Add event listeners to modal buttons
        const approveModalBtn = modalContent.querySelector('.approve-modal');
        const rejectModalBtn = modalContent.querySelector('.reject-modal');
        
        if (approveModalBtn) {
            approveModalBtn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                updateReservationStatus(id, 'approved');
            });
        }
        
        if (rejectModalBtn) {
            rejectModalBtn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                updateReservationStatus(id, 'rejected');
            });
        }
    }
});