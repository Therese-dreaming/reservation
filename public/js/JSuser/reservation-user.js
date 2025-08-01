document.addEventListener('DOMContentLoaded', function() {
    // Initialize calendar
    initializeCalendar();
    
    // Initialize modal functionality
    initializeModal();
    
    // Initialize equipment functionality
    initializeEquipment();
    
    // Initialize venue recommendation functionality
    initializeVenueRecommendation();
    
    // Initialize file upload functionality
    initializeFileUpload();
});

function initializeCalendar() {
    const calendarEl = document.getElementById('calendar');
    if (!calendarEl) return;

    const calendar = new FullCalendar.Calendar(calendarEl, {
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
        timeZone: 'Asia/Manila',
        slotMinTime: '00:00:00',
        slotMaxTime: '23:59:59',
        selectAllow: function(selectInfo) {
            const today = new Date();
            const minDate = new Date(today);
            minDate.setDate(today.getDate() + 4);
            minDate.setHours(0, 0, 0, 0);
            
            const selectedDate = new Date(selectInfo.start);
            return selectedDate >= minDate;
        },
        events: '/api/user/reservations',
        select: function(info) {
            openReservationModal(info.startStr, info.endStr);
        },
        eventClick: function(info) {
            viewReservationDetails(info.event);
        },
        dateClick: function(info) {
            const today = new Date();
            const minDate = new Date(today);
            minDate.setDate(today.getDate() + 4);
            minDate.setHours(0, 0, 0, 0);
            
            const clickedDate = new Date(info.date);
            
            if (clickedDate < minDate) {
                showNotification('Reservations must be made at least 3 days in advance', 'error');
            }
        }
    });
    
    calendar.render();
    window.calendar = calendar;
}

function initializeModal() {
    const modal = document.getElementById('eventModal');
    const closeBtn = document.getElementById('closeModalBtn');
    const saveBtn = document.getElementById('saveEvent');
    
    if (closeBtn) {
        closeBtn.addEventListener('click', closeModal);
    }
    
    if (saveBtn) {
        saveBtn.addEventListener('click', submitReservation);
    }
    
    // Close modal when clicking outside
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });
    }
}

function initializeEquipment() {
    // Load equipment data from the server
    loadEquipmentData();
    
    // Initialize equipment selection handlers
    initializeEquipmentSelection();
}

function loadEquipmentData() {
    console.log('Loading equipment data...');
    fetch('/api/equipments')
        .then(response => response.json())
        .then(data => {
            console.log('Equipment data received:', data);
            if (data.success) {
                populateEquipmentSelect(data.equipments);
            } else {
                console.error('Equipment data not successful:', data);
            }
        })
        .catch(error => {
            console.error('Error loading equipment:', error);
        });
}

function populateEquipmentSelect(equipments) {
    console.log('Populating equipment select with:', equipments);
    
    const equipmentSelect = document.getElementById('equipmentSelect');
    if (!equipmentSelect) {
        console.error('Equipment select element not found');
        return;
    }
    
    // Clear existing options except the first one
    equipmentSelect.innerHTML = '<option value="">Select equipment</option>';
    
    equipments.forEach(equipment => {
        const option = document.createElement('option');
        option.value = equipment.id;
        option.textContent = `${equipment.name} (Total Quantity: ${equipment.total_quantity})`;
        equipmentSelect.appendChild(option);
    });
    
    console.log('Equipment select populated with', equipments.length, 'options');
}

function initializeEquipmentSelection() {
    const addEquipmentBtn = document.getElementById('addEquipment');
    const equipmentSelect = document.getElementById('equipmentSelect');
    const quantityInput = document.getElementById('equipmentQty');
    
    console.log('Initializing equipment selection:', {
        addEquipmentBtn: !!addEquipmentBtn,
        equipmentSelect: !!equipmentSelect,
        quantityInput: !!quantityInput
    });
    
    if (addEquipmentBtn && equipmentSelect && quantityInput) {
        addEquipmentBtn.addEventListener('click', addEquipmentToList);
        console.log('Equipment selection initialized successfully');
    } else {
        console.error('Some equipment elements not found:', {
            addEquipmentBtn: !!addEquipmentBtn,
            equipmentSelect: !!equipmentSelect,
            quantityInput: !!quantityInput
        });
    }
}

