const events = [
    {
      id: 1,
      title: "Faculty Meeting",
      venue: "Conference Room A",
      date: "June 15, 2023",
      startTime: "10:00 AM",
      endTime: "12:00 PM",
      requester: "Dean Smith",
      department: "College of Arts and Sciences",
      purpose: "Monthly faculty meeting to discuss curriculum updates and department policies",
      attendees: "All faculty members",
      status: "Approved"
    },
    {
      id: 2,
      title: "Graduation Rehearsal",
      venue: "Gymnasium",
      date: "June 20, 2023",
      startTime: "9:00 AM",
      endTime: "4:00 PM",
      requester: "Events Committee",
      department: "Office of Student Affairs",
      purpose: "Rehearsal for upcoming graduation ceremony",
      attendees: "Graduating students and faculty marshals",
      status: "Approved"
    },
    {
      id: 3,
      title: "Final Exams",
      venue: "Classroom 101",
      date: "June 22, 2023",
      startTime: "8:00 AM",
      endTime: "11:00 AM",
      requester: "Prof. Johnson",
      department: "Computer Science Department",
      purpose: "Computer Science final examination",
      attendees: "CS101 students",
      status: "Approved"
    }
  ];

  function openEventModal(eventId) {
    const event = events.find(e => e.id === eventId);
    if (!event) return;

    // Populate modal with event details
    const detailsContainer = document.getElementById('eventDetails');
    detailsContainer.innerHTML = `
      <div class="bg-blue-50 p-5 rounded-lg mb-6">
        <div class="flex justify-between items-center">
          <div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">${event.title}</h3>
            <div class="flex items-center text-blue-700">
              <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
              </svg>
              <span>${event.venue}</span>
            </div>
          </div>
          <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
            ${event.status}
          </span>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-4">
          <div class="bg-amber-50 p-4 rounded-lg border border-amber-100">
            <p class="text-sm font-semibold text-amber-800 mb-1">Date & Time</p>
            <div class="flex items-center text-gray-800">
              <svg class="h-5 w-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
              <span class="font-medium">${event.date}</span>
            </div>
            <div class="flex items-center text-gray-800 mt-2">
              <svg class="h-5 w-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <span class="font-medium">${event.startTime} - ${event.endTime}</span>
            </div>
          </div>

          <div class="bg-purple-50 p-4 rounded-lg border border-purple-100">
            <p class="text-sm font-semibold text-purple-800 mb-1">Requester Information</p>
            <div class="flex items-center text-gray-800">
              <svg class="h-5 w-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
              <span class="font-medium">${event.requester}</span>
            </div>
            <div class="flex items-center text-gray-800 mt-2">
              <svg class="h-5 w-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
              </svg>
              <span class="font-medium">${event.department}</span>
            </div>
          </div>
        </div>

        <div class="space-y-4">
          <div class="bg-green-50 p-4 rounded-lg border border-green-100">
            <p class="text-sm font-semibold text-green-800 mb-1">Purpose</p>
            <p class="text-gray-800">${event.purpose}</p>
          </div>

          <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-100">
            <p class="text-sm font-semibold text-indigo-800 mb-1">Capacity</p>
            <p class="text-gray-800">${event.capacity || '50'} persons</p>
          </div>
        </div>
      </div>
    `;

    // Show modal
    const modal = document.getElementById('eventDetailsModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  // Close modal functions
  document.getElementById('closeModalBtn').addEventListener('click', closeModal);
  document.getElementById('closeDetailsBtn').addEventListener('click', closeModal);
  
  function closeModal() {
    const modal = document.getElementById('eventDetailsModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  // Close modal when clicking outside
  document.getElementById('eventDetailsModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeModal();
    }
  });