<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$userId = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Team Dashboard</title>
  <style>
    /* Same CSS as before - no changes here */
    * { box-sizing: border-box; }
    body {
      margin: 0; font-family: Arial, sans-serif; background: #f4f7f9;
    }
    .container {
      display: flex; height: 100vh;
    }
    .sidebar {
      width: 15%;
      background: #2c3e50;
      color: white;
      padding: 20px;
    }
    .sidebar h2 { font-size: 20px; margin-bottom: 30px; }
    .sidebar a {
      color: white; display: block; padding: 10px 0;
      text-decoration: none; font-weight: 600;
    }
    .sidebar a:hover { background: #34495e; }

    .users-list {
      width: 50%; background: white; padding: 20px;
      overflow-y: auto; border-right: 1px solid #ccc;
    }
    .users-list h3 { margin-top: 0; }
    .search-users { margin-bottom: 15px; }
    .search-users input {
      width: 100%; padding: 8px; font-size: 14px;
    }
    .user-item {
      display: flex; align-items: center; padding: 8px 5px;
      border-bottom: 1px solid #eee;
    }
    .user-item img {
      width: 40px; height: 40px; border-radius: 50%;
      margin-right: 15px; object-fit: cover;
    }
    .user-info { flex-grow: 1; }
    .user-select input[type="checkbox"] { transform: scale(1.2); }

    .group-management {
      width: 35%; background: white; padding: 20px;
      overflow-y: auto;
    }
    .group-management h3 { margin-top: 0; }
    .create-group-btn {
      background-color: #3498db; color: white;
      border: none; padding: 12px 18px; font-size: 16px;
      cursor: pointer; border-radius: 5px; margin-bottom: 20px;
    }
    .create-group-btn:hover { background-color: #2980b9; }

    .groups-list { margin-top: 15px; }
    .groups-list ul { list-style: none; padding: 0; }
    .groups-list li { margin-bottom: 10px; }
    .groups-list a {
      text-decoration: none; color: #3498db; font-weight: 600;
    }
    .groups-list a:hover { text-decoration: underline; }

    .modal-bg {
      position: fixed; top: 0; left: 0;
      width: 100vw; height: 100vh;
      background: rgba(0,0,0,0.5);
      display: none; justify-content: center;
      align-items: center; z-index: 1000;
    }
    .modal {
      background: white; padding: 25px; width: 400px;
      border-radius: 8px; position: relative;
    }
    .modal h3 { margin-top: 0; }
    .modal label { display: block; margin: 10px 0 5px; }
    .modal input[type="text"], 
    .modal input[type="file"],
    .modal select {
      width: 100%; padding: 8px; font-size: 14px;
    }
    .modal button {
      margin-top: 15px; background: #27ae60;
      color: white; border: none;
      padding: 10px 15px; cursor: pointer;
      border-radius: 5px;
    }
    .modal button.cancel-btn {
      background: #c0392b; margin-left: 10px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="sidebar">
    <h2>Menu</h2>
    <a href="dashboard_leader.php">Dashboard</a>
    <a href="manageTeam.php" style="font-weight: bold;">Manage Team</a>
    <a href="tasks.php">Tasks</a>
    <a href="reports.php">Reports</a>
    <a href="profile.php">Profile</a>
    <a href="logout.php">Logout</a>
  </div>

  <div class="users-list">
    <h3>All Users</h3>
    <div class="search-users">
      <input type="text" id="search-user" placeholder="Search users..." />
    </div>
    <div id="user-items"></div>
  </div>

  <div class="group-management">
    <h3>Groups</h3>
    <button class="create-group-btn" id="open-create-group">Create Group</button>
    
    <div class="groups-list" id="groups-list">
      <?php
      $sql = "
        SELECT DISTINCT g.id, g.name 
        FROM groups g
        LEFT JOIN group_members gm ON g.id = gm.group_id
        LEFT JOIN group_leaders gl ON g.id = gl.group_id
        WHERE gm.user_id = ? OR gl.user_id = ?
        ORDER BY g.name
      ";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("ii", $userId, $userId);
      $stmt->execute();
      $groups_result = $stmt->get_result();

      if ($groups_result && $groups_result->num_rows > 0) {
          echo '<ul>';
          while ($group = $groups_result->fetch_assoc()) {
              echo '<li><a href="group_details.php?group_id=' . $group['id'] . '">' . htmlspecialchars($group['name']) . '</a></li>';
          }
          echo '</ul>';
      } else {
          echo '<p>No groups found.</p>';
      }
      ?>
    </div>
  </div>
</div>

<div class="modal-bg" id="modal-bg">
  <div class="modal" id="modal">
    <h3>Create New Group</h3>
    <form id="create-group-form" enctype="multipart/form-data">
      <label for="group-name">Group Name</label>
      <input type="text" id="group-name" name="group_name" required />

      <label for="group-pic">Group Profile Picture</label>
      <input type="file" id="group-pic" name="group_pic" accept="image/*" />

      <label for="group-members">Select Members</label>
      <select id="group-members" name="group_members[]" multiple required style="height: 100px;"></select>

      <label for="group-leaders">Select Leaders</label>
      <select id="group-leaders" name="group_leaders[]" multiple required style="height: 100px;"></select>

      <button type="submit">Create Group</button>
      <button type="button" class="cancel-btn" id="cancel-create-group">Cancel</button>
    </form>
  </div>
</div>

<script>
  const modalBg = document.getElementById('modal-bg');
  const modal = document.getElementById('modal');

  document.getElementById('open-create-group').onclick = () => {
    modalBg.style.display = 'flex';
  };

  document.getElementById('cancel-create-group').onclick = () => {
    modalBg.style.display = 'none';
  };

  modalBg.onclick = function(e) {
    if (e.target === modalBg) {
      modalBg.style.display = 'none';
    }
  };

  document.getElementById('search-user').addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    document.querySelectorAll('.user-item').forEach(user => {
      const name = user.querySelector('.user-info strong').innerText.toLowerCase();
      user.style.display = name.includes(filter) ? 'flex' : 'none';
    });
  });

  function loadUsers() {
    fetch('load_users.php')
      .then(res => res.json())
      .then(users => {
        const userItems = document.getElementById('user-items');
        const memberSelect = document.getElementById('group-members');
        const leaderSelect = document.getElementById('group-leaders');

        userItems.innerHTML = '';
        memberSelect.innerHTML = '';
        leaderSelect.innerHTML = '';

        users.forEach(user => {
          userItems.innerHTML += `
            <div class="user-item">
              <img src="${user.profile_pic}" alt="User" />
              <div class="user-info">
                <strong>${user.name}</strong><br/>${user.email}
              </div>
              <div class="user-select">
                <input type="checkbox" disabled />
              </div>
            </div>
          `;

          const optionMember = new Option(user.name, user.id);
          const optionLeader = new Option(user.name, user.id);
          memberSelect.add(optionMember);
          leaderSelect.add(optionLeader);
        });
      })
      .catch(err => {
        console.error('Error loading users:', err);
      });
  }

  loadUsers();

  document.getElementById('create-group-form').onsubmit = function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('create_group.php', {
      method: 'POST',
      body: formData,
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('Group created successfully!');
        location.reload();
      } else {
        alert('Error: ' + data.message);
      }
    })
    .catch(err => alert('Error submitting form: ' + err));
  };
</script>

</body>
</html>
