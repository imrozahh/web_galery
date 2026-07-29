<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>File</title>
</head>
<body>
    <h1>{{ $details['title'] }}</h1>
    <p>{{ $details['body'] }}</p>

    <form action="http://127.0.0.1:8000/editstatus/{{ $details['kirim'] }}">
        @csrf
    <input type="hidden" name="status" value="selesai">
    <button class="btn btn-warning" type="submit" onclick="return confirm('Pastikan barang benar-benar terkirim?')">Pesanan diterima</button>
    </form>

</body>
</html>