// Open Task Form Modal
function openTaskForm() {
    document.getElementById('taskFormModal').style.display = 'block';
  }
  
  // Close Task Form Modal
  function closeTaskForm() {
    document.getElementById('taskFormModal').style.display = 'none';
  }
  
  // Handle Task Form Submission
  document.getElementById('task-form').addEventListener('submit', function (e) {
    e.preventDefault();
    const title = document.getElementById('task-title').value;
    const description = document.getElementById('task-description').value;
    const priority = document.getElementById('task-priority').value;
    const dueDate = document.getElementById('task-due-date').value;
  
    console.log('New Task:', { title, description, priority, dueDate });
    closeTaskForm();
  });
  // Open Team Form Modal
function openTeamForm() {
    document.getElementById('teamFormModal').style.display = 'block';
  }
  
  // Close Team Form Modal
  function closeTeamForm() {
    document.getElementById('teamFormModal').style.display = 'none';
  }
  
  // Handle Team Form Submission
  document.getElementById('team-form').addEventListener('submit', function (e) {
    e.preventDefault();
    const name = document.getElementById('team-name').value;
    const description = document.getElementById('team-description').value;
  
    console.log('New Team:', { name, description });
    closeTeamForm();
  });
  
  // Generate Report
  function generateReport() {
    console.log('Report Generated');
  }
  // Logout Function
function logout() {
  // Clear session or local storage (if used)
  localStorage.removeItem('user'); // Example: Remove user data
  sessionStorage.removeItem('user'); // Example: Remove session data

  // Redirect to login page
  window.location.href = 'login.html';
}
// Edit Profile Function
function editProfile() {
  alert('Edit Profile functionality will be added soon!');
}

// Change Password Function
function changePassword() {
  alert('Change Password functionality will be added soon!');
}

// Logout Function
function logout() {
  // Clear session or local storage (if used)
  localStorage.removeItem('user'); // Example: Remove user data
  sessionStorage.removeItem('user'); // Example: Remove session data

  // Redirect to login page
  window.location.href = 'login.html';
}