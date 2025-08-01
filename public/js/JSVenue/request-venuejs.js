document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('requesterDetailsModal');
    const closeModalBtn = document.getElementById('closeModal');
    const viewDetailsBtns = document.querySelectorAll('.view-details');
    
    // Sample requester data - in a real app, this would come from your database
    const requesters = {
      '1': {
        name: 'Jane Cooper',
        email: 'jane.cooper@example.com',
        department: 'Faculty',
        image: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
        stats: {
          total: 12,
          approved: 8,
          rejected: 1
        },
        requests: [
          { id: 'REQ-2023-001', type: 'Room Reservation', date: 'May 22, 2023', facility: 'Conference Room A', status: 'Approved' },
          { id: 'REQ-2023-002', type: 'Equipment Borrowing', date: 'May 18, 2023', facility: 'Projector #3', status: 'Pending' },
          { id: 'REQ-2023-003', type: 'Event Hosting', date: 'May 15, 2023', facility: 'Auditorium', status: 'Rejected' }
        ]
      },
      '2': {
        name: 'John Smith',
        email: 'john.smith@example.com',
        department: 'IT Department',
        image: 'https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
        stats: {
          total: 8,
          approved: 7,
          rejected: 0
        },
        requests: [
          { id: 'REQ-2023-004', type: 'Room Reservation', date: 'May 20, 2023', facility: 'Meeting Room B', status: 'Approved' },
          { id: 'REQ-2023-005', type: 'Equipment Borrowing', date: 'May 17, 2023', facility: 'Laptop #5', status: 'Approved' },
          { id: 'REQ-2023-006', type: 'Facility Use', date: 'May 10, 2023', facility: 'Computer Lab', status: 'Pending' }
        ]
      },
      '3': {
        name: 'Michael Johnson',
        email: 'michael.johnson@example.com',
        department: 'Student Council',
        image: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
        stats: {
          total: 15,
          approved: 12,
          rejected: 1
        },
        requests: [
          { id: 'REQ-2023-007', type: 'Event Hosting', date: 'May 18, 2023', facility: 'Gymnasium', status: 'Approved' },
          { id: 'REQ-2023-008', type: 'Room Reservation', date: 'May 15, 2023', facility: 'Lecture Hall', status: 'Approved' },
          { id: 'REQ-2023-009', type: 'Equipment Borrowing', date: 'May 12, 2023', facility: 'Sound System', status: 'Rejected' }
        ]
      }
    };
    
    // Calculate total approved requests across all requesters
    function calculateTotalApproved() {
      let totalApproved = 0;
      let totalRequesters = 0;
      let approvedRequesters = 0;
      
      for (const id in requesters) {
        totalRequesters++;
        if (requesters[id].stats.approved > 0) {
          approvedRequesters++;
        }
        totalApproved += requesters[id].stats.approved;
      }
      
      return {
        totalApproved,
        totalRequesters,
        approvedRequesters
      };
    }
    
    // Open modal with requester details
    viewDetailsBtns.forEach(btn => {
      btn.addEventListener('click', function() {
        const requesterId = this.getAttribute('data-requester-id');
        const requester = requesters[requesterId];
        
        if (requester) {
          // Update modal with requester details
          document.getElementById('requesterName').textContent = requester.name + "'s Requests";
          document.getElementById('requesterEmail').textContent = requester.email;
          document.getElementById('requesterDepartment').textContent = requester.department;
          document.getElementById('requesterImage').src = requester.image;
          
          // Update statistics
          document.getElementById('requesterTotalRequests').textContent = requester.stats.total;
          document.getElementById('requesterApproved').textContent = requester.stats.approved;
          document.getElementById('requesterRejected').textContent = requester.stats.rejected;
          
          // Calculate and display total approved statistics
          const stats = calculateTotalApproved();
          
          // Check if the summary element exists, if not create it
          let summaryElement = document.getElementById('approvalSummary');
          if (!summaryElement) {
            summaryElement = document.createElement('div');
            summaryElement.id = 'approvalSummary';
            summaryElement.className = 'mt-4 p-4 bg-blue-50 rounded-lg';
            
            // Find a good place to insert the summary (after the requester stats)
            const insertAfter = document.querySelector('.mb-6');
            if (insertAfter && insertAfter.nextSibling) {
              insertAfter.parentNode.insertBefore(summaryElement, insertAfter.nextSibling);
            } else {
              // Fallback - add to the modal
              modal.querySelector('.bg-white').appendChild(summaryElement);
            }
          }
          
          // Update the summary content
          summaryElement.innerHTML = `
            <h3 class="text-md font-semibold text-gray-800 mb-2">IOSA Approval Summary</h3>
            <div class="grid grid-cols-3 gap-4">
              <div class="text-center">
                <p class="text-sm text-gray-600">Total Requesters</p>
                <p class="text-xl font-bold text-gray-800">${stats.totalRequesters}</p>
              </div>
              <div class="text-center">
                <p class="text-sm text-gray-600">Approved Requesters</p>
                <p class="text-xl font-bold text-green-600">${stats.approvedRequesters}</p>
              </div>
              <div class="text-center">
                <p class="text-sm text-gray-600">Total Approved Requests</p>
                <p class="text-xl font-bold text-blue-600">${stats.totalApproved}</p>
              </div>
            </div>
          `;
          
          // Clear existing requests
          const requestsList = document.getElementById('requestsList');
          requestsList.innerHTML = '';
          
          // Add requester's requests to the table
          requester.requests.forEach(request => {
            const statusClass = 
              request.status === 'Approved' ? 'bg-green-100 text-green-800' : 
              request.status === 'Rejected' ? 'bg-red-100 text-red-800' : 
              'bg-yellow-100 text-yellow-800';
            
            const row = document.createElement('tr');
            row.innerHTML = `
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${request.id}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${request.type}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${request.date}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${request.facility}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusClass}">${request.status}</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button class="text-blue-600 hover:text-blue-900 mr-3">View</button>
              </td>
            `;
            
            requestsList.appendChild(row);
          });
          
          // Show modal
          modal.classList.remove('hidden');
        }
      });
    });
    
    // Close modal
    closeModalBtn.addEventListener('click', function() {
      modal.classList.add('hidden');
    });
    
    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
      if (e.target === modal) {
        modal.classList.add('hidden');
      }
    });
  });