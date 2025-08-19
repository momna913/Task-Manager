<?php
session_start();

// For testing – set defaults
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
}
if (!isset($_SESSION['team_id'])) {
    $_SESSION['team_id'] = 1;
}

include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Team Chat</title>
 
  <link rel="stylesheet" href="group_details.css">

</head>
<body>

<div id="sidebar">
  <h3>Groups</h3>
  <ul id="groups-list">
    <!-- Groups will load here dynamically -->
  </ul>
</div>

<div id="main-chat">
  <div id="group-header">
    <img src="uploads/groups/default.png" alt="Group Avatar" class="group-avatar" id="group-avatar" />
    <div class="group-name" id="group-name">Loading...</div>
    <button id="info-btn" title="Group Info">ℹ️</button>
  </div>
<!-- Modal Popup -->
<div id="group-info-modal" class="modal">
  <div class="modal-content">
    <span class="close-btn">&times;</span>
    
    <!-- Group Picture -->
    <img id="modal-group-pic" class="modal-group-avatar" src="" alt="Group Pic">

    <!-- Group Name and Edit Icon -->
   <!-- Group Name and Edit Button -->
<div style="display: flex; justify-content: space-between; align-items: center;">
  <h2 id="modal-group-name" style="margin: 0;"></h2>
  <a id="edit-group-btn" href="#" title="Edit Group">
   <img id="edit-group-btn" data-group-id="" src="uploads/groups/edit.png" alt="Edit" title="Edit Group" style="width: 22px; height: 22px; cursor: pointer;">

  </a>
</div>




    <!-- Members Title + Total Count -->
    <h3>Members (<span id="member-count">0</span>)</h3>
    <ul id="modal-members-list"></ul>
  </div>
</div>

<!-- Optional static list outside modal -->
<div id="members-list-container">
  <ul id="members-list"></ul>
</div>

  <div id="chat-box"></div>

  <form id="chat-form">
    <input type="text" id="message-input" placeholder="Type your message..." autocomplete="off" />
    <button type="submit" id="send-btn">Send</button>
  </form>
</div>

