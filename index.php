<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Analytics Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
<div class="app-container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo">
            <i class='bx bxl-instagram'></i>
            <h1>InstaPen</h1>
        </div>
        <nav>
            <a href="#" class="menu-item active" data-page="dashboard" data-track="dashboard"><i class='bx bx-home'></i> Dashboard</a>
            <a href="#" class="menu-item" data-page="profil" data-track="profil"><i class='bx bx-user'></i> Profil</a>
            <a href="#" class="menu-item" data-page="statistik"><i class='bx bx-bar-chart-alt-2'></i> Statistik</a>
            <a href="#" class="menu-item" data-page="notifikasi"><i class='bx bx-bell'></i> Notifikasi</a>
            <a href="#" class="menu-item" data-page="pengaturan" data-track="setting"><i class='bx bx-cog'></i> Pengaturan</a>
        </nav>
        <div class="logout">
            <a href="#"><i class='bx bx-log-out'></i> Keluar</a>
        </div>
    </aside>

    <!-- Konten utama -->
    <main class="main-content" id="content-area">
        <?php include 'pages/dashboard.php'; ?>
    </main>

    <!-- Sidebar kanan -->
    <aside class="rightbar">
        <div class="profile-box">
            <img src="https://i.pravatar.cc/100" alt="User">
            <h4>Admin</h4>
            <p>Data Insight Manager</p>
        </div>
        <div class="suggestions">
            <h3>Top User</h3>
            <ul>
                <li><img src="https://i.pravatar.cc/50?u=1"><span>@nina_analytics</span></li>
                <li><img src="https://i.pravatar.cc/50?u=2"><span>@agus_data</span></li>
                <li><img src="https://i.pravatar.cc/50?u=3"><span>@rio_stats</span></li>
            </ul>
        </div>
    </aside>
</div>

<!-- Script navigasi dan tracking -->
<script>
document.querySelectorAll('.menu-item').forEach(item => {
    item.addEventListener('click', e => {
        e.preventDefault();
        const page = item.getAttribute('data-page');
        const track = item.getAttribute('data-track');
        const userId = localStorage.getItem('userId') || Math.random().toString(36).substr(2, 9);
        localStorage.setItem('userId', userId);

        // catat klik ke database
        if (track) {
            fetch('track.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: userId, button_clicked: track })
            });
        }

        // ubah active class
        document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
        item.classList.add('active');

        // ambil konten halaman
        fetch('pages/' + page + '.php')
            .then(res => res.text())
            .then(html => document.getElementById('content-area').innerHTML = html);
    });
});
</script>
</body>
</html>
