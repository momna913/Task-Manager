<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Group Chat</title>
  <link rel="stylesheet" href="chat.css">
</head>
<body>
  <div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
      <h2>Group Chat</h2>
      <input type="text" id="searchGroup" placeholder="Search group...">
      <ul id="groupList">
        <!-- Groups will be loaded here dynamically -->
      </ul>
    </div>







    <!-- Chat Area -->
    <div class="chat-area">
      <!-- Header for selected group -->
      <div id="chat-header" class="chat-header" style="display: none;">
        <div class="group-info">
          <img id="group-pic" src="" alt="Group Pic" class="group-pic" onclick="uploadGroupPic()">
          <span id="group-name" class="group-name"></span>
        </div>
        <button class="info-btn" onclick="toggleGroupInfo()">ℹ️</button>
      </div>

      <!-- Chat Messages -->
      <div id="chat-messages" class="chat-messages">
        <p id="placeholder-text" class="placeholder-text">Select a group to chat with team</p>
      </div>
<!-- Hidden input for current user id -->
<input type="hidden" id="current-user-id" value="<?= $_SESSION['user_id'] ?>">

      <!-- Input Box -->
      <div class="chat-input">
        <input type="text" id="messageInput" placeholder="Type a message...">
        <button onclick="sendMessage()">Send</button>
      </div>
    </div>
  </div>

  <!-- Include JS -->
  <script src="chat.js"></script>
</body>
</html>
