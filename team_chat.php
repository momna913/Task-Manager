<?php
session_start();

// Testing ke liye manually set karo (production mein login se set hoga)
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
    <style>
      /* Basic reset */
      * {
        box-sizing: border-box;
      }
      body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f7f9fc;
        color: #333;
        display: flex;
        height: 100vh;
        overflow: hidden;
      }

      /* Sidebar */
      #sidebar {
        width: 280px;
        background: #2c3e50;
        color: white;
        display: flex;
        flex-direction: column;
        padding: 20px;
        overflow-y: auto;
      }

      #sidebar h3 {
        margin-top: 0;
        margin-bottom: 15px;
        font-weight: 600;
        letter-spacing: 1px;
        font-size: 1.2rem;
        border-bottom: 1px solid #34495e;
        padding-bottom: 10px;
      }

      /* Groups list */
      #groups-list {
        list-style: none;
        padding: 0;
        margin: 0;
        flex-grow: 1;
      }

      #groups-list li {
        display: flex;
        align-items: center;
        padding: 10px 12px;
        cursor: pointer;
        border-radius: 5px;
        margin-bottom: 8px;
        transition: background-color 0.2s ease;
        gap: 12px;
      }

      #groups-list li:hover,
      #groups-list li.active {
        background-color: #3498db;
      }

      #groups-list li img.group-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #2980b9;
      }

      #groups-list li span.group-name {
        font-weight: 600;
        font-size: 1rem;
        user-select: none;
      }

      /* Main chat area */
      #main-chat {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        padding: 20px;
        background: white;
        box-shadow: inset 0 0 8px #ddd;
      }

      /* Group header above chat */
      #group-header {
        display: flex;
        align-items: center;
        padding-bottom: 10px;
        border-bottom: 1px solid #ddd;
        cursor: pointer;
        gap: 15px;
      }

      #group-header img.group-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #3498db;
        flex-shrink: 0;
        cursor: pointer;
        transition: transform 0.3s ease;
      }
      #group-header img.group-avatar:hover {
        transform: scale(1.05);
      }

      #group-header .group-name {
        font-size: 1.4rem;
        font-weight: 700;
        user-select: none;
        color: #2c3e50;
      }

      /* Members list (hidden by default) */
      #members-list-container {
        max-height: 150px;
        overflow-y: auto;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin: 10px 0 15px 0;
        padding: 10px;
        display: none; /* hidden by default */
        background: #f0f4f8;
      }

      #members-list {
        list-style: none;
        padding: 0;
        margin: 0;
      }

      #members-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px 8px;
        border-bottom: 1px solid #ccc;
      }

      #members-list li:last-child {
        border-bottom: none;
      }

      #members-list li img {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        object-fit: cover;
        border: 1.5px solid #3498db;
      }

      #members-list li span {
        font-weight: 600;
        color: #2c3e50;
      }

      /* Chat box */
      #chat-box {
        flex-grow: 1;
        overflow-y: auto;
        border: 1px solid #ccc;
        padding: 15px;
        border-radius: 10px;
        background: #fafafa;
        font-size: 15px;
      }

      /* Each message */
      .message {
        display: flex;
        margin-bottom: 15px;
        align-items: flex-start;
        gap: 10px;
      }

      /* Profile pic */
      .message img.avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #3498db;
      }

      /* Message content */
      .message-content {
        max-width: 80%;
      }

      .message-content .username {
        font-weight: 700;
        margin-bottom: 5px;
        color: #2c3e50;
      }

      .message-content .text {
        background: #ecf0f1;
        padding: 10px 15px;
        border-radius: 15px;
        word-wrap: break-word;
        line-height: 1.4;
      }

      /* Highlight own message differently */
      .message.self .message-content .text {
        background: #3498db;
        color: white;
      }

      /* Chat form */
      #chat-form {
        margin-top: 15px;
        display: flex;
        gap: 10px;
      }

      #message-input {
        flex-grow: 1;
        padding: 12px 15px;
        font-size: 16px;
        border-radius: 25px;
        border: 1px solid #ccd6f6;
        outline: none;
        transition: border-color 0.3s ease;
      }

      #message-input:focus {
        border-color: #3498db;
        box-shadow: 0 0 8px #3498dbaa;
      }

      #send-btn {
        background-color: #3498db;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 25px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
      }

      #send-btn:hover {
        background-color: #217dbb;
      }

      /* Scrollbar for chat box */
      #chat-box::-webkit-scrollbar {
        width: 8px;
      }

      #chat-box::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 8px;
      }

      #chat-box::-webkit-scrollbar-thumb {
        background: #bbb;
        border-radius: 8px;
      }

      #chat-box::-webkit-scrollbar-thumb:hover {
        background: #999;
      }

      /* Scrollbar for members list */
      #members-list-container::-webkit-scrollbar {
        width: 6px;
      }
      #members-list-container::-webkit-scrollbar-track {
        background: #e1e5eb;
        border-radius: 6px;
      }
      #members-list-container::-webkit-scrollbar-thumb {
        background: #a9b5c4;
        border-radius: 6px;
      }
      #members-list-container::-webkit-scrollbar-thumb:hover {
        background: #8892b0;
      }
    </style>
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
      <img src="" alt="Group Avatar" class="group-avatar" id="group-avatar" />
      <div class="group-name" id="group-name">Loading...</div>
    </div>

    <div id="members-list-container">
      <ul id="members-list">
        <!-- Members list dynamically loaded -->
      </ul>
    </div>

    <div id="chat-box">
      <!-- Messages will load here by JS -->
    </div>

    <form id="chat-form">
      <input type="text" id="message-input" placeholder="Type your message..." autocomplete="off" />
      <button type="submit" id="send-btn">Send</button>
    </form>
  </div>

