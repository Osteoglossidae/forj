// 1. Deklarasikan variabel di objek window agar aman dari ReferenceError
window.createDatePicker = null;
window.editDatePicker = null;

document.addEventListener('DOMContentLoaded', function () {
    // Inisialisasi Kalender Tambah PR
    const createInput = document.getElementById('achieved_at_picker');
    if (createInput && typeof flatpickr !== 'undefined') {
        window.createDatePicker = flatpickr(createInput, {
            locale: "id",
            defaultDate: "today",
            maxDate: "today",
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d F Y",
            disableMobile: "true",
            static: true
        });
    }

    // Inisialisasi Kalender Edit PR
    const editInput = document.getElementById('edit_achieved_at_picker');
    if (editInput && typeof flatpickr !== 'undefined') {
        window.editDatePicker = flatpickr(editInput, {
            locale: "id",
            maxDate: "today",
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d F Y",
            disableMobile: "true",
            static: true
        });
    }
});

// 2. Fungsi Buka Modal Edit
window.openEditModal = function (button) {
    const data = button.dataset;

    // Isi action form dengan ID record yang dipilih
    const form = document.getElementById('edit_form');
    if (form) {
        form.action = '/records/' + data.id;
    }

    // Isi kolom input dengan data angkatan saat ini
    const editWeight = document.getElementById('edit_weight');
    if (editWeight) editWeight.value = data.weight;

    const editReps = document.getElementById('edit_reps');
    if (editReps) editReps.value = data.reps;

    const editBw = document.getElementById('edit_bodyweight_at_lift');
    if (editBw) editBw.value = data.bodyweight || '';

    const editYt = document.getElementById('edit_youtube_url');
    if (editYt) editYt.value = data.youtube || '';

    // Set tanggal pada kalender edit secara aman menggunakan window.editDatePicker
    if (window.editDatePicker && data.date) {
        window.editDatePicker.setDate(data.date);
    } else {
        const dateInput = document.getElementById('edit_achieved_at_picker');
        if (dateInput) dateInput.value = data.date || '';
    }

    // Buka Modal Dialog
    const editModal = document.getElementById('edit_modal');
    if (editModal) {
        editModal.showModal();
    } else {
        alert('Modal edit (#edit_modal) tidak ditemukan di halaman!');
    }
};