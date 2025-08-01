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
        selectable: true, // Enable date selection
        selectMirror: true, // Show "mirror" effect when selecting
        dayMaxEvents: true, // When too many events, show the "+more" link
        // Fetch events from the server
        events: '/api/iosa/reservations',
        // View reservation details on click
        eventClick: function(info) {
            openModal(info.event);
        },
        // Handle date selection
        select: function(info) {
            handleDateClick(info.start, info.end);
        },
        // Handle date click (single day)
        dateClick: function(info) {
            // Prevent both handlers from firing
            if (!info.jsEvent.isPropagationStopped()) {
                handleDateClick(info.date, null);
                info.jsEvent.stopPropagation();
            }
        },
        // Custom event rendering to make events more compact
        eventContent: function(arg) {
            // Create a more compact event display
            const eventEl = document.createElement('div');
            eventEl.className = 'fc-event-compact';
            eventEl.style.width = '100%';
            eventEl.style.boxSizing = 'border-box';
            
            // Get event title and split it if needed
            let title = arg.event.title;
            if (title.includes(' - ')) {
                title = title.split(' - ')[0]; // Only show the event name, not the venue
            }
            
            // Get time information
            const startTime = moment(arg.event.start).format('h:mm A');
            
            // Create the event content - extremely compact for month view
            eventEl.innerHTML = `
                <div class="text-xs truncate" style="font-size: 0.55rem; line-height: 12px; max-width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    ${startTime} ${title}
                </div>
            `;
            
            return { domNodes: [eventEl] };
        },
        eventDidMount: function(info) {
            const eventEl = info.el;
            
            // Make sure the event container takes full width
            eventEl.style.width = '100%';
            eventEl.style.maxWidth = '100%';
            eventEl.style.boxSizing = 'border-box';
            eventEl.style.overflow = 'hidden';
            eventEl.style.textOverflow = 'ellipsis';
            eventEl.style.whiteSpace = 'nowrap';
            eventEl.style.display = 'block'; 
            eventEl.style.opacity = '1'; 

            // Month view specific styles
            if (info.view.type === 'dayGridMonth') {
                eventEl.style.height = '14px'; // Fixed small height
                eventEl.style.marginBottom = '1px'; // Small gap between events
                eventEl.style.fontSize = '0.55rem'; // Smaller font
                eventEl.style.lineHeight = '12px'; // Tight line height
                eventEl.style.padding = '1px 2px'; // Minimal padding
                eventEl.style.margin = '0 0 1px 0'; // Bottom margin only
            }
            
            // Set border color based on status
            const status = info.event.extendedProps.status || 'pending';
            if (status === 'approved') {
                eventEl.style.borderLeftColor = '#10B981'; // Green
                eventEl.style.backgroundColor = '#D1FAE5';
                eventEl.style.color = '#065F46';
            } else if (status === 'rejected') {
                eventEl.style.borderLeftColor = '#EF4444'; // Red
                eventEl.style.backgroundColor = '#FEE2E2';
                eventEl.style.color = '#991B1B';
            } else if (status === 'pending_mhadel') {
                eventEl.style.borderLeftColor = '#2563EB'; // Blue
                eventEl.style.backgroundColor = '#DBEAFE';
                eventEl.style.color = '#1E40AF';
            } else {
                eventEl.style.borderLeftColor = '#F59E0B'; // Yellow/Amber
                eventEl.style.backgroundColor = '#FEF3C7';
                eventEl.style.color = '#92400E';
            }
            
            // Fix for FC event container
            const eventContainer = eventEl.querySelector('.fc-event-main');
            if (eventContainer) {
                eventContainer.style.width = '100%';
                eventContainer.style.padding = '0';
                eventContainer.style.margin = '0';
                eventContainer.style.overflow = 'hidden';
                eventContainer.style.textOverflow = 'ellipsis';
            }
        }
    });
    
    calendar.render();
    
    // Initialize create reservation functionality
    initializeCreateReservation();
    
    // Modal functionality (view-only)
    const eventModal = document.getElementById('eventModal');
    const closeModal = document.getElementById('closeModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const eventDetails = document.getElementById('eventDetails');
    
    // Function to handle date clicks or selections
    function handleDateClick(startDate, endDate) {
        // Format dates for display
        const formattedStartDate = moment(startDate).format('YYYY-MM-DD');
        const formattedEndDate = endDate ? moment(endDate).format('YYYY-MM-DD') : formattedStartDate;
        
        // Check if we're selecting a range or a single day
        const isRange = endDate && formattedStartDate !== formattedEndDate;
        
        // Create a title for the modal
        const title = isRange 
            ? `Selected Period: ${moment(startDate).format('MMMM D, YYYY')} - ${moment(endDate).format('MMMM D, YYYY')}` 
            : `Selected Date: ${moment(startDate).format('MMMM D, YYYY')}`;
        
        // Create content for the modal
        let content = `
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-gray-900">${title}</h3>
            </div>
            
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">Available Actions</h3>
                <div class="mt-3 flex flex-col space-y-2">
                    <button id="viewEventsBtn" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
                        View Events on Selected Date(s)
                    </button>
                </div>
            </div>
        `;
        
        // Set modal content
        eventDetails.innerHTML = content;
        
        // Add event listeners to the buttons
        document.getElementById('viewEventsBtn').addEventListener('click', function() {
            // Filter and display events for the selected date(s)
            viewEventsForDates(startDate, endDate);
        });
        
        document.getElementById('createReservationBtn').addEventListener('click', function() {
            // Open create reservation modal with pre-filled dates
            openCreateReservationModal(startDate, endDate);
        });
        
        // Show modal
        eventModal.classList.remove('hidden');
        eventModal.classList.add('flex');
    }
    
    // Function to view events for selected dates
    function viewEventsForDates(startDate, endDate) {
        // If no end date is provided, set it to the start date
        if (!endDate) {
            endDate = new Date(startDate);
            endDate.setHours(23, 59, 59, 999);
        }
        
        // Get all events from the calendar
        const allEvents = calendar.getEvents();
        
        // Filter events that fall within the selected date range
        const filteredEvents = allEvents.filter(event => {
            const eventStart = event.start;
            const eventEnd = event.end || eventStart;
            
            // Check if the event overlaps with the selected date range
            return (eventStart <= endDate && eventEnd >= startDate);
        });
        
        // Create content for the modal
        let content = `
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-gray-900">
                    Events on ${moment(startDate).format('MMMM D, YYYY')}
                    ${endDate && moment(startDate).format('YYYY-MM-DD') !== moment(endDate).format('YYYY-MM-DD') 
                        ? ` - ${moment(endDate).format('MMMM D, YYYY')}` 
                        : ''}
                </h3>
            </div>
        `;
        
        if (filteredEvents.length === 0) {
            content += `
                <div class="mb-4">
                    <p class="text-md text-gray-700">No events scheduled for this date range.</p>
                </div>
            `;
        } else {
            content += `<div class="mb-4"><ul class="divide-y divide-gray-200">`;
            
            filteredEvents.forEach(event => {
                const eventStartDate = moment(event.start).format('MMMM D, YYYY');
                const eventStartTime = moment(event.start).format('h:mm A');
                const eventEndTime = event.end ? moment(event.end).format('h:mm A') : '';
                
                // Split title to get event name and venue
                const titleParts = event.title.split(' - ');
                const eventName = titleParts[0] || '';
                const venueName = titleParts[1] || event.extendedProps.venue || '';
                const requester = event.extendedProps.contact || 'Unknown';
                
                content += `
                    <li class="py-3 hover:bg-gray-50 cursor-pointer" onclick="openEventDetails('${event.id}')">
                        <div class="flex justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-900">${eventName}</p>
                                <p class="text-sm text-gray-500">${venueName}</p>
                                <p class="text-xs text-gray-500">Requested by: ${requester}</p>
                            </div>
                            <div class="text-sm text-gray-500">
                                ${eventStartDate}, ${eventStartTime}${eventEndTime ? ` - ${eventEndTime}` : ''}
                            </div>
                        </div>
                    </li>
                `;
            });
            
            content += `</ul></div>`;
            content += `
                <div class="mb-4">
                    <button id="backToDateBtn" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 transition-colors">
                        Back to Date Selection
                    </button>
                </div>
            `;
        }
        
        // Set modal content
        eventDetails.innerHTML = content;
        
        // Add event listeners to the buttons
        if (document.getElementById('backToDateBtn')) {
            document.getElementById('backToDateBtn').addEventListener('click', function() {
                handleDateClick(startDate, endDate);
            });
        }
        
        if (document.getElementById('createReservationBtn')) {
            document.getElementById('createReservationBtn').addEventListener('click', function() {
                // Open create reservation modal with pre-filled dates
                openCreateReservationModal(startDate, endDate);
            });
        }
    }
    
    // Function to open event details by ID
    window.openEventDetails = function(eventId) {
        const event = calendar.getEventById(eventId);
        if (event) {
            openModal(event);
        }
    };
    
    // Function to open modal with event details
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
        
        // Get status and apply appropriate color
        const status = event.extendedProps.status || 'pending';
        const statusClass = 
            status === 'approved' ? 'text-green-600' : 
            status === 'rejected' ? 'text-red-600' : 
            status === 'pending_mhadel' ? 'text-blue-600' :
            'text-yellow-600';
        
        // Get status display text
        const statusText = 
            status === 'approved' ? 'APPROVED' :
            status === 'rejected' ? 'REJECTED' :
            status === 'pending_mhadel' ? 'PENDING MS. MHADEL APPROVAL' :
            'PENDING';
        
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
            
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">Status</h3>
                <p class="mt-1 text-md font-semibold ${statusClass}">${statusText}</p>
            </div>
        `;
        
        // Add purpose/description if available
        if (event.extendedProps.description) {
            content += `
                <div class="mb-4">
                    <h3 class="text-sm font-medium text-gray-500">Purpose</h3>
                    <p class="mt-1 text-md text-gray-900">${event.extendedProps.description}</p>
                </div>
            `;
        }
        
        // Add capacity if available
        if (event.extendedProps.capacity) {
            content += `
                <div class="mb-4">
                    <h3 class="text-sm font-medium text-gray-500">Capacity</h3>
                    <p class="mt-1 text-md text-gray-900">${event.extendedProps.capacity} people</p>
                </div>
            `;
        }
        
        // Add equipment if available
        if (event.extendedProps.equipment && event.extendedProps.equipment.length > 0) {
            content += `
                <div class="mb-4">
                    <h3 class="text-sm font-medium text-gray-500">Equipment</h3>
                    <div class="mt-2 space-y-2">
            `;
            
            event.extendedProps.equipment.forEach(item => {
                content += `
                    <div class="flex justify-between items-center bg-gray-50 p-2 rounded">
                        <div>
                            <p class="text-sm font-medium text-gray-900">${item.name}</p>
                            ${item.description ? `<p class="text-xs text-gray-500">${item.description}</p>` : ''}
                        </div>
                        <span class="text-sm font-semibold text-blue-600">Qty: ${item.quantity}</span>
                    </div>
                `;
            });
            
            content += `
                    </div>
                </div>
            `;
        }
        
        // Add files if available
        if (event.extendedProps.files && event.extendedProps.files.length > 0) {
            content += `
                <div class="mb-4">
                    <h3 class="text-sm font-medium text-gray-500">Attached Files</h3>
                    <div class="mt-2 space-y-2">
            `;
            
            event.extendedProps.files.forEach(file => {
                const fileSize = (file.file_size / 1024).toFixed(1) + ' KB';
                content += `
                    <div class="flex justify-between items-center bg-gray-50 p-2 rounded">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">${file.original_name}</p>
                            <p class="text-xs text-gray-500">${file.file_type} • ${fileSize}</p>
                        </div>
                        <a href="${file.download_url}" class="ml-2 px-3 py-1 bg-blue-500 text-white text-xs rounded hover:bg-blue-600 transition-colors">
                            Download
                        </a>
                    </div>
                `;
            });
            
            content += `
                    </div>
                </div>
            `;
        }
        
        // Add contact/requester if available
        if (event.extendedProps.contact) {
            content += `
                <div class="mb-4">
                    <h3 class="text-sm font-medium text-gray-500">Requester</h3>
                    <p class="mt-1 text-md text-gray-900">${event.extendedProps.contact}</p>
                </div>
            `;
        }
        
        // Add action buttons for pending requests (only show for pending status)
        if (status === 'pending') {
            content += `
                <div class="mt-6 flex justify-end space-x-3">
                    <button id="approveBtn" data-id="${event.id}" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 transition-colors">
                        Approve & Forward to Ms. Mhadel
                    </button>
                    <button id="rejectBtn" data-id="${event.id}" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition-colors">
                        Reject
                    </button>
                </div>
            `;
        } else if (status === 'pending_mhadel') {
            content += `
                <div class="mt-6">
                    <div class="bg-blue-50 border border-blue-200 rounded-md p-3">
                        <p class="text-sm text-blue-800">
                            <strong>Status:</strong> This reservation has been approved by IOSA and is pending final approval from Ms. Mhadel.
                        </p>
                    </div>
                </div>
            `;
        }
        
        // Set modal content
        eventDetails.innerHTML = content;
        
        // Add event listeners to approval buttons if they exist
        const approveBtn = document.getElementById('approveBtn');
        const rejectBtn = document.getElementById('rejectBtn');
        
        if (approveBtn) {
            approveBtn.addEventListener('click', function() {
                updateReservationStatus(this.getAttribute('data-id'), 'approved');
            });
        }
        
        if (rejectBtn) {
            rejectBtn.addEventListener('click', function() {
                updateReservationStatus(this.getAttribute('data-id'), 'rejected');
            });
        }
        
        // Show modal
        eventModal.classList.remove('hidden');
        eventModal.classList.add('flex');
    }
    
    // Function to update reservation status
    function updateReservationStatus(id, status) {
        const actionText = status === 'approved' ? 'approve and forward to Ms. Mhadel' : status;
        if (confirm(`Are you sure you want to ${actionText} this reservation?`)) {
            // Get CSRF token
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch(`/api/iosa/reservations/${id}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showNotification('Reservation updated successfully!', 'success');
                    closeModalFunction();
                    // Refresh calendar to show updated status
                    calendar.refetchEvents();
                } else {
                    showNotification('Failed to update reservation status.', 'error');
                }
            })
            .catch(error => {
                console.error('Error updating reservation status:', error);
                showNotification('An error occurred while updating the reservation status.', 'error');
            });
        }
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

