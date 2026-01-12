<!DOCTYPE html>
<html>
<head>
	<title>Struck Belanja E-Commerce</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>
<body>
	<style type="text/css">
		table tr td,
		table tr th, p{
			font-size: 9pt;
		}
	</style>
	<center>
		<h5>Struck Belanja E-Commerce</h4>
	</center>
 
	<table class='table table-bordered'>
		<thead>
			<tr>
				<th>No</th>
				<th>Judul</th>
                <th>Harga</th>
				<th>Jumlah</th>
				<th>Total Harga</th>
			</tr>
		</thead>
		<tbody>
			@php $i=1 @endphp
			<tr>
				<td>{{ $i++ }}</td>
				<td>{{$buku->judul}}</td>
				<td>Rp. {{number_format(($buku->harga_jual - $buku->harga_jual * $buku->diskon / 100), 2)}}</td>
				<td>{{$detpenjualan->jumlah}}</td>
				<td>Rp. {{number_format(($buku->harga_jual - $buku->harga_jual * $buku->diskon / 100) * $detpenjualan->jumlah, 2)}}</td>
			</tr>
		</tbody>
	</table>
	<p>Total Harga : Rp {{ number_format(($buku->harga_jual - $buku->harga_jual * $buku->diskon / 100) * $detpenjualan->jumlah, 2) }}</p>

</body>
</html>