<?php 
    // Mendeteksi nama file yang sedang dibuka
    $current_page = basename($_SERVER['PHP_SELF']); 
    
    $active_class = "bg-primary-light text-primary font-semibold";
    $inactive_class = "text-gray-500 hover:bg-gray-50 hover:text-primary font-medium";
?>

<aside id="sidebar" class="sidebar-collapsed fixed top-14 left-0 h-[calc(100vh-3.5rem)] bg-white border-r border-gray-100 transition-all duration-300 z-80 w-64 flex flex-col overflow-hidden">
    
    <nav class="flex-1 overflow-y-auto py-6 px-3 flex flex-col gap-2 custom-scrollbar">
        
        <a href="index.php" class="flex items-center gap-3 px-3 py-3 rounded-xl transition-colors group <?= ($current_page == 'index.php') ? $active_class : $inactive_class; ?>">
            <span class="material-symbols-outlined shrink-0">dashboard</span>
            <span class="whitespace-nowrap sidebar-text">Dashboard</span>
        </a>

        <a href="parameter_ekonomi.php" class="flex items-center gap-3 px-3 py-3 rounded-xl transition-colors group <?= ($current_page == 'parameter_ekonomi.php') ? $active_class : $inactive_class; ?>">
            <span class="material-symbols-outlined shrink-0">settings_accessibility</span>
            <span class="whitespace-nowrap sidebar-text">Parameter Ekonomi</span>
        </a>

        <a href="data_produksi.php" class="flex items-center gap-3 px-3 py-3 rounded-xl transition-colors group <?= ($current_page == 'data_produksi.php') ? $active_class : $inactive_class; ?>">
            <span class="material-symbols-outlined shrink-0">analytics</span>
            <span class="whitespace-nowrap sidebar-text">Data Produksi</span>
        </a>

        <a href="tabel_cashflow.php" class="flex items-center gap-3 px-3 py-3 rounded-xl transition-colors group <?= ($current_page == 'tabel_cashflow.php') ? $active_class : $inactive_class; ?>">
            <span class="material-symbols-outlined shrink-0">table_view</span>
            <span class="whitespace-nowrap sidebar-text">Tabel Cash Flow</span>
        </a>

        <a href="sensitivitas.php" class="flex items-center gap-3 px-3 py-3 rounded-xl transition-colors group <?= ($current_page == 'sensitivitas.php') ? $active_class : $inactive_class; ?>">
            <span class="material-symbols-outlined shrink-0">candlestick_chart</span>
            <span class="whitespace-nowrap sidebar-text">Sensitivitas</span>
        </a>

    </nav>

</aside>