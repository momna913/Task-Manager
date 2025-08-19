document.addEventListener("DOMContentLoaded", function () {
    fetchGroups();
  });
  
  function fetchGroups() {
    fetch("fetch_groups.php")
      .then((res) => res.json())
      .then((groups) => {
        const groupList = document.getElementById("groupList");
        groupList.innerHTML = "";
        groups.forEach((group) => {
          const li = document.createElement("li");
          li.innerHTML = `
            <img src="${group.profile_pic}" class="group-icon">
            <span>${group.name}</span>
          `;
          li.onclick = () => selectGroup(group.id, group.name, group.profile_pic);
          groupList.appendChild(li);
        });
      });
  }
  
  function selectGroup(groupId, groupName, groupPic) {
    document.getElementById("chat-header").style.display = "flex";
    document.getElementById("group-name").innerText = groupName;
    document.getElementById("group-pic").src = groupPic;
    document.getElementById("placeholder-text").style.display = "none";
    document.getElementById("chat-messages").innerHTML = ""; // clear previous messages
  
    // Optional: fetch messages for the group here
  }
  
  function sendMessage() {
    const input = document.getElementById("messageInput");
    const msg = input.value.trim();
    if (msg !== "") {
      // Implement sending logic (e.g. AJAX call to save_message.php)
      input.value = "";
    }
  }
  
  function uploadGroupPic() {
    alert("Upload Group Pic - To be implemented");
  }
  
  function toggleGroupInfo() {
    alert("Group Info Popup - To be implemented");
  }
//  .........fetce messges..........
function selectGroup(groupId) {
    // Store selected group globally if needed
    window.selectedGroupId = groupId;
  
    fetch(`fetch_messages.php?group_id=${groupId}`)
      .then(res => res.json())
      .then(messages => {
        if (messages.error) {
          alert(messages.error);
          return;
        }
  
        const chatContainer = document.getElementById('chat-messages');
        chatContainer.innerHTML = '';
  
        const currentUserId = parseInt(document.getElementById('current-user-id').value);
  
        messages.forEach(msg => {
          const msgDiv = document.createElement('div');
          msgDiv.classList.add('message');
          if (msg.sender_id === currentUserId) {
            msgDiv.classList.add('sent'); // right side
          } else {
            msgDiv.classList.add('received'); // left side
          }
  
          msgDiv.innerHTML = `
            <div class="sender-name">${msg.sender_name}</div>
            <div class="message-text">${msg.message}</div>
            <div class="timestamp">${new Date(msg.timestamp).toLocaleString()}</div>
          `;
  
          chatContainer.appendChild(msgDiv);
        });
  
        // Scroll to bottom
        chatContainer.scrollTop = chatContainer.scrollHeight;
      })
      .catch(console.error);
  }
  