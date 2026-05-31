<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>PetroManage | Tabel Cash Flow</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              primary: "#9D0208",       
              "primary-light": "#FFF0F0", 
              surface: "#F9FAFB",       
            },
            fontFamily: {
              sans: ['Inter', 'sans-serif'],
            }
          }
        }
      }
    </script>

    <style>
        body { background-color: #F9FAFB; }
        .material-symbols-outlined { vertical-align: middle; }
        
        /* Layout CSS */
        .sidebar-collapsed { width: 5rem !important; }
        .sidebar-collapsed .sidebar-text { opacity: 0; display: none; }
        .content-expanded { margin-left: 16rem !important; }
        .content-collapsed { margin-left: 5rem !important; }

        /* Custom Scrollbar untuk Tabel Horizontal */
        .custom-scrollbar::-webkit-scrollbar { height: 10px; width: 10px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f3f4f6; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #9B2226; }
        
        /* Sticky Header Tabel */
        .table-header-sticky th {
            position: sticky;
            top: 0;
            background-color: #f9fafb;
            z-index: 10;
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 overflow-x-hidden">

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <main id="mainContent" class="pt-28 pb-12 px-8 transition-all duration-300 content-collapsed min-h-screen">
        
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Tabel Net Cash Flow</h1>
                    <p class="text-sm text-gray-500 mt-1">Rincian aliran dana masuk dan keluar selama umur proyek.</p>
                </div>
            </div>
            
            <div class="flex gap-3">
                <button class="bg-white border border-gray-200 text-gray-600 hover:text-primary px-5 py-2.5 rounded-xl font-bold text-sm shadow-sm transition-all active:scale-95 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">table_chart</span>
                    Export Excel
                </button>
                <button class="bg-primary hover:bg-[#7a1a1e] text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-md shadow-primary/20 transition-all active:scale-95 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
                    Export PDF
                </button>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
            <div class="overflow-auto custom-scrollbar max-h-[65vh]">
                <table class="w-full text-left border-collapse min-w-[1200px]">
                    <thead class="text-gray-500 text-xs font-bold uppercase tracking-wider table-header-sticky">
                        <tr class="border-b border-gray-200">
                            <th class="p-4 text-center border-r border-gray-100" rowspan="2">Tahun</th>
                            <th class="p-4 text-center border-r border-gray-100" rowspan="2">Produksi<br><span class="text-[10px] text-gray-400 normal-case">(Mbbl)</span></th>
                            <th class="p-4 text-center border-r border-gray-100" rowspan="2">Income<br><span class="text-[10px] text-gray-400 normal-case">($M)</span></th>
                            <th class="p-4 text-center border-r border-gray-100" colspan="2">Investasi</th>
                            <th class="p-4 text-center border-r border-gray-100" rowspan="2">OPEX<br><span class="text-[10px] text-gray-400 normal-case">($M)</span></th>
                            <th class="p-4 text-center border-r border-gray-100" rowspan="2">Depresiasi<br><span class="text-[10px] text-gray-400 normal-case">($M)</span></th>
                            <th class="p-4 text-center border-r border-gray-100" rowspan="2">Taxable<br>Income <span class="text-[10px] text-gray-400 normal-case">($M)</span></th>
                            <th class="p-4 text-center border-r border-gray-100" rowspan="2">Tax<br><span class="text-[10px] text-gray-400 normal-case">($M)</span></th>
                            <th class="p-4 text-center bg-primary-light/50 text-primary" rowspan="2">Net Cash Flow<br><span class="text-[10px] text-primary/60 normal-case">Undiscounted ($M)</span></th>
                        </tr>
                        <tr class="border-b border-gray-200 shadow-sm">
                            <th class="p-3 text-center border-r border-gray-100 bg-gray-50/50">Capital</th>
                            <th class="p-3 text-center border-r border-gray-100 bg-gray-50/50">Non-Cap</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm font-medium text-gray-700 divide-y divide-gray-100">
                        
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="p-4 text-center font-bold">0</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right text-red-600 font-bold bg-red-50/30">13,000</td>
                            <td class="p-4 text-right text-red-600 font-bold bg-red-50/30">8,000</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right font-bold text-red-600 bg-primary-light/30">-21,000</td>
                        </tr>

                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="p-4 text-center font-bold">1</td>
                            <td class="p-4 text-right">175.00</td>
                            <td class="p-4 text-right text-green-600">5,600.00</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right text-red-600">180.00</td>
                            <td class="p-4 text-right text-gray-500">1,050.00</td>
                            <td class="p-4 text-right">4,370.00</td>
                            <td class="p-4 text-right text-red-600">2,228.70</td>
                            <td class="p-4 text-right font-bold text-primary bg-primary-light/10">2,141.30</td>
                        </tr>

                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="p-4 text-center font-bold">2</td>
                            <td class="p-4 text-right">201.00</td>
                            <td class="p-4 text-right text-green-600">6,432.00</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right text-red-600">180.00</td>
                            <td class="p-4 text-right text-gray-500">1,050.00</td>
                            <td class="p-4 text-right">5,202.00</td>
                            <td class="p-4 text-right text-red-600">2,653.02</td>
                            <td class="p-4 text-right font-bold text-primary bg-primary-light/10">2,548.98</td>
                        </tr>

                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="p-4 text-center font-bold">3</td>
                            <td class="p-4 text-right">217.00</td>
                            <td class="p-4 text-right text-green-600">6,944.00</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right text-red-600">180.00</td>
                            <td class="p-4 text-right text-gray-500">1,050.00</td>
                            <td class="p-4 text-right">5,714.00</td>
                            <td class="p-4 text-right text-red-600">2,914.14</td>
                            <td class="p-4 text-right font-bold text-primary bg-primary-light/10">2,799.86</td>
                        </tr>
                        
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="p-4 text-center font-bold">4</td>
                            <td class="p-4 text-right">198.00</td>
                            <td class="p-4 text-right text-green-600">6,336.00</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right text-gray-400">-</td>
                            <td class="p-4 text-right text-red-600">180.00</td>
                            <td class="p-4 text-right text-gray-500">1,050.00</td>
                            <td class="p-4 text-right">5,106.00</td>
                            <td class="p-4 text-right text-red-600">2,604.06</td>
                            <td class="p-4 text-right font-bold text-primary bg-primary-light/10">2,501.94</td>
                        </tr>

                    </tbody>
                    
                    <tfoot class="bg-gray-100 text-sm font-bold border-t-2 border-gray-300">
                        <tr>
                            <td class="p-4 text-center">TOTAL</td>
                            <td class="p-4 text-right">791.00</td>
                            <td class="p-4 text-right text-green-700">25,312.00</td>
                            <td class="p-4 text-right text-red-700">13,000</td>
                            <td class="p-4 text-right text-red-700">8,000</td>
                            <td class="p-4 text-right text-red-700">720.00</td>
                            <td class="p-4 text-right text-gray-700">4,200.00</td>
                            <td class="p-4 text-right">20,392.00</td>
                            <td class="p-4 text-right text-red-700">10,399.92</td>
                            <td class="p-4 text-right text-primary text-lg">-11,007.92</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </main>

    <script>
        const toggleBtn = document.getElementById('toggleBtn');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const toggleIcon = toggleBtn.querySelector('span');
        let isCollapsed = true; // Sesuai revisi sebelumnya

        toggleBtn.addEventListener('click', () => {
            isCollapsed = !isCollapsed;
            if (isCollapsed) {
                sidebar.classList.add('sidebar-collapsed');
                mainContent.classList.remove('content-expanded');
                mainContent.classList.add('content-collapsed');
                toggleIcon.innerText = 'menu';
            } else {
                sidebar.classList.remove('sidebar-collapsed');
                mainContent.classList.remove('content-collapsed');
                mainContent.classList.add('content-expanded');
                toggleIcon.innerText = 'menu_open';
            }
        });
    </script>
</body>
</html>