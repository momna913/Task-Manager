document.getElementById('chat-form').addEventListener('submit', async function (e) {
  e.preventDefault();

  const input = document.getElementById('message-input');
  const message = input.value.trim();

  if (!message || !currentGroupId) return;

  const res = await fetch('send_group_message.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `group_id=${encodeURIComponent(currentGroupId)}&message=${encodeURIComponent(message)}`
  });

  const result = await res.json();
  if (result.success) {
    input.value = '';
    loadMessages(currentGroupId);
  } else {
    alert(result.error || 'Failed to send message');
  }
});

async function fetchMessages(groupId) {
  const res = await fetch(`fetch_messages.php?group_id=${encodeURIComponent(groupId)}`);
  return await res.json();
}

async function loadMessages(groupId) {
  const messages = await fetchMessages(groupId);
  const box = document.getElementById('chat-box');
  box.innerHTML = '';

  messages.forEach(msg => {
    const isSelf = msg.sender_id == currentUserId;

    const div = document.createElement('div');
    div.className = 'message' + (isSelf ? ' self' : '');

    div.innerHTML = `
      <img src="${msg.profile_pic || 'default_avatar.png'}" class="avatar" />
      <div class="message-content">
        <div class="username">${msg.sender_name}</div>
        <div class="text">${msg.message}</div>
      </div>
    `;
    box.appendChild(div);
  });

  box.scrollTop = box.scrollHeight;
}
