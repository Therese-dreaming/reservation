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
        events: '/api/mhadel/reservations',
        eventClick: function(info) {
            openModal(info.event);
        },
        select: function(info) {
            handleDateClick(info.start, info.end);
        },
        dateClick: function(info) {
            if (!info.jsEvent.isPropagationStopped()) {
                handleDateClick(info.date, null);
                info.jsEvent.stopPropagation();
            }
        },
        eventContent: function(arg) {
            const eventEl = document.createElement('div');
            eventEl.className = 'fc-event-compact';
            eventEl.style.width = '100%';
            eventEl.style.boxSizing = 'border-box';
            
            let title = arg.event.title;
            if (title.includes(' - ')) {
                title = title.split(' - ')[0];
            }
            
            const startTime = moment(arg.event.start).format('h:mm A');
            
            eventEl.innerHTML = `
                <div class="text-xs truncate" style="font-size: 0.55rem; line-height: 12px; max-width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    ${startTime} ${title}
                </div>
            `;
            
            return { domNodes: [eventEl] };
        },
        eventDidMount: function(info) {
            const eventEl = info.el;
            
            eventEl.style.width = '100%';
            eventEl.style.maxWidth = '100%';
            eventEl.style.boxSizing = 'border-box';
            eventEl.style.overflow = 'hidden';
            eventEl.style.textOverflow = 'ellipsis';
            eventEl.style.whiteSpace = 'nowrap';
            eventEl.style.display = 'block'; 
            eventEl.style.opacity = '1'; 

            if (info.view.type === 'dayGridMonth') {
                eventEl.style.height = '14px';
                eventEl.style.marginBottom = '1px';
                eventEl.style.fontSize = '0.55rem';
                eventEl.style.lineHeight = '12px';
                eventEl.style.padding = '1px 2px';
                eventEl.style.margin = '0 0 1px 0';
            }
            
            const status = info.event.extendedProps.status || 'pending';
            if (status === 'approved') {
                eventEl.style.borderLeftColor = '#10B981';
                eventEl.style.backgroundColor = '#D1FAE5';
                eventEl.style.color = '#065F46';
            } else if (status === 'rejected') {
                eventEl.style.borderLeftColor = '#EF4444';
                eventEl.style.backgroundColor = '#FEE2E2';
                eventEl.style.color = '#991B1B';
            } else if (status === 'pending_mhadel') {
                eventEl.style.borderLeftColor = '#2563EB';
                eventEl.style.backgroundColor = '#DBEAFE';
                eventEl.style.color = '#1E40AF';
            } else {
                eventEl.style.borderLeftColor = '#F59E0B';
                eventEl.style.backgroundColor = '#FEF3C7';
                eventEl.style.color = '#92400E';
            }
            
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
    
    // Modal functionality
    const eventModal = document.getElementById('eventModal');
    const closeModal = document.getElementById('closeModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const eventDetails = document.getElementById('eventDetails');
    
    function handleDateClick(startDate, endDate) {
        const formattedStartDate = moment(startDate).format('YYYY-MM-DD');
        const formattedEndDate = endDate ? moment(endDate).format('YYYY-MM-DD') : formattedStartDate;
        
        const isRange = endDate && formattedStartDate !== formattedEndDate;
        
        const title = isRange 
            ? `Selected Period: ${moment(startDate).format('MMMM D, YYYY')} - ${moment(endDate).format('MMMM D, YYYY')}` 
            : `Selected Date: ${moment(startDate).format('MMMM D, YYYY')}`;
        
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
        
        eventDetails.innerHTML = content;
        
        document.getElementById('viewEventsBtn').addEventListener('click', function() {
            viewEventsForDates(startDate, endDate);
        });
        
        eventModal.classList.remove('hidden');
        eventModal.classList.add('flex');
    }
    
    function viewEventsForDates(startDate, endDate) {
        if (!endDate) {
            endDate = new Date(startDate);
            endDate.setHours(23, 59, 59, 999);
        }
        
        const allEvents = calendar.getEvents();
        
        const filteredEvents = allEvents.filter(event => {
            const eventStart = event.start;
            const eventEnd = event.end || eventStart;
            
            return (eventStart <= endDate && eventEnd >= startDate);
        });
        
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
        
        eventDetails.innerHTML = content;
        
        if (document.getElementById('backToDateBtn')) {
            document.getElementById('backToDateBtn').addEventListener('click', function() {
                handleDateClick(startDate, endDate);
            });
        }
    }
    
    window.openEventDetails = function(eventId) {
        const event = calendar.getEventById(eventId);
        if (event) {
            openModal(event);
        }
    };
    
    function openModal(event) {
        const startDate = moment(event.start).format('MMMM D, YYYY');
        const startTime = moment(event.start).format('h:mm A');
        const endTime = event.end ? moment(event.end).format('h:mm A') : '';
        const endDate = event.end ? moment(event.end).format('MMMM D, YYYY') : startDate;
        
        let timeDisplay;
        if (startDate === endDate) {
            timeDisplay = `${startDate}, ${startTime} - ${endTime}`;
        } else {
            timeDisplay = `${startDate} ${startTime} - ${endDate} ${endTime}`;
        }
        
        const titleParts = event.title.split(' - ');
        const eventName = titleParts[0] || '';
        const venueName = titleParts[1] || event.extendedProps.venue || '';
        
        const status = event.extendedProps.status || 'pending';
        const statusClass = 
            status === 'approved' ? 'text-green-600' : 
            status === 'rejected' ? 'text-red-600' : 
            status === 'pending_mhadel' ? 'text-blue-600' :
            'text-yellow-600';
        
        const statusText = 
            status === 'approved' ? 'APPROVED' :
            status === 'rejected' ? 'REJECTED' :
            status === 'pending_mhadel' ? 'PENDING FINAL APPROVAL' :
            'PENDING';
        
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
        
        if (event.extendedProps.description) {
            content += `
                <div class="mb-4">
                    <h3 class="text-sm font-medium text-gray-500">Purpose</h3>
                    <p class="mt-1 text-md text-gray-900">${event.extendedProps.description}</p>
                </div>
            `;
        }
        
        if (event.extendedProps.capacity) {
            content += `
                <div class="mb-4">
                    <h3 class="text-sm font-medium text-gray-500">Capacity</h3>
                    <p class="mt-1 text-md text-gray-900">${event.extendedProps.capacity} people</p>
                </div>
            `;
        }
        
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
        
        if (event.extendedProps.contact) {
            content += `
                <div class="mb-4">
                    <h3 class="text-sm font-medium text-gray-500">Requester</h3>
                    <p class="mt-1 text-md text-gray-900">${event.extendedProps.contact}</p>
                </div>
            `;
        }
        
        if (status === 'pending_mhadel') {
            content += `
                <div class="mt-6 flex justify-end space-x-3">
                    <button id="approveBtn" data-id="${event.id}" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 transition-colors">
                        Approve
                    </button>
                    <button id="rejectBtn" data-id="${event.id}" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition-colors">
                        Reject
                    </button>
                </div>
            `;
        } else if (status === 'approved') {
            content += `
                <div class="mt-6">
                    <div class="bg-green-50 border border-green-200 rounded-md p-3">
                        <p class="text-sm text-green-800">
                            <strong>Status:</strong> This reservation has been approved.
                        </p>
                    </div>
                </div>
            `;
        } else if (status === 'rejected') {
            content += `
                <div class="mt-6">
                    <div class="bg-red-50 border border-red-200 rounded-md p-3">
                        <p class="text-sm text-red-800">
                            <strong>Status:</strong> This reservation has been rejected.
                        </p>
                    </div>
                </div>
            `;
        }
        
        eventDetails.innerHTML = content;
        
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
        
        eventModal.classList.remove('hidden');
        eventModal.classList.add('flex');
    }
    
    function updateReservationStatus(id, status) {
        const actionText = status === 'approved' ? 'approve' : 'reject';
        if (confirm(`Are you sure you want to ${actionText} this reservation?`)) {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            // Show loading notification
            showNotification('Processing...', 'info');
            
            fetch(`/api/mhadel/reservations/${id}/status`, {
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
                    showNotification(`Reservation ${status} successfully!`, 'success');
                    closeModalFunction();
                    calendar.refetchEvents();
                } else {
                    showNotification(data.message || 'Failed to update reservation status.', 'error');
                }
            })
            .catch(error => {
                console.error('Error updating reservation status:', error);
                showNotification('An error occurred while updating the reservation status.', 'error');
            });
        }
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
    
    function closeModalFunction() {
        eventModal.classList.add('hidden');
        eventModal.classList.remove('flex');
    }
    
    closeModal.addEventListener('click', closeModalFunction);
    closeModalBtn.addEventListener('click', closeModalFunction);
    
    eventModal.addEventListener('click', function(e) {
        if (e.target === eventModal) {
            closeModalFunction();
        }
    });
}); 