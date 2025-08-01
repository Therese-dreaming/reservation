document.addEventListener('DOMContentLoaded', function() {
  // Request Status Chart
  var statusCtx = document.getElementById('requestStatusChart').getContext('2d');
  var statusChart = new Chart(statusCtx, {
    type: 'doughnut',
    data: {
      labels: ['Approved', 'Pending', 'Rejected'],
      datasets: [{
        data: [15, 7, 2],
        backgroundColor: [
          'rgba(34, 197, 94, 0.7)',
          'rgba(234, 179, 8, 0.7)',
          'rgba(239, 68, 68, 0.7)'
        ],
        borderColor: [
          'rgba(34, 197, 94, 1)',
          'rgba(234, 179, 8, 1)',
          'rgba(239, 68, 68, 1)'
        ],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom'
        }
      }
    }
  });

  // Action buttons for requests
  document.addEventListener('DOMContentLoaded', function() {
    // View details button
    document.querySelectorAll('.view-details').forEach(button => {
      button.addEventListener('click', function() {
        const requestId = this.getAttribute('data-request-id');
        // Fetch request details and show in modal
        fetch(`/venue/reservation/${requestId}`)
          .then(response => response.json())
          .then(data => {
            // Show details in a modal
            showRequestDetailsModal(data);
          })
          .catch(error => {
            console.error('Error fetching reservation details:', error);
            alert('Failed to load reservation details. Please try again.');
          });
      });
    });

    // Approve request button
    document.querySelectorAll('.approve-request').forEach(button => {
      button.addEventListener('click', function() {
        const requestId = this.getAttribute('data-request-id');
        if (confirm('Are you sure you want to approve this reservation?')) {
          updateReservationStatus(requestId, 'approved');
        }
      });
    });

    // Reject request button
    document.querySelectorAll('.reject-request').forEach(button => {
      button.addEventListener('click', function() {
        const requestId = this.getAttribute('data-request-id');
        if (confirm('Are you sure you want to reject this reservation? This action cannot be undone.')) {
          updateReservationStatus(requestId, 'rejected');
        }
      });
    });

    // Function to update reservation status
    function updateReservationStatus(id, status) {
      fetch(`/venue/reservation/${id}/status`, {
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
          alert(`Reservation ${status} successfully`);
          location.reload();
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
    function showRequestDetailsModal(requestData) {
      // Create modal if it doesn't exist
      let modal = document.getElementById('requestDetailsModal');
      if (!modal) {
        modal = document.createElement('div');
        modal.id = 'requestDetailsModal';
        modal.className = 'fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50 hidden';
        modal.innerHTML = `
          <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-2xl">
            <div class="flex justify-between items-center mb-4">
              <h3 class="text-lg font-semibold text-gray-900">Request Details</h3>
              <button id="closeRequestModal" class="text-gray-400 hover:text-gray-500">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
            <div id="requestDetailsContent" class="mt-4"></div>
            <div class="mt-6 flex justify-end">
              <button id="closeRequestBtn" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Close</button>
            </div>
          </div>
        `;
        document.body.appendChild(modal);

        // Add event listeners to close modal
        document.getElementById('closeRequestModal').addEventListener('click', () => {
          modal.classList.add('hidden');
        });
        document.getElementById('closeRequestBtn').addEventListener('click', () => {
          modal.classList.add('hidden');
        });
        modal.addEventListener('click', (e) => {
          if (e.target === modal) {
            modal.classList.add('hidden');
          }
        });
      }

      // Populate modal with request data
      const content = document.getElementById('requestDetailsContent');
      content.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <p class="text-sm font-medium text-gray-500">Title</p>
            <p class="text-sm text-gray-900">${requestData.title || 'N/A'}</p>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500">Status</p>
            <p class="text-sm text-gray-900">${requestData.status || 'Pending'}</p>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500">Venue</p>
            <p class="text-sm text-gray-900">${requestData.venue ? requestData.venue.name : 'N/A'}</p>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500">Requested By</p>
            <p class="text-sm text-gray-900">${requestData.user ? requestData.user.name : 'Unknown'}</p>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500">Start Time</p>
            <p class="text-sm text-gray-900">${new Date(requestData.start_time).toLocaleString()}</p>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500">End Time</p>
            <p class="text-sm text-gray-900">${new Date(requestData.end_time).toLocaleString()}</p>
          </div>
          <div class="col-span-2">
            <p class="text-sm font-medium text-gray-500">Purpose</p>
            <p class="text-sm text-gray-900">${requestData.purpose || 'No purpose specified'}</p>
          </div>
          <div class="col-span-2">
            <p class="text-sm font-medium text-gray-500">Capacity</p>
            <p class="text-sm text-gray-900">${requestData.capacity || 'Not specified'}</p>
          </div>
        </div>
      `;

      // Show modal
      modal.classList.remove('hidden');
    }
  });
});

// Edit request button
document.querySelectorAll('.edit-request').forEach(button => {
  button.addEventListener('click', function() {
    const requestId = this.getAttribute('data-request-id');
    // Redirect to edit page or show edit modal
    window.location.href = `/venue/request/${requestId}/edit`;
  });
});

// Delete request button
document.querySelectorAll('.delete-request').forEach(button => {
  button.addEventListener('click', function() {
    const requestId = this.getAttribute('data-request-id');
    if (confirm('Are you sure you want to delete this request? This action cannot be undone.')) {
      // Send delete request
      fetch(`/venue/request/${requestId}`, {
        method: 'DELETE',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Remove row from table or refresh page
          alert('Request deleted successfully');
          location.reload();
        } else {
          alert('Failed to delete request: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Error deleting request:', error);
        alert('An error occurred while deleting the request. Please try again.');
      });
    }
  });
});

// Function to show request details in a modal
function showRequestDetailsModal(requestData) {
  // Create modal if it doesn't exist
  let modal = document.getElementById('requestDetailsModal');
  if (!modal) {
    modal = document.createElement('div');
    modal.id = 'requestDetailsModal';
    modal.className = 'fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50 hidden';
    modal.innerHTML = `
      <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-2xl">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-lg font-semibold text-gray-900">Request Details</h3>
          <button id="closeRequestModal" class="text-gray-400 hover:text-gray-500">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
        <div id="requestDetailsContent" class="mt-4"></div>
        <div class="mt-6 flex justify-end">
          <button id="closeRequestBtn" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Close</button>
        </div>
      </div>
    `;
    document.body.appendChild(modal);

    // Add event listeners to close modal
    document.getElementById('closeRequestModal').addEventListener('click', () => {
      modal.classList.add('hidden');
    });
    document.getElementById('closeRequestBtn').addEventListener('click', () => {
      modal.classList.add('hidden');
    });
    modal.addEventListener('click', (e) => {
      if (e.target === modal) {
        modal.classList.add('hidden');
      }
    });
  }

  // Populate modal with request data
  const content = document.getElementById('requestDetailsContent');
  content.innerHTML = `
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <p class="text-sm font-medium text-gray-500">Title</p>
        <p class="text-sm text-gray-900">${requestData.title}</p>
      </div>
      <div>
        <p class="text-sm font-medium text-gray-500">Status</p>
        <p class="text-sm text-gray-900">${requestData.status}</p>
      </div>
      <div>
        <p class="text-sm font-medium text-gray-500">Venue</p>
        <p class="text-sm text-gray-900">${requestData.venue ? requestData.venue.name : 'N/A'}</p>
      </div>
      <div>
        <p class="text-sm font-medium text-gray-500">Requested By</p>
        <p class="text-sm text-gray-900">${requestData.user ? requestData.user.name : 'Unknown'}</p>
      </div>
      <div>
        <p class="text-sm font-medium text-gray-500">Start Time</p>
        <p class="text-sm text-gray-900">${new Date(requestData.start_time).toLocaleString()}</p>
      </div>
      <div>
        <p class="text-sm font-medium text-gray-500">End Time</p>
        <p class="text-sm text-gray-900">${new Date(requestData.end_time).toLocaleString()}</p>
      </div>
      <div class="col-span-2">
        <p class="text-sm font-medium text-gray-500">Purpose</p>
        <p class="text-sm text-gray-900">${requestData.purpose}</p>
      </div>
    </div>
  `;

  // Show modal
  modal.classList.remove('hidden');
}