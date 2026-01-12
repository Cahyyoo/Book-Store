<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    <link rel="stylesheet" href="css/styleHome.css">
</head>
<body>
    <nav>
        <h2>Selamat Datang, {{ Auth::user()->name }}</h2>
        <form action="/logout" method="post">
            @csrf
            <button type="submit" onclick="return confirm('Yakin ?')">Logout</button>
        </form>
    </nav>
    <table border="1" cellspacing="0" cellpadding="10" align="center">
        <tr>
            <td>No</td>
            <td>Judul</td>
            <td>No ISBN</td>
            <td>Penulis</td>
            <td>Penerbit</td>
        </tr>
        @foreach ($Buku as $buku)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->noisbn }}</td>
                <td>{{ $buku->penulis }}</td>
                <td>{{ $buku->penerbit }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>