// Display current date
document.addEventListener('DOMContentLoaded', function() {
    // Display current date
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const today = new Date();
    const currentDateElement = document.getElementById('currentDate');
    if (currentDateElement) {
        currentDateElement.textContent = today.toLocaleDateString('en-US', options);
    }
    
    // Initialize charts
    initializeCharts();
    
    // Set up modal close button if it exists
    const closeModalBtn = document.getElementById('closeModalBtn');
    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', closeModal);
    }
});

// Function to initialize all charts
function initializeCharts() {
    initializeStatusChart();
    initializeVenueChart();
    initializeMonthlyTrendsChart();
    initializeTimeDistributionChart();
}

// Function to initialize Reservation Status Chart
function initializeStatusChart() {
    const statusChartElement = document.getElementById('reservationStatusChart');
    if (!statusChartElement) return;
    
    // Get data from data attributes
    const pendingCount = parseInt(statusChartElement.getAttribute('data-pending') || 0);
    const approvedCount = parseInt(statusChartElement.getAttribute('data-approved') || 0);
    const rejectedCount = parseInt(statusChartElement.getAttribute('data-rejected') || 0);
    
    new Chart(statusChartElement, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Approved', 'Rejected'],
            datasets: [{
                data: [pendingCount, approvedCount, rejectedCount],
                backgroundColor: ['#FBBF24', '#10B981', '#EF4444'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    align: 'center',
                    labels: {
                        padding: 20,
                        boxWidth: 15,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

// Function to initialize Reservations by Venue Chart
function initializeVenueChart() {
    const venueChartElement = document.getElementById('reservationsByVenueChart');
    if (!venueChartElement) return;
    
    // Get data from the element's dataset
    const venueData = JSON.parse(venueChartElement.getAttribute('data-venues') || '{}');
    
    // Extract venue names and counts
    const venueNames = Object.keys(venueData);
    const venueCounts = Object.values(venueData);
    
    // Generate colors for each venue
    const colors = generateColors(venueNames.length);
    
    new Chart(venueChartElement, {
        type: 'bar',
        data: {
            labels: venueNames,
            datasets: [{
                label: 'Reservations',
                data: venueCounts,
                backgroundColor: colors,
                borderColor: colors.map(color => color.replace('0.7', '1')),
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',  // Horizontal bar chart for better readability
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Reservations: ${context.raw}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        display: false
                    }
                },
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    },
                    grid: {
                        borderDash: [2, 4]
                    }
                }
            }
        }
    });
}

// Function to initialize Monthly Trends Chart
function initializeMonthlyTrendsChart() {
    const trendsChartElement = document.getElementById('monthlyTrendsChart');
    if (!trendsChartElement) return;
    
    // Get data from the element's dataset
    const monthlyData = JSON.parse(trendsChartElement.getAttribute('data-monthly') || '{}');
    
    // Extract months and counts
    const months = Object.keys(monthlyData);
    const counts = Object.values(monthlyData);
    
    new Chart(trendsChartElement, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Reservations',
                data: counts,
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.3,
                fill: true,
                pointBackgroundColor: '#3B82F6',
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.7)',
                    padding: 10,
                    cornerRadius: 4,
                    callbacks: {
                        label: function(context) {
                            return `Reservations: ${context.raw}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    },
                    grid: {
                        borderDash: [2, 4]
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Function to initialize Time Distribution Chart
function initializeTimeDistributionChart() {
    const timeChartElement = document.getElementById('timeDistributionChart');
    if (!timeChartElement) return;
    
    // Get data from the element's dataset
    const timeData = JSON.parse(timeChartElement.getAttribute('data-times') || '{}');
    
    // Extract time slots and counts
    const timeSlots = Object.keys(timeData);
    const counts = Object.values(timeData);
    
    new Chart(timeChartElement, {
        type: 'polarArea',
        data: {
            labels: timeSlots,
            datasets: [{
                data: counts,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)',
                    'rgba(199, 199, 199, 0.7)',
                    'rgba(83, 102, 255, 0.7)',
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    align: 'center',
                    labels: {
                        padding: 15,
                        boxWidth: 12,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.label}: ${context.raw} reservations`;
                        }
                    }
                }
            },
            scales: {
                r: {
                    ticks: {
                        display: false
                    }
                }
            }
        }
    });
}