<script>
  // Global state
  let currentGroupId = null;
  let groupsData = [];

  // Fetch groups from server (simulate with PHP)
  async function fetchGroups() {
    const res = await fetch('fetch_groups.php');
    const groups = await res.json();
    return groups;
  }

  // Fetch messages for a group
  async function fetchMessages(groupId) {
    const res = await fetch(`fetch_messages.php?group_id=${groupId}`);
    const messages = await res.json();
    return messages;
  }

  // Fetch members for a group
  async function fetchMembers(groupId) {
    const res = await fetch(`fetch_group_members.php?group_id=${groupId}`);
    const members = await res.json();
    return members;
  }

  // Render groups list in sidebar
  function renderGroups(groups) {
    const ul = document.getElementById('groups-list');
    ul.innerHTML = '';

    groups.forEach(group => {
      const li = document.createElement('li');
      li.dataset.groupId = group.id;

      // Profile pic
      const img = document.createElement('img');
      img.src = group.profile_pic || 'default_group_avatar.png';
      img.alt = `${group.name} avatar`;
      img.className = 'group-avatar';
      li.appendChild(img);

      // Group name
      const span = document.createElement('span');
      span.textContent = group.name;
      span.className = 'group-name';
      li.appendChild(span);

      li.addEventListener('click', () => {
        selectGroup(group.id);
      });

      ul.appendChild(li);
    });
  }

  // Select a group and load chat + header info
  async function selectGroup(groupId) {
    if(currentGroupId === groupId) return; // no reload if same

    currentGroupId = groupId;

    // Highlight active group in sidebar
    document.querySelectorAll('#groups-list li').forEach(li => {
      li.classList.toggle('active', li.dataset.groupId == groupId);
    });

    // Find group info from groupsData
    const group = groupsData.find(g => g.id == groupId);
    if (!group) return;

    // Update group header info
    const groupAvatar = document.getElementById('group-avatar');
    const groupName = document.getElementById('group-name');

    groupAvatar.src = group.profile_pic || 'default_group_avatar.png';
    groupName.textContent = group.name;

    // Hide members list initially
    document.getElementById('members-list-container').style.display = 'none';

    // Load messages
    const messages = await fetchMessages(groupId);
    renderMessages(messages);

    // Clear message input
    document.getElementById('message-input').value = '';
  }

  // Render chat messages
  function renderMessages(messages) {
    const chatBox = document.getElementById('chat-box');
    chatBox.innerHTML = '';

    messages.forEach(msg => {
      const msgDiv = document.createElement('div');
      msgDiv.classList.add('message');
      if (msg.sender_id == <?= $_SESSION['user_id'] ?>) {
        msgDiv.classList.add('self');
      }

      // User avatar
      const avatar = document.createElement('img');
      avatar.className = 'avatar';
      avatar.src = msg.sender_profile_pic || 'default_user_avatar.png';
      avatar.alt = msg.sender_name + "'s avatar";

      // Content div
      const content = document.createElement('div');
      content.className = 'message-content';

      // Username
      const username = document.createElement('div');
      username.className = 'username';
      username.textContent = msg.sender_name;

      // Text
      const text = document.createElement('div');
      text.className = 'text';
      text.textContent = msg.message;

      content.appendChild(username);
      content.appendChild(text);

      msgDiv.appendChild(avatar);
      msgDiv.appendChild(content);

      chatBox.appendChild(msgDiv);
    });

    // Scroll to bottom
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  // Render members list
  function renderMembers(members) {
    const ul = document.getElementById('members-list');
    ul.innerHTML = '';

    members.forEach(member => {
      const li = document.createElement('li');

      const img = document.createElement('img');
      img.src = member.profile_pic || 'default_user_avatar.png';
      img.alt = member.name + "'s avatar";

      const span = document.createElement('span');
      span.textContent = member.name;

      li.appendChild(img);
      li.appendChild(span);

      ul.appendChild(li);
    });
  }

  // Toggle members list visibility on clicking group header (except avatar)
  document.getElementById('group-header').addEventListener('click', async (e) => {
    const avatar = document.getElementById('group-avatar');
    // If clicked on avatar, do NOT toggle members list here (handled separately)
    if (e.target === avatar) return;

    const container = document.getElementById('members-list-container');
    if (container.style.display === 'block') {
      container.style.display = 'none';
    } else {
      // Load members and show
      if (!currentGroupId) return;
      const members = await fetchMembers(currentGroupId);
      renderMembers(members);
      container.style.display = 'block';
    }
  });

  // Clicking on group avatar in header - open gallery/profile change page
  document.getElementById('group-avatar').addEventListener('click', () => {
    if (!currentGroupId) return;

    // Redirect to gallery/profile change page with group id
    window.location.href = `group_gallery.php?group_id=${currentGroupId}`;
  });

  // Sending message
  document.getElementById('chat-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!currentGroupId) {
      alert("Please select a group first!");
      return;
    }

    const input = document.getElementById('message-input');
    const message = input.value.trim();
    if (!message) return;

    // Send message to server
    const res = await fetch('send_message.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ group_id: currentGroupId, message: message })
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

  // Initialize
  (async () => {
    groupsData = await fetchGroups();
    renderGroups(groupsData);
    if (groupsData.length > 0) {
      selectGroup(groupsData[0].id);
    }
  })();
</script>

</body>
</html>
