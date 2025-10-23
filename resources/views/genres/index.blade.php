<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- $title ini kita kirim dari GenreController -->
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; margin: 2em; }
        ul { list-style-type: disc; padding-left: 20px; }
        li { margin-bottom: 5px; }
    </style>
</head>
<body>

    <!-- Menampilkan judul yang kita kirim dari Controller -->
    <h1>{{ $title }}</h1>

    <!-- 
      Kita cek apakah variabel $genres ada dan tidak kosong.
    -->
    @if(isset($genres) && !$genres->isEmpty())
        <ul>
            <!-- 
              Kita looping variabel $genres yang dikirim dari Controller.
              Setiap item di-loop sebagai $genre.
            -->
            @foreach($genres as $genre)
                <li>
                    <strong>{{ $genre->name }}</strong> (ID: {{ $genre->id }})
                    <p>{{ $genre->description }}</p>
                </li>
            @endforeach
        </ul>
    @else
        <!-- Ini akan tampil jika tidak ada data di database -->
        <p>Belum ada data genre.</p>
    @endif

</body>
</html>
