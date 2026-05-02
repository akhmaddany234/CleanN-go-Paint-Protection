<?php
$current_page = isset($_GET['page']) ? $_GET['page'] : 'page_input_transaksi';
?>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-menu">
        <div class="logo-section">
            <i class="fa-solid fa-car-side"></i>
            <span class="logo-text">SICUMIL</span>
        </div>
        <nav class="nav-menu">
            <a href="?page=page_input_transaksi" class="nav-item <?php echo $current_page == 'page_input_transaksi' ? 'active' : ''; ?>">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Input Transaksi</span>
            </a>
            <a href="?page=page_data_transaksi" class="nav-item <?php echo $current_page == 'page_data_transaksi' ? 'active' : ''; ?>">
                <i class="fa-solid fa-table-list"></i>
                <span>Data Transaksi</span>
            </a>
            <a href="?page=page_invoice" class="nav-item <?php echo $current_page == 'page_invoice' ? 'active' : ''; ?>">
                <i class="fa-solid fa-receipt"></i>
                <span>Invoice</span>
            </a>
        </nav>
        <div class="footer-section">
            <div class="user-info">
                <i class="fa-solid fa-user-circle"></i>
                <span>Admin</span>
            </div>
        </div>
    </div>
</aside>