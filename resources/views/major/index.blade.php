<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Daftar Jurusan</h1>

    <table class="table">
        <thead>
            <th>no</th>
            <th>Jurusan</th>
        </thead>
        <tbody>
            @forelse ($majors as $major)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $major->major_name }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="2">Tidak ada data jurusan</td>
            </tr>
            @endforelse
        </tbody>
    </table>


</body>
</html>