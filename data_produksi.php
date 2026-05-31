<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>PetroManage | Data Produksi</title>
    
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

        input:focus {
            border-color: #9B2226 !important;
            box-shadow: 0 0 0 4px rgba(155, 34, 38, 0.1) !important;
            background-color: #ffffff !important;
        }

        .custom-scrollbar::-webkit-scrollbar { height: 8px; width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 overflow-x-hidden">

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <main id="mainContent" class="pt-28 pb-12 px-8 transition-all duration-300 content-collapsed min-h-screen">
        
        <div class="mb-8 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Data Produksi Tahunan</h1>
                    <p class="text-sm text-gray-500 mt-1">Input rincian volume produksi dan estimasi pendapatan lapangan.</p>
                </div>
            </div>
            
            <button id="btnTambahData" class="bg-primary hover:bg-[#7a1a1e] text-white px-6 py-2.5 rounded-xl font-bold text-sm shadow-md shadow-primary/20 transition-all active:scale-95 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Tambah Data
            </button>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse min-w-[1000px]">
                    <thead class="bg-gray-50 text-gray-500 text-xs font-bold uppercase tracking-wider border-b border-gray-100">
                        <tr>
                            <th class="p-5">Tahun</th>
                            <th class="p-5">Produksi (bbl)</th>
                            <th class="p-5">Income (USD)</th>
                            <th class="p-5">OPEX</th>
                            <th class="p-5">Depresiasi</th>
                            <th class="p-5">Pajak</th>
                            <th class="p-5">NCF</th>
                            <th class="p-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelProduksi" class="text-sm font-medium text-gray-600 divide-y divide-gray-50">
                        <tr id="barisKosong">
                            <td colspan="8" class="text-center text-gray-400 py-16 bg-gray-50/30">
                                <span class="material-symbols-outlined text-4xl block mb-3 text-gray-300">database_off</span>
                                Belum ada record data produksi. Klik "Tambah Data" untuk memulai.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="bg-gray-50 p-5 border-t border-gray-100 flex justify-between items-center">
                <div class="flex items-center gap-2 text-sm text-gray-500">
                    <span>Total Baris:</span>
                    <span id="totalBaris" class="font-bold text-gray-800 bg-white border border-gray-200 px-3 py-1 rounded-lg">0</span>
                </div>
                <button class="bg-white border border-gray-200 text-gray-600 hover:bg-gray-100 hover:text-primary px-6 py-2.5 rounded-xl font-bold text-sm shadow-sm transition-all active:scale-95">
                    Simpan Perubahan
                </button>
            </div>
        </div>

    </main>

    <div id="modalInput" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[60] opacity-0 pointer-events-none transition-all duration-300 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md transform scale-95 transition-all duration-300" id="modalCard">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-800">Tambah Data Tahun Baru</h2>
                <button id="btnTutupModal" class="text-gray-400 hover:text-red-500 transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <div class="p-6 space-y-5">
                <div>
                    <label class="block mb-2 text-sm font-semibold text-gray-600">Tahun Proyek (Ke-)</label>
                    <input id="inputTahun" type="number" placeholder="Contoh: 1" class="w-full bg-gray-50 border-gray-200 text-gray-800 rounded-xl px-4 py-3 transition-all text-sm">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-semibold text-gray-600">Volume Produksi (bbl)</label>
                    <input id="inputVolume" type="number" placeholder="Contoh: 175000" class="w-full bg-gray-50 border-gray-200 text-gray-800 rounded-xl px-4 py-3 transition-all text-sm">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-semibold text-gray-600">Estimasi Income (USD)</label>
                    <input id="inputIncome" type="number" placeholder="Contoh: 5600000" class="w-full bg-gray-50 border-gray-200 text-gray-800 rounded-xl px-4 py-3 transition-all text-sm">
                </div>
            </div>
            
            <div class="p-6 border-t border-gray-100 flex justify-end gap-3 bg-gray-50 rounded-b-3xl">
                <button id="btnBatal" class="px-5 py-2.5 rounded-xl font-bold text-sm text-gray-500 hover:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button id="btnSimpanBaris" class="bg-primary hover:bg-[#7a1a1e] text-white px-6 py-2.5 rounded-xl font-bold text-sm shadow-md shadow-primary/20 transition-all active:scale-95">
                    Tambahkan
                </button>
            </div>
        </div>
    </div>

    <script>
        // Logika Sidebar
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

        // Logika Modal Pop-up
        const modal = document.getElementById('modalInput');
        const modalCard = document.getElementById('modalCard');
        const btnTambahData = document.getElementById('btnTambahData');
        const btnTutupModal = document.getElementById('btnTutupModal');
        const btnBatal = document.getElementById('btnBatal');

        function openModal() {
            modal.classList.remove('opacity-0', 'pointer-events-none');
            modalCard.classList.remove('scale-95');
            modalCard.classList.add('scale-100');
        }

        function closeModal() {
            modal.classList.add('opacity-0', 'pointer-events-none');
            modalCard.classList.remove('scale-100');
            modalCard.classList.add('scale-95');
        }

        btnTambahData.addEventListener('click', openModal);
        btnTutupModal.addEventListener('click', closeModal);
        btnBatal.addEventListener('click', closeModal);

        // Logika Tambah Baris ke Tabel
        const btnSimpanBaris = document.getElementById('btnSimpanBaris');
        const tabelProduksi = document.getElementById('tabelProduksi');
        const barisKosong = document.getElementById('barisKosong');
        const totalBaris = document.getElementById('totalBaris');
        let jumlahData = 0;

        btnSimpanBaris.addEventListener('click', () => {
            const tahun = document.getElementById('inputTahun').value || '-';
            const volume = document.getElementById('inputVolume').value ? parseFloat(document.getElementById('inputVolume').value).toLocaleString('en-US') : '-';
            const income = document.getElementById('inputIncome').value ? '$' + parseFloat(document.getElementById('inputIncome').value).toLocaleString('en-US') : '-';

            // Hilangkan status kosong jika ada
            if (barisKosong && barisKosong.parentNode) {
                barisKosong.remove();
            }

            // Buat elemen baris (tr) baru
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-primary-light/20 transition-colors group';
            tr.innerHTML = `
                <td class="p-5 font-bold text-gray-800">${tahun}</td>
                <td class="p-5">${volume}</td>
                <td class="p-5">${income}</td>
                <td class="p-5 text-gray-400 font-normal italic">Auto</td>
                <td class="p-5 text-gray-400 font-normal italic">Auto</td>
                <td class="p-5 text-gray-400 font-normal italic">Auto</td>
                <td class="p-5 text-gray-400 font-normal italic">Auto</td>
                <td class="p-5 text-center">
                    <button class="delete-btn text-gray-400 hover:text-red-500 hover:bg-red-50 p-2 rounded-lg transition-colors inline-flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">delete</span>
                    </button>
                </td>
            `;

            tabelProduksi.appendChild(tr);
            
            // Hitung jumlah baris
            jumlahData++;
            totalBaris.innerText = jumlahData;

            // Logika hapus baris
            tr.querySelector('.delete-btn').addEventListener('click', function() {
                tr.remove();
                jumlahData--;
                totalBaris.innerText = jumlahData;
                
                // Kembalikan state kosong jika habis
                if (jumlahData === 0) {
                    tabelProduksi.appendChild(barisKosong);
                }
            });

            // Bersihkan input dan tutup modal
            document.getElementById('inputTahun').value = '';
            document.getElementById('inputVolume').value = '';
            document.getElementById('inputIncome').value = '';
            closeModal();
        });
    </script>
</body>
</html>