// Create Reservation Functionality
function initializeCreateReservation() {
    // Add event listener to create reservation button
    const createBtn = document.getElementById('createReservationBtn');
    if (createBtn) {
        createBtn.addEventListener('click', function() {
            openCreateReservationModal();
        });
    }
    
    // Initialize equipment functionality
    initializeEquipment();
    
    // Initialize file upload functionality
    initializeFileUpload();
    
    // Initialize modal close functionality
    initializeCreateModalClose();
}

function initializeEquipment() {
    // Load equipment data
    loadEquipmentData();
    
    // Initialize equipment selection handlers
    const addEquipmentBtn = document.getElementById('addEquipment');
    if (addEquipmentBtn) {
        addEquipmentBtn.addEventListener('click', addEquipmentToList);
    }
}

function loadEquipmentData() {
    fetch('/api/equipments')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                populateEquipmentSelect(data.equipments);
            }
        })
        .catch(error => {
            console.error('Error loading equipment:', error);
        });
}

function populateEquipmentSelect(equipments) {
    const equipmentSelect = document.getElementById('equipmentSelect');
    if (!equipmentSelect) return;
    
    equipmentSelect.innerHTML = '<option value="">Select equipment</option>';
    
    equipments.forEach(equipment => {
        const option = document.createElement('option');
        option.value = equipment.id;
        option.textContent = `${equipment.name} (Total Quantity: ${equipment.total_quantity})`;
        equipmentSelect.appendChild(option);
    });
}

