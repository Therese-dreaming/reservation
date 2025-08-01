const reservations = [
    {
      id: 1,
      eventName: "Department Meeting",
      venue: "Conference Room A",
      dateRequested: "May 10, 2023 (10:30 AM)",
      eventDate: "May 15, 2023",
      startTime: "2:00 PM",
      endTime: "4:00 PM",
      purpose: "Monthly department meeting to discuss ongoing projects and upcoming deadlines",
      attendees: "All department staff (15 people)",
      equipment: "Projector, Whiteboard, Video conferencing system",
      status: "Approved",
      approvedBy: "John Smith",
      approvalDate: "May 11, 2023",
      comments: "Room setup will be classroom style"
    },
    {
      id: 2,
      eventName: "Faculty Training",
      venue: "Training Room B",
      dateRequested: "April 25, 2023 (9:15 AM)",
      eventDate: "May 5, 2023",
      startTime: "9:00 AM",
      endTime: "5:00 PM",
      purpose: "Training session on new learning management system",
      attendees: "Faculty members (25 people)",
      equipment: "Computers, Projector, Audio system",
      status: "Rejected",
      approvedBy: "Maria Garcia",
      approvalDate: "April 27, 2023",
      comments: "Rejected due to venue already booked for maintenance"
    },
    {
      id: 3,
      eventName: "Student Orientation",
      venue: "Auditorium",
      dateRequested: "March 15, 2023 (2:45 PM)",
      eventDate: "April 1, 2023",
      startTime: "8:00 AM",
      endTime: "12:00 PM",
      purpose: "Orientation for new students",
      attendees: "New students and faculty advisors (150 people)",
      equipment: "Microphones, Projector, Sound system",
      status: "Approved",
      approvedBy: "Robert Johnson",
      approvalDate: "March 18, 2023",
      comments: "Please ensure all AV equipment is tested the day before"
    },
    {
      id: 4,
      eventName: "Research Presentation",
      venue: "Seminar Room 2",
      dateRequested: "February 28, 2023 (11:20 AM)",
      eventDate: "March 10, 2023",
      startTime: "1:00 PM",
      endTime: "3:30 PM",
      purpose: "Presentation of research findings to department",
      attendees: "Research team and department heads (12 people)",
      equipment: "Projector, Laptop connections",
      status: "Approved",
      approvedBy: "N/A",
      approvalDate: "N/A",
      comments: "Approved by requester on March 5, 2023"
    }
  ];

  document.addEventListener('DOMContentLoaded', function() {
      // Modal functionality
      setupModalFunctionality();
  });

  function setupModalFunctionality() {
      const modal = document.getElementById('reservationDetailsModal');
      const minimizedBar = document.getElementById('minimizedBar');
      
      // Close modal when clicking the close button
      document.querySelectorAll('[onclick="closeModal()"]').forEach(button => {
          button.addEventListener('click', function() {
              closeModal();
          });
      });
      
      // Close modal when clicking outside
      window.addEventListener('click', function(e) {
          if (e.target === modal) {
              closeModal();
          }
      });
  }

  // Functions for the reservation history page

  // Function to view reservation details
  function viewDetails(reservationId) {
      // Show the modal with animation
      const modal = document.getElementById('reservationDetailsModal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      
      // Add entrance animation
      const container = document.getElementById('modalContainer');
      container.classList.add('animate-fadeIn');
      
      // Fetch reservation details via AJAX
      const url = `/user/reservation/${reservationId}/details`;
      console.log('Fetching from URL:', url);
      
      fetch(url)
          .then(response => {
              console.log('Response status:', response.status);
              console.log('Response headers:', response.headers);
              return response.json();
          })
          .then(data => {
              console.log('Reservation details received:', data);
              
              // Check if the response was successful
              if (!data.success) {
                  throw new Error(data.message || 'Failed to load reservation details');
              }
              // Get status color classes
              let statusBgClass = 'bg-yellow-100 border-yellow-200 text-yellow-800';
              let statusIconColor = 'text-yellow-500';
              
              if (data.status === 'approved') {
                  statusBgClass = 'bg-green-100 border-green-200 text-green-800';
                  statusIconColor = 'text-green-500';
              } else if (data.status === 'rejected') {
                  statusBgClass = 'bg-red-100 border-red-200 text-red-800';
                  statusIconColor = 'text-red-500';
              }
              
              // Populate the modal with reservation details
              let detailsHtml = `
                  <div class="p-4">
                      <!-- Header with Title and Status -->
                      <div class="bg-blue-50 rounded-lg p-5 mb-6">
                          <div class="flex justify-between items-start">
                              <div>
                                  <h3 class="text-xl font-bold text-gray-800">${data.title || 'Untitled Event'}</h3>
                                  <div class="flex items-center text-blue-700 mt-2">
                                      <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                      </svg>
                                      ${data.venue_details && data.venue_details.name ? data.venue_details.name : 'Unknown Venue'}
                                  </div>
                              </div>
                              <div class="${statusBgClass} px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                  <span class="${statusIconColor} mr-1">
                                      ${data.status === 'approved' ? 
                                          '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>' : 
                                          data.status === 'rejected' ? 
                                          '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>' : 
                                          '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'}
                                  </span>
                                  ${data.status ? (data.status.charAt(0).toUpperCase() + data.status.slice(1)) : 'Unknown'}
                              </div>
                          </div>
                      </div>
                      
                      <!-- Main Content Grid -->
                      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                          <!-- Left Column -->
                          <div>
                              <!-- Date & Time Section -->
                              <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
                                  <h4 class="font-medium text-gray-700 mb-3">Date & Time</h4>
                                  <div class="flex items-center mb-3">
                                      <svg class="h-5 w-5 text-gray-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                      </svg>
                                      <span>${data.formatted_date || 'Date not available'}</span>
                                  </div>
                                  <div class="flex items-center mb-2">
                                      <svg class="h-5 w-5 text-gray-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                      </svg>
                                      <span>${data.formatted_start_time || 'Start time not available'} - ${data.formatted_end_time || 'End time not available'}</span>
                                  </div>
                                  <div class="text-sm text-gray-500">
                                      Duration: ${data.duration || 'Duration not available'}
                                  </div>
                              </div>
                              
                              <!-- Requester Information -->
                              <div class="bg-purple-50 rounded-lg p-4 border border-purple-100">
                                  <h4 class="font-medium text-purple-700 mb-3">Requester Information</h4>
                                  <div class="space-y-2">
                                      <p class="text-gray-700"><span class="font-medium">Name:</span> ${data.user ? data.user.name : 'Unknown'}</p>
                                      <p class="text-gray-700"><span class="font-medium">Email:</span> ${data.user ? data.user.email : 'Unknown'}</p>
                                      <p class="text-gray-700"><span class="font-medium">Role:</span> ${data.user ? data.user.role : 'Unknown'}</p>
                                      ${data.user && data.user.department ? `<p class="text-gray-700"><span class="font-medium">Department:</span> ${data.user.department}</p>` : ''}
                                  </div>
                              </div>
                          </div>
                          
                          <!-- Right Column -->
                          <div>
                              <!-- Purpose -->
                              <div class="bg-green-50 rounded-lg p-4 border border-green-100 mb-6">
                                  <h4 class="font-medium text-green-700 mb-3">Purpose</h4>
                                  <p class="text-gray-700">${data.purpose || 'No purpose provided'}</p>
                              </div>
                              
                              <!-- Capacity & Equipment -->
                              <div class="bg-orange-50 rounded-lg p-4 border border-orange-100 mb-4">
                                  <h4 class="font-medium text-orange-700 mb-3">Event Details</h4>
                                  <div class="space-y-2">
                                      <p class="text-gray-700"><span class="font-medium">Expected Attendees:</span> ${data.capacity || 'Not specified'}</p>
                                      <p class="text-gray-700"><span class="font-medium">Requested Date:</span> ${data.formatted_created_at || 'Date not available'}</p>
                                  </div>
                              </div>
                              
                              <!-- Equipment -->
                              <div class="bg-gray-50 rounded-lg p-4 shadow-sm mb-4">
                                  <h4 class="font-medium text-gray-700 mb-3">Equipment Requested</h4>
                                  ${data.equipment_list && data.equipment_list.length > 0 ? 
                                      '<ul class="list-disc list-inside text-gray-700">' + 
                                      data.equipment_list.map(item => `<li>${item}</li>`).join('') + 
                                      '</ul>' : 
                                      '<p class="text-gray-700">No equipment requested</p>'
                                  }
                              </div>
                              
                              <!-- Files -->
                              <div class="bg-blue-50 rounded-lg p-4 shadow-sm">
                                  <h4 class="font-medium text-blue-700 mb-3">Attached Files</h4>
                                  ${data.files_list && data.files_list.length > 0 ? 
                                      '<ul class="list-disc list-inside text-gray-700">' + 
                                      data.files_list.map(file => `<li><a href="${file.download_url}" class="text-blue-600 hover:text-blue-800 underline" target="_blank">${file.name}</a> (${(file.size / 1024).toFixed(1)} KB)</li>`).join('') + 
                                      '</ul>' : 
                                      '<p class="text-gray-700">No files attached</p>'
                                  }
                              </div>
                          </div>
                      </div>
                      
                      ${data.status === 'rejected' ? `
                      <!-- Rejection Reason -->
                      <div class="bg-red-50 rounded-lg p-4 border border-red-100 mt-6">
                          <h4 class="font-medium text-red-700 mb-2">Rejection Reason</h4>
                          <p class="text-red-700">${data.rejection_reason || 'No reason provided'}</p>
                      </div>
                      ` : ''}
                  </div>
              `;
              
              document.getElementById('reservationDetails').innerHTML = detailsHtml;
          })
          .catch(error => {
              console.error('Error fetching reservation details:', error);
              document.getElementById('reservationDetails').innerHTML = `
                  <div class="p-5 bg-red-50 text-red-700 rounded-xl border border-red-100 flex items-center">
                      <svg class="h-6 w-6 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                      </svg>
                      <span>Error loading reservation details: ${error.message}</span>
                  </div>
              `;
          });
  }

  // Function to close the modal
  function closeModal() {
      document.getElementById('reservationDetailsModal').classList.add('hidden');
      document.getElementById('reservationDetailsModal').classList.remove('flex');
  }

  // Function to minimize the modal
  function minimizeModal() {
      document.getElementById('modalContainer').classList.add('hidden');
      document.getElementById('minimizedBar').classList.remove('hidden');
  }

  // Function to maximize the modal
  function maximizeModal() {
      document.getElementById('modalContainer').classList.remove('hidden');
      document.getElementById('minimizedBar').classList.add('hidden');
  }

  // Helper function to format date
  function formatDate(dateString) {
      const date = new Date(dateString);
      return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  }

  // Helper function to format time
  function formatTime(dateString) {
      const date = new Date(dateString);
      return date.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
  }

  // Helper function to get status color class
  // Helper function to get status color class
  function getStatusColorClass(status) {
      switch(status) {
          case 'approved':
              return 'text-green-600';
          case 'rejected':
              return 'text-red-600';
          case 'cancelled':
              return 'text-gray-600';
          default:
              return 'text-yellow-600'; // pending
      }
  }

  // Initialize any event listeners when the DOM is loaded
  document.addEventListener('DOMContentLoaded', function() {
      // Add any additional initialization here
      
      // Example: Add event listeners to filter dropdown
      const statusFilter = document.querySelector('select');
      if (statusFilter) {
          statusFilter.addEventListener('change', function() {
              const status = this.value;
              const rows = document.querySelectorAll('tbody tr');
              
              rows.forEach(row => {
                  if (status === 'all' || row.querySelector('td:nth-child(5) span').textContent.trim().toLowerCase() === status) {
                      row.style.display = '';
                  } else {
                      row.style.display = 'none';
                  }
              });
          });
      }
      
      // Example: Add event listener to search input
      const searchInput = document.querySelector('input[type="text"]');
      if (searchInput) {
          searchInput.addEventListener('input', function() {
              const searchTerm = this.value.toLowerCase();
              const rows = document.querySelectorAll('tbody tr');
              
              rows.forEach(row => {
                  const eventName = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
                  const venue = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                  
                  if (eventName.includes(searchTerm) || venue.includes(searchTerm)) {
                      row.style.display = '';
                  } else {
                      row.style.display = 'none';
                  }
              });
          });
      }
  });