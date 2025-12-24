document.addEventListener('DOMContentLoaded', () => {
    // URL Backend Laravel (Sesuaikan jika portnya beda)
    const API_URL = 'http://127.0.0.1:8000/api/iphones';
    // URL untuk akses gambar (Storage Link Laravel)
    const STORAGE_URL = 'http://127.0.0.1:8000/storage/';

    const productList = document.getElementById('product-list');
    const loading = document.getElementById('loading');
    const btnLogout = document.getElementById('btn-logout');

    // Fungsi Fetch Data Produk
    async function fetchProducts() {
        try {
            const response = await fetch(API_URL);
            const result = await response.json();

            if (result.success) {
                renderProducts(result.data);
            } else {
                loading.innerHTML = '<p class="text-red-500">Gagal memuat data produk.</p>';
            }
        } catch (error) {
            console.error('Error:', error);
            loading.innerHTML = '<p class="text-red-500">Terjadi kesalahan koneksi ke server.</p>';
        }
    }

    // Fungsi Render HTML Card Produk
    function renderProducts(products) {
        loading.classList.add('hidden'); // Sembunyikan loading
        productList.classList.remove('hidden'); // Tampilkan grid

        products.forEach(product => {
            // Format harga ke Rupiah
            // Catatan: Di DB kamu harga tersimpan string "7.000.000", 
            // kita tampilkan langsung saja atau format ulang jika perlu.
            const price = product.price; 

            // Card HTML Template
            const card = `
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 flex flex-col h-full border border-gray-100">
                    <div class="h-64 w-full bg-gray-50 flex items-center justify-center p-4 relative group">
                        <img src="${STORAGE_URL}${product.image}" 
                             alt="${product.model}" 
                             class="max-h-full max-w-full object-contain transition-transform duration-300 group-hover:scale-110"
                             onerror="this.src='https://via.placeholder.com/300x400?text=No+Image'">
                        
                        <div class="absolute top-2 right-2 bg-black text-white text-xs font-bold px-2 py-1 rounded">
                            ${product.storage}
                        </div>
                    </div>
                    
                    <div class="p-5 flex flex-col flex-grow">
                        <h3 class="text-lg font-bold text-gray-900 mb-1">${product.model}</h3>
                        <p class="text-sm text-gray-500 mb-4">Warna: ${product.color}</p>
                        
                        <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-lg font-bold text-blue-600">Rp ${price}</span>
                            <button class="bg-black text-white p-2 rounded-full hover:bg-gray-800 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            // Masukkan ke dalam container grid
            productList.innerHTML += card;
        });
    }

    // Event Listener Logout (Dummy dulu karena belum ada Auth)
    btnLogout.addEventListener('click', () => {
        alert('Anda akan logout (arahkan ke login nanti)');
        window.location.href = 'Login.html';
    });

    // Panggil fungsi saat halaman dimuat
    fetchProducts();
});