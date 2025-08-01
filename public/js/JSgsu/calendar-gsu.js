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
        selectable: false, // GSU users cannot select dates
        selectMirror: false,
        dayMaxEvents: true,
        events: '/api/gsu/reservations', // Fetch events from API
        // View reservation details on click
        eventClick: function(info) {
            openModal(info.event);
        }
    });
    
    calendar.render();
    
    // Modal functionality (view-only)
    const eventModal = document.getElementById('eventModal');
    const closeModal = document.getElementById('closeModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const eventDetails = document.getElementById('eventDetails');
    
    function openModal(event) {
        // Format dates for display
        const startDate = moment(event.start).format('MMMM D, YYYY');
        const startTime = moment(event.start).format('h:mm A');
        const endTime = event.end ? moment(event.end).format('h:mm A') : '';
        const endDate = event.end ? moment(event.end).format('MMMM D, YYYY') : startDate;
        
        // Create time display string
        let timeDisplay;
        if (startDate === endDate) {
            timeDisplay = `${startDate}, ${startTime} - ${endTime}`;
        } else {
            timeDisplay = `${startDate} ${startTime} - ${endDate} ${endTime}`;
        }
        
        // Split title to get event name and venue
        const titleParts = event.title.split(' - ');
        const eventName = titleParts[0] || '';
        const venueName = titleParts[1] || event.extendedProps.venue || '';
        
        // Populate modal with event details
        let content = `
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">Event</h3>
                <p class="mt-1 text-lg font-semibold text-gray-900">${eventName}</p>
            </div>
            
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">Venue</h3>
                <p class="mt-1 text-md text-gray-900">${venueName}</p>
            </div>
            
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">Date & Time</h3>
                <p class="mt-1 text-md text-gray-900">${timeDisplay}</p>
            </div>
        `;
        
        // Add description if available
        if (event.extendedProps.description) {
            content += `
                <div class="mb-4">
                    <h3 class="text-sm font-medium text-gray-500">Description</h3>
                    <p class="mt-1 text-md text-gray-900">${event.extendedProps.description}</p>
                </div>
            `;
        }
        
        // Add contact person if available
        if (event.extendedProps.contact) {
            content += `
                <div class="mb-4">
                    <h3 class="text-sm font-medium text-gray-500">Contact Person</h3>
                    <p class="mt-1 text-md text-gray-900">${event.extendedProps.contact}</p>
                </div>
            `;
        }
        
        // Add status if available
        if (event.extendedProps.status) {
            let statusClass = 'text-blue-600';
            if (event.extendedProps.status === 'approved') {
                statusClass = 'text-green-600';
            } else if (event.extendedProps.status === 'rejected') {
                statusClass = 'text-red-600';
            } else if (event.extendedProps.status === 'pending') {
                statusClass = 'text-yellow-600';
            }
            
            content += `
                <div class="mb-4">
                    <h3 class="text-sm font-medium text-gray-500">Status</h3>
                    <p class="mt-1 text-md font-semibold ${statusClass} capitalize">${event.extendedProps.status}</p>
                </div>
            `;
        }
        
        // Set modal content
        eventDetails.innerHTML = content;
        
        // Show modal
        eventModal.classList.remove('hidden');
        eventModal.classList.add('flex');
    }
    
    // Close modal functions
    function closeModalFunction() {
        eventModal.classList.add('hidden');
        eventModal.classList.remove('flex');
    }
    
    closeModal.addEventListener('click', closeModalFunction);
    closeModalBtn.addEventListener('click', closeModalFunction);
    
    // Close modal when clicking outside
    eventModal.addEventListener('click', function(e) {
        if (e.target === eventModal) {
            closeModalFunction();
        }
    });
});