// Helper function to generate colors
function generateColors(count) {
    const baseColors = [
        'rgba(255, 99, 132, 0.7)',
        'rgba(54, 162, 235, 0.7)',
        'rgba(255, 206, 86, 0.7)',
        'rgba(75, 192, 192, 0.7)',
        'rgba(153, 102, 255, 0.7)',
        'rgba(255, 159, 64, 0.7)'
    ];
    
    // If we need more colors than in our base set, generate them
    if (count <= baseColors.length) {
        return baseColors.slice(0, count);
    }
    
    // Generate additional colors
    const colors = [...baseColors];
    for (let i = baseColors.length; i < count; i++) {
        const r = Math.floor(Math.random() * 255);
        const g = Math.floor(Math.random() * 255);
        const b = Math.floor(Math.random() * 255);
        colors.push(`rgba(${r}, ${g}, ${b}, 0.7)`);
    }
    
    return colors;
}

// Function to view requester details
function viewRequesterDetails(reservationId) {
    // Show modal
    const modal = document.getElementById('requesterModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Fetch reservation details
    fetch(`/api/iosa/reservations/${reservationId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            populateModal(data);
            setupApprovalButtons(reservationId);
        })
        .catch(error => {
            console.error('Error fetching reservation details:', error);
            alert('Failed to load reservation details. Please try again.');
        });
}

// Function to populate modal with data
function populateModal(reservation) {
    const requesterDetails = document.getElementById('requesterDetails');
    const activityDetails = document.getElementById('activityDetails');
    
    // Clear previous content
    requesterDetails.innerHTML = '';
    activityDetails.innerHTML = '';
    
    // Populate requester details
    const requesterHTML = `
        <div class="flex justify-between">
            <span class="text-sm font-medium text-gray-500">Requester Name:</span>
            <span class="text-sm text-gray-900">${reservation.user ? reservation.user.name : 'Unnamed Requester'}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-sm font-medium text-gray-500">Email:</span>
            <span class="text-sm text-gray-900">${reservation.user ? reservation.user.email : 'N/A'}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-sm font-medium text-gray-500">Request Date:</span>
            <span class="text-sm text-gray-900">${new Date(reservation.created_at).toLocaleDateString()}</span>
        </div>
    `;
    requesterDetails.innerHTML = requesterHTML;
    
    // Format equipment data
    let equipmentDisplay = 'None requested';
    if (reservation.equipment) {
        try {
            // Try to parse if it's a JSON string
            const equipmentData = typeof reservation.equipment === 'string' 
                ? JSON.parse(reservation.equipment) 
                : reservation.equipment;
            
            if (Array.isArray(equipmentData)) {
                // If it's an array, format each item
                equipmentDisplay = equipmentData.map(item => {
                    if (item.name && item.quantity) {
                        return `${item.name} (${item.quantity})`;
                    } else if (item.name) {
                        return item.name;
                    } else {
                        return JSON.stringify(item);
                    }
                }).join(', ');
            } else if (typeof equipmentData === 'object') {
                // If it's an object, format its properties
                const items = [];
                for (const key in equipmentData) {
                    if (equipmentData[key].name && equipmentData[key].quantity) {
                        items.push(`${equipmentData[key].name} (${equipmentData[key].quantity})`);
                    }
                }
                equipmentDisplay = items.length > 0 ? items.join(', ') : JSON.stringify(equipmentData);
            } else {
                equipmentDisplay = String(equipmentData);
            }
        } catch (e) {
            console.error('Error parsing equipment data:', e);
            equipmentDisplay = String(reservation.equipment);
        }
    }
    
    // Populate activity details
    const activityHTML = `
        <div class="flex justify-between">
            <span class="text-sm font-medium text-gray-500">Activity Title:</span>
            <span class="text-sm text-gray-900">${reservation.title}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-sm font-medium text-gray-500">Purpose:</span>
            <span class="text-sm text-gray-900">${reservation.purpose || 'Not specified'}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-sm font-medium text-gray-500">Venue:</span>
            <span class="text-sm text-gray-900">${reservation.venue ? reservation.venue.name : 'Unknown Venue'}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-sm font-medium text-gray-500">Date:</span>
            <span class="text-sm text-gray-900">${new Date(reservation.start_time).toLocaleDateString()}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-sm font-medium text-gray-500">Time:</span>
            <span class="text-sm text-gray-900">
                ${new Date(reservation.start_time).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})} - 
                ${new Date(reservation.end_time).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}
            </span>
        </div>
        <div class="flex justify-between">
            <span class="text-sm font-medium text-gray-500">Status:</span>
            <span class="text-sm font-semibold ${getStatusColor(reservation.status)}">${reservation.status.toUpperCase()}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-sm font-medium text-gray-500">Equipment:</span>
            <span class="text-sm text-gray-900">${equipmentDisplay}</span>
        </div>
    `;
    activityDetails.innerHTML = activityHTML;
    
    // Show/hide approval buttons based on status
    const approvalButtons = document.getElementById('approvalButtons');
    if (reservation.status === 'pending') {
        approvalButtons.classList.remove('hidden');
    } else {
        approvalButtons.classList.add('hidden');
    }
}

// Function to get status color
function getStatusColor(status) {
    switch(status.toLowerCase()) {
        case 'approved':
            return 'text-green-600';
        case 'rejected':
            return 'text-red-600';
        case 'pending':
        default:
            return 'text-yellow-600';
    }
}

// Function to set up approval buttons
function setupApprovalButtons(reservationId) {
    const approveBtn = document.getElementById('approveBtn');
    const disapproveBtn = document.getElementById('disapproveBtn');
    
    approveBtn.onclick = function() {
        updateReservationStatus(reservationId, 'approved');
    };
    
    disapproveBtn.onclick = function() {
        updateReservationStatus(reservationId, 'rejected');
    };
}

// Function to update reservation status
function updateReservationStatus(reservationId, status) {
    // Get CSRF token
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    fetch(`/api/iosa/reservations/${reservationId}/status`, {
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
            alert(`Reservation ${status} successfully!`);
            closeModal();
            // Reload the page to reflect changes
            window.location.reload();
        } else {
            alert('Failed to update reservation status.');
        }
    })
    .catch(error => {
        console.error('Error updating reservation status:', error);
        alert('Failed to update reservation status. Please try again.');
    });
}

// Function to close modal
function closeModal() {
    const modal = document.getElementById('requesterModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Function to confirm delete
function confirmDelete(reservationId) {
    const modal = document.getElementById('deleteModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Set up the confirm button
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    confirmBtn.onclick = function() {
        deleteReservation(reservationId);
    };
}

// Function to close delete modal
function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Function to delete reservation
function deleteReservation(reservationId) {
    // Get CSRF token
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    fetch(`/api/iosa/reservations/${reservationId}/delete`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            alert('Reservation deleted successfully!');
            // Remove the row from the table
            const row = document.querySelector(`tr[data-id="${reservationId}"]`);
            if (row) {
                row.remove();
            }
            closeDeleteModal();
        } else {
            alert('Failed to delete reservation: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error deleting reservation:', error);
        alert('Failed to delete reservation. Please try again.');
    });
}

// Function to minimize modal (optional feature)
function minimizeModal() {
    const modalContainer = document.getElementById('modalContainer');
    modalContainer.classList.toggle('minimized');
    
    if (modalContainer.classList.contains('minimized')) {
        modalContainer.style.height = '40px';
        modalContainer.style.overflow = 'hidden';
    } else {
        modalContainer.style.height = 'auto';
        modalContainer.style.overflow = 'visible';
    }
}