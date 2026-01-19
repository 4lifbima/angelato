<!-- admin/includes/modal-keluar.php -->
<!-- Modal Konfirmasi Keluar -->
<div id="modalKeluar" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 transition-opacity duration-300">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0" id="modalKeluarContent">
        <!-- Icon Peringatan -->
        <div class="flex justify-center mt-6">
            <div class="bg-red-100 rounded-full p-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                </svg>
            </div>
        </div>

        <!-- Header & Message -->
        <div class="text-center px-6 py-4">
            <h3 class="text-xl font-bold text-gray-800 mb-2">Konfirmasi Keluar</h3>
            <p class="text-gray-600 mb-6">Apakah Anda yakin ingin keluar dari sistem?</p>
        </div>

        <!-- Buttons -->
        <div class="flex justify-center gap-3 px-6 pb-6">
            <button type="button" 
                    onclick="closeModalKeluar()"
                    class="px-6 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium rounded-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-gray-400">
                Batal
            </button>
            <a href="logout.php"
               class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-red-500">
                Ya, Keluar
            </a>
        </div>
    </div>
</div>

<script>
// Fungsi untuk membuka modal keluar
function openModalKeluar() {
    const modal = document.getElementById('modalKeluar');
    const modalContent = document.getElementById('modalKeluarContent');
    
    modal.classList.remove('hidden');
    
    // Trigger animation
    setTimeout(() => {
        modalContent.classList.remove('scale-95', 'opacity-0');
        modalContent.classList.add('scale-100', 'opacity-100');
    }, 10);
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

// Fungsi untuk menutup modal keluar
function closeModalKeluar() {
    const modal = document.getElementById('modalKeluar');
    const modalContent = document.getElementById('modalKeluarContent');
    
    // Trigger closing animation
    modalContent.classList.remove('scale-100', 'opacity-100');
    modalContent.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }, 300);
}

// Close modal when clicking outside
document.getElementById('modalKeluar')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeModalKeluar();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('modalKeluar');
        if (modal && !modal.classList.contains('hidden')) {
            closeModalKeluar();
        }
    }
});
</script>

<style>
/* Animation for modal */
#modalKeluar {
    backdrop-filter: blur(4px);
}

#modalKeluarContent {
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        transform: translateY(-20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
</style>