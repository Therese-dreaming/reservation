document.addEventListener('DOMContentLoaded', function() {
    // Setup CSRF token for all AJAX requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Venue Chart - Will be populated with real data
    const venueCtx = document.getElementById('venueChart').getContext('2d');
    let venueChart;
    
    // Monthly Trends Chart
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    let trendChart;
    
    // Initialize charts with empty data first
    initializeCharts();
    
    // Fetch real data for charts
    fetchChartData();
    
    // Setup event listeners for buttons
    setupEventListeners();
    
    function initializeCharts() {
        // Venue Chart
        venueChart = new Chart(venueCtx, {
            type: 'doughnut',
            data: {
                labels: [],
                datasets: [{
                    label: 'Reservations by Venue',
                    data: [],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)',
                        'rgba(201, 203, 207, 0.7)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)',
                        'rgba(201, 203, 207, 1)'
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
                    }
                }
            }
        });
        
        // Monthly Trends Chart
        trendChart = new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Approved',
                        data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Pending',
                        data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        borderColor: 'rgba(255, 159, 64, 1)',
                        backgroundColor: 'rgba(255, 159, 64, 0.2)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Reservations'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Month'
                        }
                    }
                }
            }
        });
    }
    
    function fetchChartData() {
        // In a real application, you would fetch this data from your backend
        // For now, we'll use the data that's already in the page
        const venueStats = window.venueStats || [];
        
        if (venueStats.length > 0) {
            // Update venue chart with real data
            venueChart.data.labels = venueStats.map(stat => stat.name);
            venueChart.data.datasets[0].data = venueStats.map(stat => stat.count);
            venueChart.update();
        }
        
        // For the trend chart, we would need to fetch monthly data
        // This would typically be another API endpoint
    }
    
    function setupEventListeners() {
        // View details button
        document.querySelectorAll('.view-details').forEach(button => {
            button.addEventListener('click', function() {
                const requestId = this.getAttribute('data-request-id');
                showRequestDetails(requestId);
            });
        });
        
        // Approve request button
        document.querySelectorAll('.approve-request').forEach(button => {
            button.addEventListener('click', function() {
                const requestId = this.getAttribute('data-request-id');
                updateRequestStatus(requestId, 'approved');
            });
        });
        
        // Reject request button
        document.querySelectorAll('.reject-request').forEach(button => {
            button.addEventListener('click', function() {
                const requestId = this.getAttribute('data-request-id');
                updateRequestStatus(requestId, 'rejected');
            });
        });
        
        // Close modal button
        document.getElementById('closeModal').addEventListener('click', function() {
            document.getElementById('requestDetailsModal').classList.add('hidden');
        });
    }
    
    function showRequestDetails(requestId) {
        // Fetch request details from the server
        fetch(`/drjavier/reservation/${requestId}`)
            .then(response => response.json())
            .then(data => {
                // Populate modal with request details
                const modalContent = document.getElementById('modalContent');
                
                // Format the content
                let content = `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="font-semibold text-gray-700">Requester Information</h4>
                            <p class="text-sm mt-2">
                                <span class="font-medium">Name:</span> ${data.user ? data.user.name : 'Unknown'}
                            </p>
                            <p class="text-sm mt-1">
                                <span class="font-medium">Email:</span> ${data.user ? data.user.email : 'Unknown'}
                            </p>
                            <p class="text-sm mt-1">
                                <span class="font-medium">Role:</span> ${data.user ? data.user.role : 'User'}
                            </p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-700">Event Information</h4>
                            <p class="text-sm mt-2">
                                <span class="font-medium">Title:</span> ${data.title}
                            </p>
                            <p class="text-sm mt-1">
                                <span class="font-medium">Purpose:</span> ${data.purpose}
                            </p>
                            <p class="text-sm mt-1">
                                <span class="font-medium">Venue:</span> ${data.venue ? data.venue.name : 'Unknown Venue'}
                            </p>
                            <p class="text-sm mt-1">
                                <span class="font-medium">Capacity:</span> ${data.capacity} people
                            </p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h4 class="font-semibold text-gray-700">Schedule</h4>
                        <p class="text-sm mt-2">
                            <span class="font-medium">Date:</span> ${new Date(data.start_time).toLocaleDateString()}
                        </p>
                        <p class="text-sm mt-1">
                            <span class="font-medium">Time:</span> ${new Date(data.start_time).toLocaleTimeString()} - ${new Date(data.end_time).toLocaleTimeString()}
                        </p>
                    </div>
                    <div class="mt-4 flex justify-end space-x-2">
                        <button class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 approve-modal" data-request-id="${data.id}">
                            Approve
                        </button>
                        <button class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 reject-modal" data-request-id="${data.id}">
                            Reject
                        </button>
                    </div>
                `;
                
                modalContent.innerHTML = content;
                
                // Add event listeners to the new buttons
                modalContent.querySelector('.approve-modal').addEventListener('click', function() {
                    updateRequestStatus(this.getAttribute('data-request-id'), 'approved');
                });
                
                modalContent.querySelector('.reject-modal').addEventListener('click', function() {
                    updateRequestStatus(this.getAttribute('data-request-id'), 'rejected');
                });
                
                // Show the modal
                document.getElementById('requestDetailsModal').classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error fetching request details:', error);
                alert('Failed to load request details. Please try again.');
            });
    }
    
    function updateRequestStatus(requestId, status) {
        // Send request to update status
        fetch(`/drjavier/reservation/${requestId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Hide the modal if it's open
                document.getElementById('requestDetailsModal').classList.add('hidden');
                
                // Reload the page to reflect changes
                window.location.reload();
            } else {
                alert('Failed to update request status. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error updating request status:', error);
            alert('Failed to update request status. Please try again.');
        });
    }
});