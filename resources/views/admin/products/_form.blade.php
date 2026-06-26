<div class="mb-3">
    <label class="form-label">Kode Barang</label>
    <input type="text" name="kode_barang" class="form-control" value="{{ old('kode_barang') }}" required max="50">
</div>

<div class="mb-3">
    <label class="form-label">Nama Barang</label>
    <input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang') }}" required max="150">
</div>

<div class="mb-3">
    <label class="form-label">Satuan</label>
    <input type="text" name="satuan" class="form-control" value="{{ old('satuan') }}" required max="30" placeholder="Pcs / Box / Kg">
</div>

<div class="mb-3">
    <label class="form-label">Harga</label>
    <input type="number" name="harga" class="form-control" value="{{ old('harga') }}" required min="0">
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="category_id" class="form-control">
        <option value="">-- Pilih Kategori --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
        @endforeach
    </select>
</div>