function addEquipmentToList() {
    console.log('addEquipmentToList called');
    
    const equipmentSelect = document.getElementById('equipmentSelect');
    const quantityInput = document.getElementById('equipmentQty');
    
    if (!equipmentSelect || !quantityInput) {
        console.error('Equipment elements not found');
        return;
    }
    
    const equipmentId = equipmentSelect.value;
    const quantity = parseInt(quantityInput.value);
    
    console.log('Equipment data:', { equipmentId, quantity });
    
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

// Global variable to track selected equipment
let selectedEquipment = [];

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

function initializeVenueRecommendation() {
    const capacityInput = document.getElementById('capacity');
    const venueSelect = document.getElementById('venueSelect');
    
    if (!capacityInput || !venueSelect) return;
    
    // Add event listeners for capacity changes
    capacityInput.addEventListener('change', function() {
        recommendVenuesByCapacity(this.value);
    });
    
    capacityInput.addEventListener('keyup', function() {
        // Debounce the recommendation to avoid too many requests
        clearTimeout(this.timer);
        this.timer = setTimeout(() => {
            recommendVenuesByCapacity(this.value);
        }, 500);
    });
}

function recommendVenuesByCapacity(capacity) {
    if (!capacity || isNaN(capacity) || capacity < 1) {
        clearVenueRecommendations();
        clearVenueSelection();
        return;
    }
    
    // Fetch venues from the server
    fetch('/api/venues')
        .then(response => response.json())
        .then(venues => {
            // Filter venues that can accommodate the capacity
            const suitableVenues = venues.filter(venue => venue.capacity >= capacity);
            
            if (suitableVenues.length === 0) {
                displayNoVenuesMessage(capacity);
                clearVenueSelection();
                return;
            }
            
            // Find the optimal venue (closest to requested capacity)
            const optimalVenue = findOptimalVenue(suitableVenues, capacity);
            
            // Auto-select the optimal venue
            autoSelectVenue(optimalVenue);
            
            // Display recommendation message
            displayAutoSelectionMessage(optimalVenue, capacity);
        })
        .catch(error => {
            console.error('Error fetching venues:', error);
        });
}

function findOptimalVenue(suitableVenues, capacity) {
    // Sort venues by capacity (ascending)
    suitableVenues.sort((a, b) => a.capacity - b.capacity);
    
    // Find exact match first
    const exactMatch = suitableVenues.find(venue => venue.capacity === capacity);
    if (exactMatch) {
        return exactMatch;
    }
    
    // If no exact match, return the venue with the smallest capacity that's >= requested capacity
    return suitableVenues[0];
}

function autoSelectVenue(venue) {
    const venueSelect = document.getElementById('venueSelect');
    if (venueSelect) {
        venueSelect.value = venue.id;
        
        // Keep the select field disabled but change background to show it's been selected
        venueSelect.disabled = true;
        venueSelect.classList.remove('bg-gray-100');
        venueSelect.classList.add('bg-green-50');
        
        // Trigger change event to update any dependent elements
        const event = new Event('change', { bubbles: true });
        venueSelect.dispatchEvent(event);
        
        // Highlight the select element briefly to show it's been updated
        venueSelect.classList.add('ring-2', 'ring-green-500');
        setTimeout(() => {
            venueSelect.classList.remove('ring-2', 'ring-green-500');
        }, 1000);
    }
}

function displayAutoSelectionMessage(venue, capacity) {
    // Get or create recommendation container
    let recommendationContainer = document.getElementById('venueRecommendations');
    if (!recommendationContainer) {
        recommendationContainer = document.createElement('div');
        recommendationContainer.id = 'venueRecommendations';
        recommendationContainer.className = 'mt-2 text-sm';
        
        // Insert after venue select
        const venueSelectContainer = document.getElementById('venueSelect').parentNode;
        venueSelectContainer.appendChild(recommendationContainer);
    }
    
    // Clear previous recommendations
    recommendationContainer.innerHTML = '';
    
    // Determine message type based on capacity match
    let messageType, messageText;
    if (venue.capacity === capacity) {
        messageType = 'bg-green-50 text-green-700';
        messageText = `Perfect match! <strong>${venue.name}</strong> (capacity: ${venue.capacity}) has been automatically selected for your ${capacity} attendees.`;
    } else {
        messageType = 'bg-blue-50 text-blue-700';
        messageText = `<strong>${venue.name}</strong> (capacity: ${venue.capacity}) has been automatically selected as the best available venue for your ${capacity} attendees.`;
    }
    
    recommendationContainer.innerHTML = `
        <div class="p-2 ${messageType} rounded-md">
            <p>${messageText}</p>
        </div>
    `;
}

function displayNoVenuesMessage(capacity) {
    // Get or create recommendation container
    let recommendationContainer = document.getElementById('venueRecommendations');
    if (!recommendationContainer) {
        recommendationContainer = document.createElement('div');
        recommendationContainer.id = 'venueRecommendations';
        recommendationContainer.className = 'mt-2 text-sm';
        
        // Insert after venue select
        const venueSelectContainer = document.getElementById('venueSelect').parentNode;
        venueSelectContainer.appendChild(recommendationContainer);
    }
    
    // Clear previous recommendations
    recommendationContainer.innerHTML = '';
    
    recommendationContainer.innerHTML = `
        <div class="p-2 bg-red-50 text-red-700 rounded-md">
            <p>No venues available for ${capacity} people. Please consider reducing the number of attendees.</p>
        </div>
    `;
}

function clearVenueSelection() {
    const venueSelect = document.getElementById('venueSelect');
    if (venueSelect) {
        venueSelect.value = '';
        venueSelect.disabled = true;
        venueSelect.classList.add('bg-gray-100');
        venueSelect.classList.remove('bg-green-50');
    }
}

function clearVenueRecommendations() {
    const recommendationContainer = document.getElementById('venueRecommendations');
    if (recommendationContainer) {
        recommendationContainer.innerHTML = '';
    }
}

function initializeFileUpload() {
    const fileUpload = document.getElementById('fileUpload');
    const noFilesMessage = document.getElementById('noFilesMessage');
    const attachedFilesList = document.getElementById('attachedFilesList');
    
    if (!fileUpload || !noFilesMessage || !attachedFilesList) {
        console.error('File upload elements not found');
        return;
    }
    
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
    
    // Handle drag and drop
    const dropZone = fileUpload.closest('label');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, unhighlight, false);
    });
    
    function highlight() {
        dropZone.classList.add('bg-blue-50', 'border-blue-300');
    }
    
    function unhighlight() {
        dropZone.classList.remove('bg-blue-50', 'border-blue-300');
    }
    
    dropZone.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        fileUpload.files = files;
        
        // Trigger the change event manually
        const event = new Event('change');
        fileUpload.dispatchEvent(event);
    }
}

