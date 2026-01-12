<!DOCTYPE html>
<html>
<head>
	<title>Daftar Buku</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>
<body>
	<style type="text/css">
		table tr td,
		table tr th, p{
			font-size: 11pt;
		}
	</style>
	<center class="mt-3">
		<h3>Daftar Buku</h3>
	</center>

    <div class="container">
        <a href="/admin-create" class="btn btn-primary mb-2">Tambah Buku</a>
        <table class='table table-bordered'>
            <thead>
                <tr>
                    <th>No</th>
                    <th class="text-center">Foto</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th class="text-center">Tahun</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Harga Pokok</th>
                    <th class="text-center">Harga Jual</th>
                    <th class="text-center">Diskon</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $i=1 @endphp
                @foreach($buku as $buku)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td class="text-center"><img src="{{ asset('storage/' . $buku->foto) }}" alt="" width="80px"></td>
                    <td>{{$buku->judul}}</td>
                    <td>{{$buku->penulis}}</td>
                    <td>{{$buku->penerbit}}</td>
                    <td class="text-center">{{$buku->tahun}}</td>
                    <td class="text-center">{{$buku->stok}}</td>
                    <td class="text-center">{{$buku->harga_pokok}}</td>
                    <td class="text-center">{{ $buku->harga_jual }}</td>
                    <td class="text-center">{{ $buku->diskon }}%</td>
                    <td class="text-center"><a href="/admin-edit/{{ $buku->id_buku }}">Edit</a> | <a href="/admin-delete/{{ $buku->id_buku }}" onclick="return confirm('Yakin Menghapus Buku Ini ?')">Hapus</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>