<script>
  let currentGroupId = null;
  let groupsData = [];

  // ── Fetch helpers ─────────────────────────────────────────────────────────
  async function fetchGroups() {
    const res = await fetch('fetch_groups.php');
    return await res.json();
  }

  async function fetchMessages(groupId) {
    const res = await fetch(`fetch_group_chat.php?group_id=${groupId}`);
    return await res.json();
  }

  async function fetchMembers(groupId) {
    const res = await fetch(`fetch_group_members.php?group_id=${groupId}`);
    return await res.json();
  }

  // ── New: upload a group picture via FormData ─────────────────────────────
  async function uploadGroupPic(groupId, file) {
    const fd = new FormData();
    fd.append('group_pic', file);
    fd.append('group_id', groupId);

    const res = await fetch('upload_group_pic.php', {
      method: 'POST',
      body: fd
    });
    return await res.json();
  }

  // ── Render list of groups ────────────────────────────────────────────────
  function renderGroups(groups) {
    const ul = document.getElementById('groups-list');
    ul.innerHTML = '';

    groups.forEach(group => {
      const li = document.createElement('li');
      li.dataset.groupId = group.id;

      const img = document.createElement('img');
      img.src = group.profile_pic || 'default_group_avatar.png';
      img.className = 'group-avatar';
      li.appendChild(img);

      const span = document.createElement('span');
      span.textContent = group.name;
      span.className = 'group-name';
      li.appendChild(span);

      // ── CALL selectGroup INSTEAD OF NAVIGATE ───────────────────────────────
      li.addEventListener('click', () => selectGroup(group.id));

      ul.appendChild(li);
    });
  }

  // ── Render chat messages ─────────────────────────────────────────────────
  function renderMessages(messages) {
    const chatBox = document.getElementById('chat-box');
    chatBox.innerHTML = '';

    messages.forEach(msg => {
      const msgDiv = document.createElement('div');
      msgDiv.classList.add('message');
      if (msg.user_id == <?= $_SESSION['user_id'] ?>) {
        msgDiv.classList.add('self');
      }

      const avatar = document.createElement('img');
      avatar.className = 'avatar';
      avatar.src = msg.profile_pic || 'profile_pictures/default.png';
      avatar.alt = msg.name + "'s avatar";

      const content = document.createElement('div');
      content.className = 'message-content';

      const username = document.createElement('div');
      username.className = 'username';
      username.textContent = msg.name;

      const text = document.createElement('div');
      text.className = 'text';
      text.textContent = msg.message;

      const time = document.createElement('div');
      time.className = 'time';
      time.textContent = msg.created_at;

      content.append(username, text, time);
      msgDiv.append(avatar, content);
      chatBox.appendChild(msgDiv);
    });

    chatBox.scrollTop = chatBox.scrollHeight;
  }

  // ── Render member list in side panel ────────────────────────────────────
  function renderMembers(members) {
    const ul = document.getElementById('members-list');
    ul.innerHTML = '';

    members.forEach(member => {
      const li = document.createElement('li');
      const img = document.createElement('img');
      img.src = member.profile_pic || 'default.png';
      img.alt = member.name + "'s avatar";
      img.className = 'avatar';
      const span = document.createElement('span');
      span.textContent = member.name;
      li.append(img, span);
      ul.appendChild(li);
    });
  }

  // ── Read group_id from URL ───────────────────────────────────────────────
  function getGroupIdFromURL() {
    return new URLSearchParams(window.location.search).get('group_id');
  }

  // ── Core: select a group, update URL, fetch & render ────────────────────
  async function selectGroup(groupId) {
    if (groupId === currentGroupId) return;

    // ── keep URL in sync ───────────────────────────────────────────────────
    history.pushState({ groupId }, '', `?group_id=${groupId}`);

    currentGroupId = groupId;

    // highlight active group
    document.querySelectorAll('#groups-list li').forEach(li => {
      li.classList.toggle('active', li.dataset.groupId == groupId);
    });

    // update header
    const group = groupsData.find(g => g.id == groupId);
    if (group) {
      document.getElementById('group-avatar').src = group.profile_pic || 'default.png';
      document.getElementById('group-name').textContent = group.name;
    }
    document.getElementById('members-list-container').style.display = 'none';

    // fetch & render messages
    const messages = await fetchMessages(groupId);
    renderMessages(messages);
    document.getElementById('message-input').value = '';
  }

  document.getElementById('info-btn').addEventListener('click', async () => {
  if (!currentGroupId) return;

  const group = groupsData.find(g => g.id == currentGroupId);
  if (!group) return;

  // Set group image and name
  document.getElementById('modal-group-pic').src = group.profile_pic || 'uploads/groups/default.png';
  document.getElementById('modal-group-name').textContent = group.name;

  // Set edit group link
  document.getElementById('edit-group-btn').href = `create_group.php?edit=${currentGroupId}`;

  // Fetch members
  const members = await fetchMembers(currentGroupId);

  // Sort leaders first
  members.sort((a, b) => (b.role === 'Leader') - (a.role === 'Leader'));

  // Update member list in modal
  const ul = document.getElementById('modal-members-list');
  ul.innerHTML = '';

  members.forEach(m => {
    const li = document.createElement('li');

    const img = document.createElement('img');
    img.src = m.profile_pic ? `profile_pictures/${m.profile_pic}` : 'default.png';
    img.alt = `${m.name}'s avatar`;
    img.className = 'avatar';

    const span = document.createElement('span');
    span.textContent = m.role === 'Leader' ? `${m.name} (Team Leader)` : m.name;

    li.append(img, span);
    ul.appendChild(li);
  });

  // Show total members count
  document.getElementById('member-count').textContent = members.length;

  // Show modal
  document.getElementById('group-info-modal').style.display = 'block';
});


  // close modal
  document.querySelector('.close-btn').addEventListener('click', () => {
    document.getElementById('group-info-modal').style.display = 'none';
  });
  window.addEventListener('click', e => {
    if (e.target.id === 'group-info-modal') {
      document.getElementById('group-info-modal').style.display = 'none';
    }
  });

  // ── Click on group avatar navigates to upload page ──────────────────────
  document.getElementById('group-avatar').addEventListener('click', () => {
    if (!currentGroupId) return;
    window.location.href = `upload_group_pic.php?group_id=${currentGroupId}`;
  });

  // ── Send new message ─────────────────────────────────────────────────────
  document.getElementById('chat-form').addEventListener('submit', async e => {
    e.preventDefault();
    if (!currentGroupId) {
      alert("Please select a group first!");
      return;
    }
    const input = document.getElementById('message-input');
    const message = input.value.trim();
    if (!message) return;

    const res = await fetch('send_group_message.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ group_id: currentGroupId, message })
    });
    const data = await res.json();
    if (data.success) {
      input.value = '';
      const messages = await fetchMessages(currentGroupId);
      renderMessages(messages);
    } else {
      alert('Failed to send message!');
    }
  });

  // ── Initialization ───────────────────────────────────────────────────────
  (async () => {
    groupsData = await fetchGroups();
    renderGroups(groupsData);

    // initial selection from URL or first group
    const init = getGroupIdFromURL() || (groupsData[0] && groupsData[0].id);
    if (init) selectGroup(init);
  })();

  // ── Handle Back/Forward navigation ────────────────────────────────────────
  window.addEventListener('popstate', e => {
    const id = e.state?.groupId || getGroupIdFromURL();
    if (id) selectGroup(id);
  });
</script>

</body>
</html>
