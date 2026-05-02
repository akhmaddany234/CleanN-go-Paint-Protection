<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'page_input_transaksi';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SICUMIL - Sistem Cuci Mobil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Page Specific CSS -->
    <?php if($page == 'page_input_transaksi'): ?>
        <link rel="stylesheet" href="assets/css/page_input_transaksi.css">
    <?php elseif($page == 'page_data_transaksi'): ?>
        <link rel="stylesheet" href="assets/css/page_data_transaksi.css">
    <?php elseif($page == 'page_invoice'): ?>
        <link rel="stylesheet" href="assets/css/page_invoice.css">
    <?php endif; ?>
</head>
<body>

    <!-- HEADER FULL WIDTH -->
    <header class="main-header">
        <div class="header-left">
            <!-- Tombol toggle tidak diperlukan lagi, bisa dihapus atau di-comment -->
            <!-- <button class="toggle-sidebar" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button> -->
            <h1>SICUMIL</h1>
        </div>
        <div class="header-right">
            <span class="admin-name">Admin</span>
            <i class="fa-solid fa-user-circle"></i>
        </div>
    </header>

    <!-- LAYOUT UTAMA (Sidebar + Content) -->
    <div class="app-layout">
        
        <!-- SIDEBAR (Include dari file terpisah) -->
        <?php include 'sidebar.php'; ?>

        <!-- OVERLAY untuk menutup sidebar saat klik di luar -->
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <div class="content-wrapper">
                <?php
                $file = "pages/" . $page . ".php";
                if (file_exists($file)) {
                    include $file;
                } else {
                    echo "<div class='error-page'>
                            <h2>⚠️ Halaman tidak ditemukan</h2>
                            <p>Halaman yang Anda cari tidak tersedia.</p>
                          </div>";
                }
                ?>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>