// Global variable to track selected equipment
let selectedEquipment = [];

function addEquipmentToList() {
    const equipmentSelect = document.getElementById('equipmentSelect');
    const quantityInput = document.getElementById('equipmentQty');
    
    if (!equipmentSelect || !quantityInput) return;
    
    const equipmentId = equipmentSelect.value;
    const quantity = parseInt(quantityInput.value);
    
    if (!equipmentId) {
        showNotification('Please select an equipment', 'error');
        return;
    }
    
    if (isNaN(quantity) || quantity < 1) {
        showNotification('Please enter a valid quantity', 'error');
        return;
    }
    
    // Check if quantity exceeds total available
    const selectedOption = equipmentSelect.options[equipmentSelect.selectedIndex];
    const totalQuantityMatch = selectedOption.textContent.match(/Total Quantity: (\d+)/);
    
    if (totalQuantityMatch) {
        const totalQuantity = parseInt(totalQuantityMatch[1]);
        if (quantity > totalQuantity) {
            showNotification(`Requested quantity (${quantity}) exceeds total available quantity (${totalQuantity})`, 'error');
            return;
        }
    }
    
    // Check availability for the selected date range
    const startTime = document.getElementById('eventStart')?.value;
    const endTime = document.getElementById('eventEnd')?.value;
    
    if (startTime && endTime) {
        // Check availability via API
        fetch('/api/equipments/check-availability', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                equipment_id: equipmentId,
                quantity: quantity,
                start_time: startTime,
                end_time: endTime
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && !data.available) {
                showNotification(`Equipment is not available in the requested quantity for the selected date range. Available: ${data.available_quantity}, Requested: ${data.requested_quantity}`, 'error');
                return;
            }
            
            // If available, proceed with adding equipment
            addToSelectedEquipment(equipmentId, quantity);
            
            // Reset form
            equipmentSelect.value = '';
            quantityInput.value = '1';
        })
        .catch(error => {
            console.error('Error checking availability:', error);
            // Fallback to basic validation
            addToSelectedEquipment(equipmentId, quantity);
            equipmentSelect.value = '';
            quantityInput.value = '1';
        });
    } else {
        // If no dates selected, proceed with basic validation
        addToSelectedEquipment(equipmentId, quantity);
        equipmentSelect.value = '';
        quantityInput.value = '1';
    }
}