// Function to select a recommended venue
window.selectVenue = function(venueId) {
    const venueSelect = document.getElementById('venueSelect');
    venueSelect.value = venueId;
    
    // Trigger change event to update any dependent elements
    const event = new Event('change', { bubbles: true });
    venueSelect.dispatchEvent(event);
    
    // Highlight the select element briefly to show it's been updated
    venueSelect.classList.add('ring-2', 'ring-green-500');
    setTimeout(() => {
        venueSelect.classList.remove('ring-2', 'ring-green-500');
    }, 1000);
};

function openReservationModal(startDate, endDate) {
    const modal = document.getElementById('eventModal');
    if (!modal) return;
    
    // Reset form
    const form = document.getElementById('eventForm');
    if (form) form.reset();
    
    // Clear selected equipment
    selectedEquipment = [];
    updateSelectedEquipmentDisplay();
    
    // Clear file list
    const noFilesMessage = document.getElementById('noFilesMessage');
    const attachedFilesList = document.getElementById('attachedFilesList');
    if (noFilesMessage) noFilesMessage.style.display = 'block';
    if (attachedFilesList) attachedFilesList.innerHTML = '';
    
    // Set default dates
    const startInput = document.getElementById('eventStart');
    const endInput = document.getElementById('eventEnd');
    
    if (startInput && startDate) {
        startInput.value = moment(startDate).format('YYYY-MM-DDTHH:mm');
    }
    
    if (endInput && endDate) {
        endInput.value = moment(endDate).format('YYYY-MM-DDTHH:mm');
    }
    
    // Show modal
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal() {
    const modal = document.getElementById('eventModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

function submitReservation() {
    const formData = collectFormData();
    
    if (!validateFormData(formData)) {
        return;
    }
    
    // Show loading state
    const saveBtn = document.getElementById('saveEvent');
    if (saveBtn) {
        saveBtn.disabled = true;
        saveBtn.textContent = 'Submitting...';
    }
    
    fetch('/reservation/create', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Reservation submitted successfully!', 'success');
            closeModal();
            if (window.calendar) {
                window.calendar.refetchEvents();
            }
        } else {
            showNotification(data.message || 'Error submitting reservation', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while submitting your request', 'error');
    })
    .finally(() => {
        // Reset button state
        if (saveBtn) {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Submit Request';
        }
    });
}

function collectFormData() {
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

function validateFormData(data) {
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

function viewReservationDetails(event) {
    const modal = document.getElementById('reservationDetailsModal');
    const content = document.getElementById('reservationDetailsContent');
    
    if (!modal || !content) return;
    
    content.innerHTML = `
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Event: ${event.title}</h3>
            <p><span class="font-medium">Venue:</span> ${event.extendedProps.venue || 'N/A'}</p>
            <p><span class="font-medium">Start Time:</span> ${moment(event.start).format('MMMM D, YYYY h:mm A')}</p>
            <p><span class="font-medium">End Time:</span> ${moment(event.end).format('MMMM D, YYYY h:mm A')}</p>
            <p><span class="font-medium">Purpose:</span> ${event.extendedProps.description || 'No purpose provided'}</p>
            <p><span class="font-medium">Capacity:</span> ${event.extendedProps.capacity || 'Not specified'}</p>
            <p><span class="font-medium">Status:</span> ${event.extendedProps.status || 'pending'}</p>
            <p><span class="font-medium">Equipment:</span> ${event.extendedProps.equipment || 'No equipment requested'}</p>
        </div>
        <div class="mt-4 text-red-600 font-semibold">
            This is an existing reservation. You cannot modify it.
        </div>
        <div class="mt-6 flex justify-end">
            <button id="closeReservationDetailsBtn" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">OK</button>
        </div>
    `;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Close modal on button click
    document.getElementById('closeReservationDetailsBtn').onclick = function() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };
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