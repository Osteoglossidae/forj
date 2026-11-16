document.addEventListener('DOMContentLoaded', function () {
    // 1. Inisialisasi Kalender Flatpickr untuk Form Upload Progres
    const progressDateInput = document.getElementById('progress_logged_at_picker');
    if (progressDateInput && typeof flatpickr !== 'undefined') {
        flatpickr(progressDateInput, {
            locale: "id",
            defaultDate: "today",
            maxDate: "today",             // Tidak bisa memilih tanggal di masa depan
            dateFormat: "Y-m-d",          // Format yang disimpan di database
            altInput: true,
            altFormat: "d F Y",           // Tampilan ramah manusia (contoh: 16 November 2026)
            disableMobile: "true",
            static: true                  // KUNCI: Menempel di dalam modal agar tidak tertutup dialog
        });
    }
});

// 2. Fungsi Zoom Lightbox Foto
window.openLightbox = function (url, caption) {
    const img = document.getElementById('lightbox_img');
    const cap = document.getElementById('lightbox_caption');
    const modal = document.getElementById('lightbox_modal');

    if (img) img.src = url;
    if (cap) cap.innerText = caption;

    if (modal) {
        modal.showModal();
    } else {
        console.error('Modal #lightbox_modal tidak ditemukan!');
    }
};