function addToSelectedEquipment(equipmentId, quantity) {
    // Check if equipment already exists
    const existingIndex = selectedEquipment.findIndex(item => item.equipment_id === equipmentId);
    
    if (existingIndex !== -1) {
        // Update quantity if equipment already exists
        selectedEquipment[existingIndex].quantity += quantity;
        showNotification(`Updated equipment quantity to ${selectedEquipment[existingIndex].quantity}`, 'success');
    } else {
        // Add new equipment
        selectedEquipment.push({
            equipment_id: equipmentId,
            quantity: quantity
        });
        showNotification(`Added equipment (Qty: ${quantity})`, 'success');
    }
    
    // Update the display
    updateSelectedEquipmentDisplay();
}

function updateSelectedEquipmentDisplay() {
    const container = document.getElementById('selectedEquipmentList');
    if (!container) return;
    
    if (selectedEquipment.length === 0) {
        container.innerHTML = '<p class="text-gray-500 text-xs italic">No equipment selected</p>';
        return;
    }
    
    // Fetch equipment names for display
    fetch('/api/equipments')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const equipments = data.equipments;
                let html = `<table class="w-full text-xs">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="pb-1">Equipment</th>
                            <th class="pb-1">Qty</th>
                            <th class="pb-1"></th>
                        </tr>
                    </thead>
                    <tbody>`;
                
                selectedEquipment.forEach((item, idx) => {
                    const equipment = equipments.find(eq => eq.id == item.equipment_id);
                    const equipmentName = equipment ? equipment.name : 'Unknown Equipment';
                    
                    html += `<tr class="border-b border-gray-100 last:border-0">
                        <td class="py-1 font-medium text-gray-700">${equipmentName}</td>
                        <td class="py-1 text-blue-600">${item.quantity}</td>
                        <td class="py-1 text-right">
                            <button type="button" class="text-red-500 hover:text-red-700 remove-equipment-btn" data-index="${idx}" title="Remove">
                                <svg xmlns="http://www.w3.org/2000/svg" class="inline h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </td>
                    </tr>`;
                });
                
                html += `</tbody></table>`;
                container.innerHTML = html;
                
                // Add event listeners to remove buttons
                document.querySelectorAll('.remove-equipment-btn').forEach(btn => {
                    btn.onclick = function() {
                        const idx = parseInt(this.getAttribute('data-index'));
                        selectedEquipment.splice(idx, 1);
                        updateSelectedEquipmentDisplay();
                        showNotification('Equipment removed', 'success');
                    };
                });
            }
        })
        .catch(error => {
            console.error('Error fetching equipment names:', error);
        });
}

