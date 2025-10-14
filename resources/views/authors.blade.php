<!DOCTYPE html>
<html>
<head>
    <title>Daftar Author</title>
</head>
<body>
<h1>Daftar Author</h1>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Kebangsaan</th>
        <th>Tahun Lahir</th>
    </tr>
    @foreach ($authors as $author)
        <tr>
            <td>{{ $author->id }}</td>
            <td>{{ $author->name }}</td>
            <td>{{ $author->nationality }}</td>
            <td>{{ $author->birth_year }}</td>
        </tr>
    @endforeach
</table>
</body>
</html>
