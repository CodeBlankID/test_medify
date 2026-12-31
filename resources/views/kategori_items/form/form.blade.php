<form method="POST">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Kategori</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{$item->kode_kategori_item ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" class="form-control" name="nama" required  value="{{$item->nama_kategori_item ?? ''}}">
    </div>
    <button class="btn btn-primary mt-3">Submit</button>
</form>