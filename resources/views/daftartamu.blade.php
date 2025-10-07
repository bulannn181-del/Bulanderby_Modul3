<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tamu</title>
</head>
<body>
    <h2>Input Daftar Tamu</h2>
    <form action="/hasiltamu" method="post">
        @csrf
        <label>Nama:</label>
        <input type="text" name="nama"><br><br>

        <label>Umur:</label>
        <input type="text" name="umur"><br><br>

        <label>Alamat:</label>
        <textarea name="alamat"></textarea><br><br>

        <label>Durasi Menginap:</label>
        <textarea name="durasi"></textarea><br><br>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>