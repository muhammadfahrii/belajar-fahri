<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang Kami | User Analytics</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <div class="logo">Analytica</div>
        <div class="profile"></div>
    </div>

    <div class="container">
        <h1>Tentang Kami</h1>
        <p>Website ini dibuat untuk mempelajari analisis perilaku pengguna dengan gaya Instagram Dark Mode.</p>

        <button id="btn-home">Kembali ke Home</button>
    </div>

    <script>
        let userId = localStorage.getItem('userId');
        let startTime = Date.now();

        fetch('track.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ user_id: userId, page_visited: 'about.php' })
        });

        document.getElementById('btn-home').addEventListener('click', () => {
            fetch('track.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: userId, button_clicked: 'btn-home' })
            });
            window.location.href = 'index.php';
        });

        window.addEventListener('beforeunload', () => {
            let duration = Math.floor((Date.now() - startTime) / 1000);
            fetch('track.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: userId, duration: duration })
            });
        });
    </script>
</body>
</html>
