<?php
// Pastikan BASE_PATH sudah didefinisikan
if (!defined('BASE_PATH')) {
    die('Error: BASE_PATH not defined. Include config/database.php first.');
}

$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-tools"></i> SERVICEFLOW
    </div>
    <ul class="nav flex-column mt-4">
        <li class="nav-item">
            <a class="nav-link <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>" 
               href="<?= BASE_PATH ?>admin/dashboard.php">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($current_dir == 'services') ? 'active' : '' ?>" 
               href="<?= BASE_PATH ?>admin/services/">
                <i class="fas fa-tasks"></i> Manajemen Jasa
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($current_dir == 'orders') ? 'active' : '' ?>" 
               href="<?= BASE_PATH ?>admin/orders/">
                <i class="fas fa-shopping-cart"></i> Order Service
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($current_dir == 'providers') ? 'active' : '' ?>" 
               href="<?= BASE_PATH ?>admin/providers/">
                <i class="fas fa-users"></i> Teknisi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($current_dir == 'spareparts') ? 'active' : '' ?>" 
               href="<?= BASE_PATH ?>admin/spareparts/">
                <i class="fas fa-cogs"></i> Spare Parts
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($current_dir == 'reports') ? 'active' : '' ?>" 
               href="<?= BASE_PATH ?>admin/reports/">
                <i class="fas fa-chart-bar"></i> Laporan
            </a>
        </li>
        <li class="nav-item mt-auto pt-3 border-top border-white border-opacity-10">
            <a class="nav-link text-white" href="<?= BASE_PATH ?>logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>

<style>
    .sidebar {
        width: 260px;
        background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
        color: white;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        padding: 20px 0;
        z-index: 1000;
    }
    .sidebar-brand {
        padding: 20px 25px;
        font-size: 24px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .nav-link {
        color: rgba(255,255,255,0.85);
        padding: 14px 25px;
        display: flex;
        align-items: center;
        gap: 15px;
        transition: all 0.3s;
        border-left: 4px solid transparent;
        font-weight: 500;
        text-decoration: none;
    }
    .nav-link:hover, .nav-link.active {
        background: rgba(255,255,255,0.1);
        color: white;
        border-left: 4px solid white;
    }
    .nav-link i {
        width: 24px;
        text-align: center;
        font-size: 18px;
    }
    @media (max-width: 992px) {
        .sidebar {
            transform: translateX(-100%);
        }
        .sidebar.show {
            transform: translateX(0);
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.querySelector('.sidebar');
        const menuToggle = document.createElement('button');
        menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
        menuToggle.className = 'btn btn-primary d-md-none position-fixed top-0 start-0 m-3 shadow';
        menuToggle.style.zIndex = '10000';
        menuToggle.onclick = function() {
            sidebar.classList.toggle('show');
            if (!document.querySelector('.sidebar-overlay') && sidebar.classList.contains('show')) {
                const overlay = document.createElement('div');
                overlay.className = 'sidebar-overlay';
                overlay.style.cssText = `position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 999;`;
                overlay.onclick = function() { sidebar.classList.remove('show'); this.remove(); };
                document.body.appendChild(overlay);
            } else if (!sidebar.classList.contains('show')) {
                document.querySelector('.sidebar-overlay')?.remove();
            }
        };
        document.body.appendChild(menuToggle);

        document.addEventListener('click', function(e) {
            if (window.innerWidth < 992 && sidebar.classList.contains('show') && 
                !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                sidebar.classList.remove('show');
                document.querySelector('.sidebar-overlay')?.remove();
            }
        });

        // Active menu berdasarkan path
        const currentPath = window.location.pathname;
        document.querySelectorAll('.nav-link').forEach(link => {
            const href = link.getAttribute('href');
            if (href && currentPath.includes(href)) {
                link.classList.add('active');
            }
        });
    });
</script>