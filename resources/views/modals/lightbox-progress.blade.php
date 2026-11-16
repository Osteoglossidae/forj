<!-- Dialog Lightbox Zoom Foto Layar Penuh -->
<dialog id="lightbox_modal" class="modal">
    <div class="modal-box max-w-3xl p-2 bg-base-300">
        <div class="relative">
            <img id="lightbox_img" src="" alt="Zoom Foto" class="w-full max-h-[80vh] object-contain rounded-lg" />
            <div id="lightbox_caption" class="text-center text-xs font-bold text-base-content/70 mt-2 py-1"></div>
        </div>
        <div class="modal-action mt-2">
            <button type="button" class="btn btn-sm btn-ghost" onclick="lightbox_modal.close()">Tutup (Esc)</button>
        </div>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>