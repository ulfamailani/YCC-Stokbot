<dialog class="dlg" id="d-move" aria-labelledby="d-move-t">
<form method="post" action="{{ route('pergerakan.store') }}">@csrf
    <div class="hd"><h2 id="d-move-t">Catat pergerakan stok</h2><button type="button" class="x" data-close aria-label="Tutup">&times;</button></div>
    <div class="bd">
        <div class="row">
            <div class="field"><label for="mv-type">Jenis</label><select class="select" id="mv-type" name="type"><option value="masuk">Barang masuk</option><option value="keluar">Barang keluar (FEFO)</option><option value="buang">Dibuang / rusak</option></select></div>
            @isset($fixedProduct)<input type="hidden" name="product_id" value="{{ $fixedProduct->id }}"><div class="field"><label>Produk</label><div class="input" style="opacity:.8">{{ $fixedProduct->name }}</div></div>
            @else<div class="field"><label for="mv-prod">Produk</label><select class="select" id="mv-prod" name="product_id" required>@foreach ($products as $p)<option value="{{ $p->id }}">{{ $p->sku }} - {{ $p->name }}</option>@endforeach</select></div>@endisset
        </div>
        <div class="row">
            <div class="field"><label for="mv-qty">Jumlah</label><input class="input" id="mv-qty" name="qty" type="number" min="1" required></div>
            <div class="field only-masuk"><label for="mv-ed">Tanggal kedaluwarsa (opsional)</label><input class="input" id="mv-ed" name="expires_at" type="date" min="{{ today()->toDateString() }}"></div>
        </div>
        <div class="row">
            <div class="field only-masuk"><label for="mv-cost">Harga beli per unit (kosong = harga master)</label><input class="input" id="mv-cost" name="cost" type="number" min="0"></div>
            <div class="field"><label for="mv-note">Catatan</label><input class="input" id="mv-note" name="note" maxlength="150"></div>
        </div>
        <p class="small muted" style="margin:0">Barang keluar otomatis diambil dari batch yang paling cepat kedaluwarsa (FEFO). Batch yang sudah kedaluwarsa tidak dapat dikeluarkan, hanya dibuang.</p>
    </div>
    <div class="ft"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn pri" type="submit">Simpan</button></div>
</form></dialog>