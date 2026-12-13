{{-- Klik gambar berkelas .zoomable untuk memperbesar --}}
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 text-center">
                <img src="" id="lightboxImg" class="img-fluid rounded shadow" alt="Pratinjau foto">
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('click', function (e) {
        var img = e.target.closest('img.zoomable');
        if (!img || typeof bootstrap === 'undefined') return;
        document.getElementById('lightboxImg').src = img.dataset.full || img.src;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('lightboxModal')).show();
    });
</script>
