document.addEventListener('DOMContentLoaded', function() {
    // Calendar initialization
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay'
      },
      height: 'auto',
      contentHeight: 'auto',
      editable: false,
      selectable: true,
      selectMirror: true,
      dayMaxEvents: true,
      // Fetch events from API
      events: '/api/venue/reservations',
      // Create reservation on date selection
      select: function(info) {
        openModal(null, info.startStr, info.endStr);
      },
      // View/edit reservation on click
      eventClick: function(info) {
        openModal(info.event);
      },
      // Add custom rendering for events based on status
      eventDidMount: function(info) {
        // Add tooltip with more information
        const tooltip = document.createElement('div');
        tooltip.classList.add('event-tooltip');
        
        const status = info.event.extendedProps.status || 'pending';
        const requester = info.event.extendedProps.requester || 'Unknown';
        
        tooltip.innerHTML = `
          <strong>${info.event.title}</strong><br>
          <span>Status: ${status.charAt(0).toUpperCase() + status.slice(1)}</span><br>
          <span>Requester: ${requester}</span><br>
          <span>Time: ${moment(info.event.start).format('h:mm A')} - ${moment(info.event.end).format('h:mm A')}</span><br>
          <span>Description: ${info.event.extendedProps.description || 'No description'}</span>
        `;
        
        // Add tooltip to body and position it on hover
        const eventElement = info.el;
        eventElement.addEventListener('mouseover', function() {
          document.body.appendChild(tooltip);
          const rect = eventElement.getBoundingClientRect();
          tooltip.style.position = 'absolute';
          tooltip.style.top = rect.bottom + window.scrollY + 'px';
          tooltip.style.left = rect.left + window.scrollX + 'px';
          tooltip.style.zIndex = 1000;
          tooltip.style.backgroundColor = 'white';
          tooltip.style.padding = '8px';
          tooltip.style.border = '1px solid #ddd';
          tooltip.style.borderRadius = '4px';
          tooltip.style.boxShadow = '0 2px 4px rgba(0,0,0,0.1)';
        });
        
        eventElement.addEventListener('mouseout', function() {
          if (document.body.contains(tooltip)) {
            document.body.removeChild(tooltip);
          }
        });
      }
    });
    
    calendar.render();
    
    // Modal functionality
    const eventModal = document.getElementById('eventModal');
    const closeModal = document.getElementById('closeModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const saveEvent = document.getElementById('saveEvent');
    const deleteEvent = document.getElementById('deleteEvent');
    let currentEvent = null;
    
    function openModal(event, start, end) {
      currentEvent = event;
      
      if (event) {
        // Edit existing reservation
        document.getElementById('modalTitle').textContent = 'View Reservation';
        document.getElementById('eventTitle').value = event.title.split(' - ')[0] || '';
        document.getElementById('eventDescription').value = event.extendedProps.description || '';
        document.getElementById('venueSelect').value = event.extendedProps.venue || '';
        
        // Add requester information
        const requesterInfo = document.createElement('div');
        requesterInfo.classList.add('mt-4');
        requesterInfo.innerHTML = `<p class="text-sm text-gray-600">Requested by: ${event.extendedProps.requester || 'Unknown'}</p>`;
        document.getElementById('eventForm').appendChild(requesterInfo);
        
        // Format dates for datetime-local input
        const startDate = moment(event.start).format('YYYY-MM-DDTHH:mm');
        document.getElementById('eventStart').value = startDate;
        
        const endDate = event.end ? moment(event.end).format('YYYY-MM-DDTHH:mm') : startDate;
        document.getElementById('eventEnd').value = endDate;
        
        // Show status selection for admin
        const statusField = document.createElement('div');
        statusField.innerHTML = `
          <div class="mt-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="eventStatus">
              Status
            </label>
            <select class="shadow-sm border border-gray-300 rounded-md w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" id="eventStatus">
              <option value="pending" ${event.extendedProps.status === 'pending' ? 'selected' : ''}>Pending</option>
              <option value="approved" ${event.extendedProps.status === 'approved' ? 'selected' : ''}>Approved</option>
              <option value="rejected" ${event.extendedProps.status === 'rejected' ? 'selected' : ''}>Rejected</option>
            </select>
          </div>
        `;
        document.getElementById('eventForm').appendChild(statusField);
        
        deleteEvent.classList.remove('hidden');
        saveEvent.textContent = 'Update';
      } else {
        // Create new reservation
        document.getElementById('modalTitle').textContent = 'Create Reservation';
        document.getElementById('eventTitle').value = '';
        document.getElementById('eventDescription').value = '';
        document.getElementById('venueSelect').value = '';
        
        // Format selected dates for datetime-local input
        document.getElementById('eventStart').value = moment(start).format('YYYY-MM-DDTHH:mm');
        document.getElementById('eventEnd').value = moment(end).format('YYYY-MM-DDTHH:mm');
        
        // Remove any previously added fields
        const requesterInfo = document.querySelector('#eventForm .mt-4');
        if (requesterInfo) {
          requesterInfo.remove();
        }
        
        const statusField = document.querySelector('#eventForm #eventStatus');
        if (statusField) {
          statusField.closest('.mt-4').remove();
        }
        
        deleteEvent.classList.add('hidden');
        saveEvent.textContent = 'Submit';
      }
      
      eventModal.classList.remove('hidden');
      eventModal.classList.add('flex');
    }
    
    // Close modal functions
    function closeModalFunction() {
      eventModal.classList.add('hidden');
      eventModal.classList.remove('flex');
      
      // Remove any dynamically added elements
      const requesterInfo = document.querySelector('#eventForm .mt-4');
      if (requesterInfo) {
        requesterInfo.remove();
      }
      
      const statusField = document.querySelector('#eventForm #eventStatus');
      if (statusField) {
        statusField.closest('.mt-4').remove();
      }
    }
    
    closeModal.addEventListener('click', closeModalFunction);
    closeModalBtn.addEventListener('click', closeModalFunction);
    
    // Save reservation
    saveEvent.addEventListener('click', function() {
      const title = document.getElementById('eventTitle').value;
      const start = document.getElementById('eventStart').value;
      const end = document.getElementById('eventEnd').value;
      const description = document.getElementById('eventDescription').value;
      const venue = document.getElementById('venueSelect').value;
      
      if (!title || !start || !venue) {
        alert('Please fill in all required fields');
        return;
      }
      
      // Get venue ID from the select element
      const venueId = document.getElementById('venueSelect').value;
      
      // Get status if it exists
      const statusElement = document.getElementById('eventStatus');
      const status = statusElement ? statusElement.value : 'pending';
      
      if (currentEvent) {
        // Update existing reservation via API
        fetch(`/api/venue/reservations/${currentEvent.id}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
            title: title,
            venue_id: venueId,
            start_time: start,
            end_time: end,
            purpose: description,
            status: status
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Refresh the calendar to show updated events
            calendar.refetchEvents();
            closeModalFunction();
          } else {
            alert('Error updating reservation: ' + (data.message || 'Unknown error'));
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error updating reservation. Please try again.');
        });
      } else {
        // Create new reservation via API
        fetch('/api/venue/reservations', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
            title: title,
            venue_id: venueId,
            start_time: start,
            end_time: end,
            purpose: description
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Refresh the calendar to show the new event
            calendar.refetchEvents();
            closeModalFunction();
          } else {
            alert('Error creating reservation: ' + (data.message || 'Unknown error'));
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error creating reservation. Please try again.');
        });
      }
    });
    
    // Delete reservation
    deleteEvent.addEventListener('click', function() {
      if (!currentEvent || !currentEvent.id) {
        alert('Cannot delete this reservation');
        return;
      }
      
      if (!confirm('Are you sure you want to delete this reservation?')) {
        return;
      }
      
      // Delete reservation via API
      fetch(`/api/venue/reservations/${currentEvent.id}`, {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Refresh the calendar to remove the deleted event
          calendar.refetchEvents();
          closeModalFunction();
        } else {
          alert('Error deleting reservation: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Error deleting reservation. Please try again.');
      });
    });
});