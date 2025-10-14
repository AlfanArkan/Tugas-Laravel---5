<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku</title>
</head>
<body>
<h1>Daftar Buku</h1>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Tahun</th>
        <th>Genre</th>
    </tr>
    @foreach ($books as $book)
        <tr>
            <td>{{ $book->id }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->year }}</td>
            <td>{{ $book->genre }}</td>
        </tr>
    @endforeach
</table>
</body>
</html>
