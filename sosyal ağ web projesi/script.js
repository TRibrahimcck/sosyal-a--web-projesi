// Yeni paylaşım yapma işlemi
document.getElementById('postForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const postContent = document.getElementById('postContent').value;
    if (postContent) {
        const newPost = document.createElement('div');
        newPost.classList.add('post');
        newPost.textContent = postContent;
        document.querySelector('.posts').appendChild(newPost);
        document.getElementById('postContent').value = ''; // Textarea'yı temizle
    }
});

// Yeni mesaj gönderme işlemi
document.getElementById('messageForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const messageContent = document.getElementById('messageContent').value;
    if (messageContent) {
        const newMessage = document.createElement('div');
        newMessage.classList.add('message');
        newMessage.innerHTML = `<strong>Sen:</strong> ${messageContent}`;
        document.querySelector('.messages').appendChild(newMessage);
        document.getElementById('messageContent').value = ''; // Textarea'yı temizle
    }
});