function initializeFileUpload() {
    const fileUpload = document.getElementById('fileUpload');
    const noFilesMessage = document.getElementById('noFilesMessage');
    const attachedFilesList = document.getElementById('attachedFilesList');
    
    if (!fileUpload || !noFilesMessage || !attachedFilesList) return;
    
    // Store uploaded files
    let uploadedFiles = [];
    
    fileUpload.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        
        if (files.length > 0) {
            noFilesMessage.style.display = 'none';
            
            files.forEach(file => {
                // Check file size (10MB limit)
                if (file.size > 10 * 1024 * 1024) {
                    showNotification(`File ${file.name} exceeds the 10MB limit.`, 'error');
                    return;
                }
                
                // Check file type
                const fileExt = file.name.split('.').pop().toLowerCase();
                const allowedTypes = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
                
                if (!allowedTypes.includes(fileExt)) {
                    showNotification(`File ${file.name} has an unsupported format.`, 'error');
                    return;
                }
                
                // Add file to our array
                uploadedFiles.push(file);
                
                // Create list item for the file
                const listItem = document.createElement('li');
                listItem.className = 'flex items-center justify-between text-xs';
                
                // Determine icon based on file type
                let fileIcon = '📄';
                if (['jpg', 'jpeg', 'png'].includes(fileExt)) fileIcon = '🖼️';
                if (fileExt === 'pdf') fileIcon = '📑';
                
                listItem.innerHTML = `
                    <span class="flex items-center">
                        <span class="mr-1">${fileIcon}</span>
                        <span class="truncate max-w-xs">${file.name}</span>
                        <span class="ml-1 text-gray-500">(${(file.size / 1024).toFixed(1)} KB)</span>
                    </span>
                    <button type="button" class="text-red-500 hover:text-red-700 ml-1 remove-file" data-filename="${file.name}">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                `;
                
                attachedFilesList.appendChild(listItem);
            });
            
            // Add event listeners to remove buttons
            document.querySelectorAll('.remove-file').forEach(button => {
                button.addEventListener('click', function() {
                    const filename = this.getAttribute('data-filename');
                    uploadedFiles = uploadedFiles.filter(file => file.name !== filename);
                    this.closest('li').remove();
                    
                    if (uploadedFiles.length === 0) {
                        noFilesMessage.style.display = 'block';
                    }
                });
            });
        }
    });
}

