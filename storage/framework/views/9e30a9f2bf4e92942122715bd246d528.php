<dialog class="dlg" id="d-dispose" aria-labelledby="d-dispose-t">
<form method="post" action=""><?php echo csrf_field(); ?>
    <div class="hd"><h2 id="d-dispose-t">Buang barang dari batch</h2><button type="button" class="x" data-close aria-label="Tutup">&times;</button></div>
    <div class="bd"><div class="field"><label for="ds-qty">Jumlah dibuang</label><input class="input" id="ds-qty" name="qty" type="number" min="1" required></div>
        <div class="field"><label for="ds-note">Alasan (opsional)</label><input class="input" id="ds-note" name="note" maxlength="150" placeholder="mis. kedaluwarsa, rusak"></div>
        <p class="small muted" style="margin:0">Pembuangan tercatat sebagai kerugian (waste) dan mengurangi stok batch ini.</p></div>
    <div class="ft"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn danger" type="submit">Buang</button></div>
</form></dialog><?php /**PATH C:\xampp\htdocs\stokbot\resources\views/partials/dispose-dialog.blade.php ENDPATH**/ ?>