<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- $title ini kita kirim dari AuthorController -->
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; margin: 2em; }
        table { border-collapse: collapse; width: 60%; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f4f4f4; }
        img { max-width: 50px; border-radius: 4px; }
    </style>
</head>
<body>

    <!-- Menampilkan judul yang kita kirim dari Controller -->
    <h1>{{ $title }}</h1>

    <!-- 
      Ini adalah bagian penting.
      Kita cek apakah variabel $authors ada dan tidak kosong.
    -->
    @if(isset($authors) && !$authors->isEmpty())
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nama Penulis</th>
                    <th>Bio Singkat</th>
                </tr>
            </thead>
            <tbody>
                <!-- 
                  Kita looping variabel $authors yang dikirim dari Controller.
                  Setiap item di-loop sebagai $author.
                -->
                @foreach($authors as $author)
                    <tr>
                        <td>{{ $author->id }}</td>
                        <td>
                            <!-- Menampilkan foto, 'author->name' adalah alt text jika gambar gagal dimuat -->
                            <img src="{{ $author->photo }}" alt="{{ $author->name }}">
                        </td>
                        <td>{{ $author->name }}</td>
                        <td>{{ $author->bio }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <!-- Ini akan tampil jika tidak ada data di database -->
        <p>Belum ada data penulis.</p>
    @endif

</body>
</html>
