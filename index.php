<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Deteksi Spam</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">
    <div class="phone-frame">
        <div class="header">yusuf (Pengirim)</div>
        <div class="chat-area" id="chatUserA"></div>
        <div class="input-area">
            <input type="text" id="inputUserA" placeholder="Ketik pesan..." onkeypress="handleEnter(event)">
            <button onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <div class="phone-frame">
        <div class="header">dika (Penerima)</div>
        <div class="chat-area" id="chatUserB"></div>
        <div class="input-area">
            <input type="text" placeholder="Balas pesan..." disabled>
            <button disabled><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
</div>

<script>
    async function sendMessage() {
        const inputField = document.getElementById('inputUserA');
        const text = inputField.value.trim();
        
        if (!text) return;

        inputField.value = '';
        inputField.focus();  

        try {
            const response = await fetch('./detect.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text })
            });

            if (!response.ok) throw new Error('Gagal terhubung ke detect.php');

            const data = await response.json();
            const isSpam = data.is_spam; 
            renderMessage('chatUserA', text, 'outgoing', false); 

            setTimeout(() => {
                renderMessage('chatUserB', text, 'incoming', isSpam);
            }, 500);

        } catch (error) {
            console.error("Error:", error); 
        }
    }
    function renderMessage(elementId, text, type, isSpam) {
        const chatBox = document.getElementById(elementId);
        const bubble = document.createElement('div');
        bubble.className = `message ${type}`;
        
        let content = text;
        
        if (isSpam) {
            content += `<span class="spam-warning"><i class="fas fa-exclamation-triangle"></i> Terdeteksi Spam</span>`;
        }
        
        bubble.innerHTML = content;
        chatBox.appendChild(bubble);
        chatBox.scrollTop = chatBox.scrollHeight; 
    }

    function handleEnter(e) {
        if (e.key === 'Enter') sendMessage();
    }
</script>

</body>
</html>