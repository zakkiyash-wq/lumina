// app.js

document.addEventListener('DOMContentLoaded', () => {
    // Navigation
    const navBtns = document.querySelectorAll('.nav-btn');
    const sections = document.querySelectorAll('.content-section');

    navBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active classes
            navBtns.forEach(b => b.classList.remove('active'));
            sections.forEach(s => s.classList.remove('active'));

            // Add active to clicked
            btn.classList.add('active');
            const targetId = btn.getAttribute('data-target');
            document.getElementById(targetId).classList.add('active');
        });
    });

    // API Key Management
    const apiKeyInput = document.getElementById('apiKeyInput');
    const saveKeyBtn = document.getElementById('saveKeyBtn');
    const keyStatus = document.getElementById('keyStatus');

    // Load saved key
    const savedKey = localStorage.getItem('openRouterApiKey');
    if (savedKey) {
        apiKeyInput.value = savedKey;
    } else {
        // Prompt user to go to settings if no key
        setTimeout(() => {
            addSystemMessage("Selamat datang! Sepertinya Anda belum mengatur API Key. Silakan pergi ke menu 'Pengaturan' di sebelah kiri untuk memasukkan kunci OpenRouter Anda agar saya dapat berfungsi.");
        }, 1000);
    }

    saveKeyBtn.addEventListener('click', () => {
        const key = apiKeyInput.value.trim();
        if (key) {
            localStorage.setItem('openRouterApiKey', key);
            keyStatus.textContent = "Kunci berhasil disimpan! Siap digunakan.";
            keyStatus.className = "status-msg success";
        } else {
            keyStatus.textContent = "Mohon masukkan kunci yang valid.";
            keyStatus.className = "status-msg error";
        }
    });

    // Chat Logic
    const chatForm = document.getElementById('chatForm');
    const userInput = document.getElementById('userInput');
    const chatWindow = document.getElementById('chatWindow');

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = userInput.value.trim();
        if (!message) return;

        // 1. Add User Message
        addUserMessage(message);
        userInput.value = '';

        // 2. Check API Key
        const apiKey = localStorage.getItem('openRouterApiKey');
        if (!apiKey) {
            addSystemMessage("Error: API Key belum diatur. Silakan ke menu Pengaturan.");
            return;
        }

        // 3. Add Loading State
        const loadingId = addLoadingIndicator();

        try {
            // 4. Send request to PHP backend
            const response = await fetch('/api/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    message: message,
                    apiKey: apiKey
                })
            });

            const data = await response.json();

            // Remove loading
            removeMessage(loadingId);

            if (response.ok) {
                const botReply = data.choices[0].message.content;
                addSystemMessage(botReply);
            } else {
                let errorMsg = data.error;
                if (typeof data.error === 'object' && data.error !== null) {
                    errorMsg = data.error.message || JSON.stringify(data.error);
                }
                addSystemMessage(`Maaf, terjadi kesalahan: ${errorMsg || 'Unknown error'}`);
            }

        } catch (error) {
            removeMessage(loadingId);
            addSystemMessage(`Error Network: ${error.message}`);
        }
    });

    // UI Helpers
    function addUserMessage(text) {
        const div = document.createElement('div');
        div.className = 'message user-message';
        div.innerHTML = `
            <div class="avatar"><i class="fa-solid fa-user"></i></div>
            <div class="bubble">${escapeHtml(text)}</div>
        `;
        chatWindow.appendChild(div);
        scrollToBottom();
    }

    function addSystemMessage(markdownText) {
        const div = document.createElement('div');
        div.className = 'message';
        
        // Parse Markdown using marked.js
        const htmlContent = marked.parse(markdownText);
        
        div.innerHTML = `
            <div class="avatar"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
            <div class="bubble">${htmlContent}</div>
        `;
        chatWindow.appendChild(div);
        scrollToBottom();
    }

    function addLoadingIndicator() {
        const id = 'loading-' + Date.now();
        const div = document.createElement('div');
        div.className = 'message';
        div.id = id;
        div.innerHTML = `
            <div class="avatar"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
            <div class="bubble">
                <div class="typing-indicator">
                    <div class="typing-line"></div>
                    <div class="typing-line"></div>
                    <div class="typing-line"></div>
                </div>
            </div>
        `;
        chatWindow.appendChild(div);
        scrollToBottom();
        return id;
    }

    function removeMessage(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }

    function scrollToBottom() {
        chatWindow.scrollTop = chatWindow.scrollHeight;
    }

    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }
});
