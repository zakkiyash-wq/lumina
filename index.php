<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumina - AI Makeup Artist</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&family=Playfair+Display:ital,wght@0,600;1,600&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Styles -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="app-container">
        <!-- Sidebar / Settings -->
        <aside class="sidebar">
            <div class="brand">
                <i class="fa-solid fa-sparkles"></i>
                <h1>Lumina</h1>
            </div>

            <div class="nav-links">
                <button class="nav-btn active" data-target="chat-section"><i class="fa-regular fa-comments"></i>
                    Konsultasi</button>
                <button class="nav-btn" data-target="settings-section"><i class="fa-solid fa-gear"></i>
                    Pengaturan</button>
            </div>

            <div class="user-status">
                <div class="status-indicator"></div>
                <span>Siap Membantu</span>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">

            <!-- Chat Section -->
            <section id="chat-section" class="content-section active">
                <div class="chat-header">
                    <h2>Beauty Assistant</h2>
                    <p>Tanyakan apa saja tentang makeup, skincare, dan gaya.</p>
                </div>

                <div class="chat-window" id="chatWindow">
                    <!-- Messages will appear here -->
                    <div class="message system-welcome">
                        <div class="avatar"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                        <div class="bubble">
                            Hai! Saya Lumina. Ada yang bisa saya bantu untuk penampilanmu hari ini? ✨
                        </div>
                    </div>
                </div>

                <div class="input-area">
                    <form id="chatForm">
                        <input type="text" id="userInput"
                            placeholder="Tulis pertanyaanmu di sini... (contoh: Tips makeup natural)"
                            autocomplete="off">
                        <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
                    </form>
                </div>
            </section>

            <!-- Settings Section -->
            <section id="settings-section" class="content-section">
                <div class="settings-container">
                    <h2>Pengaturan Aplikasi</h2>
                    <div class="card">
                        <h3><i class="fa-solid fa-key"></i> API Key OpenRouter</h3>
                        <p>Masukkan API Key OpenRouter Anda agar Lumina dapat berpikir.</p>
                        <input type="password" id="apiKeyInput" placeholder="sk-or-...">
                        <button id="saveKeyBtn" class="btn-primary">Simpan Kunci</button>
                        <p class="status-msg" id="keyStatus"></p>
                    </div>

                    <div class="card info-card">
                        <h3>Tentang Lumina</h3>
                        <p>Aplikasi Desktop AI Makeup Assistant berbasis Web Technology.</p>
                        <p>Dibuat untuk Tugas Akhir Program Studi Sistem Teknologi Informasi.</p>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <!-- Marked JS for Markdown parsing -->
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>

</html>