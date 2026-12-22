<div class="mb-3">
    <label class="form-label">Nama Layanan</label>
    <input type="text" name="name" id="{{ $prefix }}_name" class="form-control"
           placeholder="Contoh: Cuci Setrika Reguler" required>
</div>

<div class="row">
    <div class="col-7 mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="price" id="{{ $prefix }}_price" class="form-control"
               min="0" step="500" placeholder="7000" required>
    </div>
    <div class="col-5 mb-3">
        <label class="form-label">Satuan</label>
        <input type="text" name="unit" id="{{ $prefix }}_unit" class="form-control"
               value="kg" required>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Estimasi Selesai (hari)</label>
    <input type="number" name="estimated_days" id="{{ $prefix }}_days" class="form-control"
           min="1" max="30" value="2" required>
</div>

<div class="mb-0">
    <label class="form-label">Deskripsi (opsional)</label>
    <textarea name="description" id="{{ $prefix }}_description" class="form-control" rows="2"></textarea>
</div>