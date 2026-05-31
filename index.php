<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>PetroManage | Dashboard</title>
    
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
        
        .sidebar-collapsed { width: 5rem !important; }
        .sidebar-collapsed .sidebar-text { opacity: 0; display: none; }
        .content-expanded { margin-left: 16rem !important; }
        .content-collapsed { margin-left: 5rem !important; }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 overflow-x-hidden">

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <main id="mainContent" class="pt-28 pb-12 px-8 transition-all duration-300 content-collapsed min-h-screen">
        
        <div class="flex flex-col sm:flex-row justify-between sm:items-end mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Dashboard Keekonomian Lapangan Migas</h1>
                <p class="text-sm text-gray-500 mt-1">Indikator real-time, kurva penurunan produksi, dan analisis keekonomian lapangan.</p>
            </div>
            <button class="mt-4 sm:mt-0 px-5 py-2.5 bg-primary text-white rounded-xl text-sm font-bold shadow-sm shadow-primary/30 hover:bg-[#7a1a1e] transition-all active:scale-95 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">download</span> Unduh Laporan
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            
            <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-primary-light text-primary rounded-2xl flex items-center justify-center">
                            <span class="material-symbols-outlined">oil_barrel</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm font-semibold mb-1 uppercase tracking-wider">Total Produksi Harian</p>
                        <p class="text-2xl font-bold text-gray-800"><span class="count-up" data-target="2500">0</span> <span class="text-sm text-gray-400 font-normal">bbl/d</span></p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-primary-light text-primary rounded-2xl flex items-center justify-center">
                            <span class="material-symbols-outlined">attach_money</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm font-semibold mb-1 uppercase tracking-wider">ICP / Harga Minyak</p>
                        <p class="text-2xl font-bold text-gray-800">$<span class="count-up" data-target="32">0</span>.00 <span class="text-sm text-gray-400 font-normal">/bbl</span></p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-primary-light text-primary rounded-2xl flex items-center justify-center">
                            <span class="material-symbols-outlined">account_balance_wallet</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm font-semibold mb-1 uppercase tracking-wider">Total Investasi</p>
                        <p class="text-2xl font-bold text-gray-800">$<span class="count-up" data-target="21">0</span>M</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-primary-light text-primary rounded-2xl flex items-center justify-center">
                            <span class="material-symbols-outlined">insights</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm font-semibold mb-1 uppercase tracking-wider">Net Cash Flow Cumulative</p>
                        <p class="text-2xl font-bold text-gray-800">$<span class="count-up" data-target="180">0</span>M</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-800 mb-1">Struktur Biaya Proyek</h2>
                    <p class="text-sm text-gray-500 mb-6">Persentase alokasi pengeluaran umur lapangan</p>
                </div>
                
                <div class="flex justify-center my-4 relative">
                    <svg width="180" height="180" viewBox="0 0 40 40" class="transform -rotate-90">
                        <path class="text-gray-100" stroke-width="4" stroke="currentColor" fill="none" d="M20 4.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        <path class="text-red-900" stroke-dasharray="45, 100" stroke-width="4" stroke="currentColor" fill="none" d="M20 4.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        <path class="text-red-700" stroke-dasharray="30, 100" stroke-dashoffset="-45" stroke-width="4" stroke="currentColor" fill="none" d="M20 4.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        <path class="text-red-500" stroke-dasharray="15, 100" stroke-dashoffset="-75" stroke-width="4" stroke="currentColor" fill="none" d="M20 4.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        <path class="text-red-300" stroke-dasharray="10, 100" stroke-dashoffset="-90" stroke-width="4" stroke="currentColor" fill="none" d="M20 4.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wide">Total</span>
                        <p class="text-2xl font-bold text-gray-800">$<span class="count-up" data-target="21">0</span>M</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-6 border-t border-gray-100 pt-4">
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-900 shrink-0"></span><span class="text-xs font-bold text-gray-600 truncate">CAPEX (45%)</span></div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-700 shrink-0"></span><span class="text-xs font-bold text-gray-600 truncate">OPEX (30%)</span></div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-500 shrink-0"></span><span class="text-xs font-bold text-gray-600 truncate">Non-Capital (15%)</span></div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-300 shrink-0"></span><span class="text-xs font-bold text-gray-600 truncate">Tax & Govt (10%)</span></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6 items-stretch">
            
            <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex flex-col h-full">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Kurva Decline Produksi</h2>
                        <p class="text-sm text-gray-500">Forecast vs Actual Production Rate (bbl/d)</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-semibold text-gray-500">
                        <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-primary"></span> Actual</div>
                        <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full border border-dashed border-primary bg-transparent"></span> Forecasted</div>
                    </div>
                </div>
                
                <div class="flex-1 min-h-[280px] relative w-full flex items-end">
                    <div class="absolute inset-0 flex flex-col justify-between pointer-events-none opacity-40">
                        <div class="border-t border-gray-200 w-full h-0"></div>
                        <div class="border-t border-gray-200 w-full h-0"></div>
                        <div class="border-t border-gray-200 w-full h-0"></div>
                        <div class="border-t border-gray-200 w-full h-0"></div>
                    </div>
                    
                    <div class="absolute inset-0 px-2">
                        <svg class="w-full h-full overflow-visible" preserveAspectRatio="none" viewBox="0 0 800 200">
                            <path d="M0,50 Q150,60 300,90" fill="none" stroke="#9B2226" stroke-linecap="round" stroke-width="4"></path>
                            <path d="M300,90 Q550,140 800,165" fill="none" stroke="#9B2226" stroke-dasharray="8,8" stroke-linecap="round" stroke-width="3" opacity="0.6"></path>
                            <path d="M0,50 Q150,60 300,90 Q550,140 800,165 L800,200 L0,200 Z" fill="url(#gradientMaroon)" opacity="0.1"></path>
                            
                            <defs>
                                <linearGradient id="gradientMaroon" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#9B2226"></stop>
                                    <stop offset="100%" stop-color="#ffffff"></stop>
                                </linearGradient>
                            </defs>
                            
                            <circle cx="300" cy="90" fill="#9B2226" r="6" stroke="#fff" stroke-width="2"></circle>
                        </svg>
                        
                        <div class="absolute left-[315px] top-[45px] bg-gray-800 text-white p-3 rounded-xl shadow-lg text-xs pointer-events-none z-10">
                            <p class="font-bold mb-0.5">Kondisi Q3 2025</p>
                            <p class="text-gray-300">Prod: 2,420 bbl/d</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-between mt-4 text-xs font-bold text-gray-400 px-2 border-t border-gray-100 pt-3">
                    <span>2023</span><span>2024</span><span>2025</span><span>2026</span><span>2027</span><span>2028</span>
                </div>
            </div>

            <div class="lg:col-span-1 flex flex-col gap-4 h-full">
                
                <div class="bg-white px-5 py-4 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between group hover:border-primary/30 transition-colors flex-1">
                    <div class="flex flex-col items-start gap-2.5">
                        <p class="text-ms font-semibold text-gray-400 uppercase tracking-wide leading-none">NPV (@10%)</p>
                        <span class="text-[10px] font-bold text-primary bg-primary-light px-2 py-1 rounded-md">Layak (NPV > 0)</span>
                    </div>
                    <p class="text-xl font-bold text-gray-800">$84.62M</p>
                </div>

                <div class="bg-white px-5 py-4 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between group hover:border-primary/30 transition-colors flex-1">
                    <div class="flex flex-col items-start gap-2.5">
                        <p class="text-ms font-semibold text-gray-400 uppercase tracking-wide leading-none">IRR</p>
                        <span class="text-[10px] font-bold text-primary bg-primary-light px-2 py-1 rounded-md">IRR > WACC (12%)</span>
                    </div>
                    <p class="text-xl font-bold text-gray-800">24.15%</p>
                </div>

                <div class="bg-white px-5 py-4 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between group hover:border-primary/30 transition-colors flex-1">
                    <div class="flex flex-col items-start gap-2.5">
                        <p class="text-ms font-semibold text-gray-400 uppercase tracking-wide leading-none">POT (Pay Out Time)</p>
                        <span class="text-[10px] font-bold text-primary bg-primary-light px-2 py-1 rounded-md">Target &lt; 5 Tahun</span>
                    </div>
                    <p class="text-xl font-bold text-gray-800">3.2 Tahun</p>
                </div>

                <div class="bg-white px-5 py-4 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between group hover:border-primary/30 transition-colors flex-1">
                    <div class="flex flex-col items-start gap-2.5">
                        <p class="text-ms font-semibold text-gray-400 uppercase tracking-wide leading-none">Profitability Index</p>
                        <span class="text-[10px] font-bold text-primary bg-primary-light px-2 py-1 rounded-md">Menguntungkan (&gt;1)</span>
                    </div>
                    <p class="text-xl font-bold text-gray-800">1.38</p>
                </div>

            </div>

        </div>

        <div class="w-full">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 flex flex-col">
                <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center bg-white rounded-t-3xl">
                    <h2 class="text-lg font-bold text-gray-800">Tabel Ringkasan Cash Flow</h2>
                    <a href="tabel_cashflow.php" class="text-sm font-bold text-primary hover:underline flex items-center gap-1">
                        Lihat Full Tabel <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
                
                <div class="p-4 sm:p-5">
                    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-gray-50 text-gray-500 text-xs font-bold uppercase tracking-wider">
                                <tr>
                                    <th class="py-3 px-4 border-b border-gray-100">Tahun</th>
                                    <th class="py-3 px-4 border-b border-gray-100 text-right">Prod <span class="normal-case font-normal">(Mbbl)</span></th>
                                    <th class="py-3 px-4 border-b border-gray-100 text-right">Income</th>
                                    <th class="py-3 px-4 border-b border-gray-100 text-right">Investasi</th>
                                    <th class="py-3 px-4 border-b border-gray-100 text-right">OPEX</th>
                                    <th class="py-3 px-4 border-b border-gray-100 text-right">Depresiasi</th>
                                    <th class="py-3 px-4 border-b border-gray-100 text-right">Taxable</th>
                                    <th class="py-3 px-4 border-b border-gray-100 text-right">Pajak</th>
                                    <th class="py-3 px-4 border-b border-gray-100 text-right text-primary">NCF</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm font-medium text-gray-700 divide-y divide-gray-50">
                                <tr class="hover:bg-primary-light/10 transition-colors">
                                    <td class="py-3 px-4 font-bold text-gray-800">0</td>
                                    <td class="py-3 px-4 text-right text-gray-400">-</td>
                                    <td class="py-3 px-4 text-right text-gray-400">-</td>
                                    <td class="py-3 px-4 text-right text-red-600 font-bold">21,000.00</td>
                                    <td class="py-3 px-4 text-right text-gray-400">-</td>
                                    <td class="py-3 px-4 text-right text-gray-400">-</td>
                                    <td class="py-3 px-4 text-right text-gray-400">-</td>
                                    <td class="py-3 px-4 text-right text-gray-400">-</td>
                                    <td class="py-3 px-4 text-right text-primary font-bold">-21,000.00</td>
                                </tr>
                                <tr class="hover:bg-primary-light/10 transition-colors">
                                    <td class="py-3 px-4 font-bold text-gray-800">1</td>
                                    <td class="py-3 px-4 text-right">175.00</td>
                                    <td class="py-3 px-4 text-right text-green-600">5,600.00</td>
                                    <td class="py-3 px-4 text-right text-gray-400">-</td>
                                    <td class="py-3 px-4 text-right text-red-500">180.00</td>
                                    <td class="py-3 px-4 text-right">1,050.00</td>
                                    <td class="py-3 px-4 text-right">4,370.00</td>
                                    <td class="py-3 px-4 text-right">2,228.70</td>
                                    <td class="py-3 px-4 text-right text-primary font-bold">2,141.30</td>
                                </tr>
                                <tr class="hover:bg-primary-light/10 transition-colors">
                                    <td class="py-3 px-4 font-bold text-gray-800">2</td>
                                    <td class="py-3 px-4 text-right">201.00</td>
                                    <td class="py-3 px-4 text-right text-green-600">6,432.00</td>
                                    <td class="py-3 px-4 text-right text-gray-400">-</td>
                                    <td class="py-3 px-4 text-right text-red-500">180.00</td>
                                    <td class="py-3 px-4 text-right">1,050.00</td>
                                    <td class="py-3 px-4 text-right">5,202.00</td>
                                    <td class="py-3 px-4 text-right">2,653.02</td>
                                    <td class="py-3 px-4 text-right text-primary font-bold">2,548.98</td>
                                </tr>
                                <tr class="hover:bg-primary-light/10 transition-colors">
                                    <td class="py-3 px-4 font-bold text-gray-800">3</td>
                                    <td class="py-3 px-4 text-right">217.00</td>
                                    <td class="py-3 px-4 text-right text-green-600">6,944.00</td>
                                    <td class="py-3 px-4 text-right text-gray-400">-</td>
                                    <td class="py-3 px-4 text-right text-red-500">180.00</td>
                                    <td class="py-3 px-4 text-right">1,050.00</td>
                                    <td class="py-3 px-4 text-right">5,714.00</td>
                                    <td class="py-3 px-4 text-right">2,914.14</td>
                                    <td class="py-3 px-4 text-right text-primary font-bold">2,799.86</td>
                                </tr>
                                <tr class="hover:bg-primary-light/10 transition-colors">
                                    <td class="py-3 px-4 font-bold text-gray-800">4</td>
                                    <td class="py-3 px-4 text-right">198.00</td>
                                    <td class="py-3 px-4 text-right text-green-600">6,336.00</td>
                                    <td class="py-3 px-4 text-right text-gray-400">-</td>
                                    <td class="py-3 px-4 text-right text-red-500">180.00</td>
                                    <td class="py-3 px-4 text-right">1,050.00</td>
                                    <td class="py-3 px-4 text-right">5,106.00</td>
                                    <td class="py-3 px-4 text-right">2,604.06</td>
                                    <td class="py-3 px-4 text-right text-primary font-bold">2,501.94</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

    </main>

    <script>
        const toggleBtn = document.getElementById('toggleBtn');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const toggleIcon = toggleBtn.querySelector('span');

        let isCollapsed = true;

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

        document.addEventListener("DOMContentLoaded", () => {
            const counters = document.querySelectorAll('.count-up');
            counters.forEach(counter => {
                const target = parseFloat(counter.getAttribute('data-target'));
                const speed = target / 50; 
                
                const updateCount = () => {
                    const count = parseFloat(counter.innerText);
                    if (count < target) {
                        const nextValue = count + speed;
                        counter.innerText = Math.ceil(nextValue);
                        setTimeout(updateCount, 20);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCount();
            });
        });
    </script>
</body>
</html>