function initializeCreateModalClose() {
    const modal = document.getElementById('createReservationModal');
    const closeBtn = document.getElementById('closeCreateModalBtn');
    const cancelBtn = document.getElementById('closeCreateModal');
    const saveBtn = document.getElementById('saveReservation');
    
    if (closeBtn) {
        closeBtn.addEventListener('click', closeCreateModal);
    }
    
    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeCreateModal);
    }
    
    if (saveBtn) {
        saveBtn.addEventListener('click', submitCreateReservation);
    }
    
    // Close modal when clicking outside
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeCreateModal();
            }
        });
    }
}

function openCreateReservationModal(startDate = null, endDate = null) {
    const modal = document.getElementById('createReservationModal');
    if (!modal) return;
    
    // Reset form
    const form = document.getElementById('createReservationForm');
    if (form) form.reset();
    
    // Clear selected equipment
    selectedEquipment = [];
    updateSelectedEquipmentDisplay();
    
    // Clear file list
    const noFilesMessage = document.getElementById('noFilesMessage');
    const attachedFilesList = document.getElementById('attachedFilesList');
    if (noFilesMessage) noFilesMessage.style.display = 'block';
    if (attachedFilesList) attachedFilesList.innerHTML = '';
    
    // Set default dates if provided
    const startInput = document.getElementById('eventStart');
    const endInput = document.getElementById('eventEnd');
    
    if (startInput && startDate) {
        startInput.value = moment(startDate).format('YYYY-MM-DDTHH:mm');
    }
    
    if (endInput && endDate) {
        endInput.value = moment(endDate).format('YYYY-MM-DDTHH:mm');
    }
    
    // Load venues
    loadVenues();
    
    // Show modal
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeCreateModal() {
    const modal = document.getElementById('createReservationModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

function loadVenues() {
    fetch('/api/venues')
        .then(response => response.json())
        .then(venues => {
            const venueSelect = document.getElementById('venueSelect');
            if (!venueSelect) return;
            
            venueSelect.innerHTML = '<option value="">Select venue</option>';
            
            venues.forEach(venue => {
                const option = document.createElement('option');
                option.value = venue.id;
                option.textContent = `${venue.name} (Capacity: ${venue.capacity})`;
                venueSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error loading venues:', error);
        });
}

function submitCreateReservation() {
    const formData = collectCreateFormData();
    
    if (!validateCreateFormData(formData)) {
        return;
    }
    
    // Show loading state
    const saveBtn = document.getElementById('saveReservation');
    if (saveBtn) {
        saveBtn.disabled = true;
        saveBtn.textContent = 'Submitting...';
    }
    
    fetch('/api/iosa/reservations/create', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Reservation created successfully!', 'success');
            closeCreateModal();
            if (window.calendar) {
                window.calendar.refetchEvents();
            }
        } else {
            showNotification(data.message || 'Error creating reservation', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while creating the reservation', 'error');
    })
    .finally(() => {
        // Reset button state
        if (saveBtn) {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Submit';
        }
    });
}

function collectCreateFormData() {
    const formData = new FormData();
    
    // Get form field values
    const title = document.getElementById('eventTitle')?.value || '';
    const venueId = document.getElementById('venueSelect')?.value || '';
    const startTime = document.getElementById('eventStart')?.value || '';
    const endTime = document.getElementById('eventEnd')?.value || '';
    const capacity = document.getElementById('capacity')?.value || '';
    const purpose = document.getElementById('eventPurpose')?.value || '';
    
    // Add basic form fields
    formData.append('title', title);
    formData.append('venue_id', venueId);
    formData.append('start_time', startTime);
    formData.append('end_time', endTime);
    formData.append('capacity', capacity);
    formData.append('purpose', purpose);
    
    // Add equipment data as JSON
    formData.append('equipment', JSON.stringify(selectedEquipment));
    
    // Add files
    const fileUpload = document.getElementById('fileUpload');
    if (fileUpload && fileUpload.files) {
        for (let i = 0; i < fileUpload.files.length; i++) {
            formData.append('files[]', fileUpload.files[i]);
        }
    }
    
    return formData;
}

function validateCreateFormData(data) {
    const requiredFields = ['title', 'venue_id', 'start_time', 'end_time', 'capacity', 'purpose'];
    
    for (const field of requiredFields) {
        const value = data.get ? data.get(field) : data[field];
        if (!value) {
            showNotification(`Please fill in the ${field.replace('_', ' ')} field`, 'error');
            return false;
        }
    }
    
    return true;
}

function showNotification(message, type = 'info') {
    let notification = document.getElementById('notification');
    if (!notification) {
        notification = document.createElement('div');
        notification.id = 'notification';
        notification.className = 'fixed bottom-4 right-4 p-4 rounded-lg shadow-lg transform transition-transform duration-300 translate-y-full z-50';
        document.body.appendChild(notification);
    }
    
    let bgColor, textColor;
    switch(type) {
        case 'success':
            bgColor = 'bg-green-100';
            textColor = 'text-green-800';
            break;
        case 'error':
            bgColor = 'bg-red-100';
            textColor = 'text-red-800';
            break;
        case 'info':
        default:
            bgColor = 'bg-blue-100';
            textColor = 'text-blue-800';
    }
    
    notification.className = `fixed bottom-4 right-4 p-4 rounded-lg shadow-lg transform transition-transform duration-300 ${bgColor} ${textColor} z-50`;
    notification.innerHTML = message;
    
    // Show notification
    notification.style.transform = 'translateY(0)';
    
    // Hide notification after 5 seconds
    setTimeout(() => {
        notification.style.transform = 'translateY(100%)';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 5000);
}