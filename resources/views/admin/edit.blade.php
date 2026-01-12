<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
</head>
<div class="container">
    <div class="col-md-8 mt-3" style="margin: auto">
        <h2 class="text-center">Edit Buku</h2>
        <form method="post" action="/admin-update" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{ $buku->id_buku }}">
            <div class="form-group">
                <label for="exampleInputEmail1">Judul</label>
                <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Masukan Judul" name="judul" value="{{ $buku->judul }}">
            </div>
            <div>
                <label for="customFileLang">Foto</label><br>
                <input type="file" id="customFileLang" name="foto" class="mb-3">
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">No ISBN</label>
                <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Masukan No ISBN" name="noisbn" value="{{ $buku->noisbn }}">
            </div>
            <div class="form-group">
                <label for="penulis">Penulis</label>
                <input type="text" class="form-control" id="penulis" placeholder="Masukan Penulis" name="penulis" value="{{ $buku->penulis }}">
            </div>
            <div class="form-group">
                <label for="penerbit">Penerbit</label>
                <input type="text" class="form-control" id="penerbit" placeholder="Masukan Penerbit" name="penerbit" value="{{ $buku->penerbit }}">
            </div>
            <div class="form-group">
                <label for="tahun">Tahun Terbit</label>
                <input type="text" class="form-control" id="tahun" placeholder="Masukan Tahun Terbit" name="tahun" value="{{ $buku->tahun }}">
            </div>
            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="text" class="form-control" id="stok" placeholder="Masukan Stok" name="stok" value="{{ $buku->stok }}">
            </div>
            <div class="form-group">
                <label for="harga_pokok">Harga Pokok</label>
                <input type="text" class="form-control" id="harga_pokok" placeholder="Masukan Harga Pokok" name="harga_pokok" value="{{ $buku->harga_pokok }}">
            </div>
            <div class="form-group">
                <label for="harga_jual">Harga Jual</label>
                <input type="text" class="form-control" id="harga_jual" placeholder="Masukan Harga Jual" name="harga_jual" value="{{ $buku->harga_jual }}">
            </div>
            <div class="form-group">
                <label for="diskon">Diskon</label>
                <input type="text" class="form-control" id="diskon" placeholder="Masukan Diskon" name="diskon" value="{{ $buku->diskon }}">
            </div>
            <button type="submit" class="btn btn-primary mt-3 mb-3" style="float:right">Submit</button>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>