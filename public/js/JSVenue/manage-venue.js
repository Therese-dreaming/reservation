document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const addVenueBtn = document.getElementById('addVenueBtn');
    const venueModal = document.getElementById('venueModal');
    const closeModal = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelBtn');
    const venueForm = document.getElementById('venueForm');
    const modalTitle = document.getElementById('modalTitle');
    const venueId = document.getElementById('venueId');
    const venueName = document.getElementById('venueName');
    const venueCapacity = document.getElementById('venueCapacity');
    const deleteModal = document.getElementById('deleteModal');
    const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    
    let currentVenueId = null;

    // Show Add Venue Modal
    addVenueBtn.addEventListener('click', function() {
        modalTitle.textContent = 'Add New Venue';
        venueId.value = '';
        venueForm.reset();
        venueModal.classList.remove('hidden');
        venueModal.classList.add('flex');
    });

    // Close Modal
    function closeVenueModal() {
        venueModal.classList.add('hidden');
        venueModal.classList.remove('flex');
    }

    closeModal.addEventListener('click', closeVenueModal);
    cancelBtn.addEventListener('click', closeVenueModal);

    // Close Delete Modal
    function closeDeleteModal() {
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
    }

    cancelDeleteBtn.addEventListener('click', closeDeleteModal);

    // Submit Venue Form
    venueForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const isEditing = venueId.value !== '';
        const url = isEditing ? `/venues/${venueId.value}` : '/venues';
        const method = isEditing ? 'PUT' : 'POST';
        
        const formData = {
            name: venueName.value,
            capacity: venueCapacity.value,
            is_available: true
        };
        
        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                closeVenueModal();
                // Reload the page to show updated data
                window.location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    });

    // Edit Venue
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('edit-venue') || e.target.closest('.edit-venue')) {
            const button = e.target.classList.contains('edit-venue') ? e.target : e.target.closest('.edit-venue');
            const id = button.getAttribute('data-id');
            
            fetch(`/venues/${id}`)
                .then(response => response.json())
                .then(venue => {
                    modalTitle.textContent = 'Edit Venue';
                    venueId.value = venue.id;
                    venueName.value = venue.name;
                    venueCapacity.value = venue.capacity;
                    
                    venueModal.classList.remove('hidden');
                    venueModal.classList.add('flex');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error fetching venue details');
                });
        }
    });

    // Delete Venue
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('delete-venue') || e.target.closest('.delete-venue')) {
            const button = e.target.classList.contains('delete-venue') ? e.target : e.target.closest('.delete-venue');
            currentVenueId = button.getAttribute('data-id');
            
            deleteModal.classList.remove('hidden');
            deleteModal.classList.add('flex');
        }
    });

    // Confirm Delete
    confirmDeleteBtn.addEventListener('click', function() {
        if (currentVenueId) {
            fetch(`/venues/${currentVenueId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeDeleteModal();
                    // Reload the page to show updated data
                    window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
    });
});