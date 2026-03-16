<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Makanan - Intern Project</title>
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 p-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Menu Restoran</h1>
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition shadow-md">
                <i class="fas fa-plus mr-2"></i>Tambah Menu WOI
            </button>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-center">No</th>
                        <th class="px-6 py-4 font-semibold">Nama Menu</th>
                        <th class="px-6 py-4 font-semibold">Kategori</th>
                        <th class="px-6 py-4 font-semibold">Harga</th>
                        <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="menu-body" class="divide-y divide-gray-100 text-gray-700">
                    </tbody>
            </table>
        </div>
        
        <p class="mt-4 text-sm text-gray-500 italic">* Klik tombol keranjang untuk simulasi pilih menu.</p>
    </div>

    <script>
        // Data Menu
        const menuData = [
            { id: 1, nama: "Nasi Goreng Spesial", kategori: "Food", harga: 25000 },
            { id: 2, nama: "Mie Ayam Jamur", kategori: "Food", harga: 18000 },
            { id: 3, nama: "Es Teh Manis", kategori: "Drink", harga: 5000 },
            { id: 4, nama: "Ayam Bakar Madu", kategori: "Food", harga: 32000 },
            { id: 5, nama: "Juice Alpukat", kategori: "Drink", harga: 15000 }
        ];

        const menuBody = document.getElementById('menu-body');

        // Fungsi Render Tabel
        function renderMenu() {
            menuBody.innerHTML = menuData.map((item, index) => `
                <tr class="hover:bg-indigo-50 transition-colors group">
                    <td class="px-6 py-4 text-center font-medium">${index + 1}</td>
                    <td class="px-6 py-4 font-semibold">${item.nama}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-medium 
                            ${item.kategori === 'Food' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700'}">
                            ${item.kategori}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-indigo-600 font-bold">
                        Rp ${item.harga.toLocaleString('id-ID')}
                    </td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <button onclick="orderItem('${item.nama}')" class="text-gray-400 hover:text-indigo-600 transition">
                            <i class="fas fa-shopping-cart"></i>
                        </button>
                        <button onclick="deleteRow(this)" class="text-gray-400 hover:text-red-600 transition">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        // Fungsi Interaksi
        function orderItem(name) {
            alert(`Berhasil menambahkan ${name} ke pesanan!`);
        }

        function deleteRow(btn) {
            if(confirm('Hapus menu ini?')) {
                const row = btn.closest('tr');
                row.classList.add('opacity-0', 'transition-opacity', 'duration-300');
                setTimeout(() => row.remove(), 300);
            }
        }

        // Jalankan saat load
        renderMenu();
    </script>
</body>
</html><?php /**PATH C:\laragon\www\lara12\resources\views/menu.blade.php ENDPATH**/ ?>