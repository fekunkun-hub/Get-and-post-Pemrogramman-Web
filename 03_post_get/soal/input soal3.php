<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran Maba Universitas</title>
</head>
<body>
    <h2>Form Pendaftaran Mahasiswa Baru Universitas</h2>
    <p>Isi data di bawah ini dengan benar</p>

    <form action="soal3-proses.php" method="post">
        <label>nama lengkap:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>tempat lahir:</label><br>
        <input type="text" name="tempat" required><br><br>

        <label>tanggal lahir:</label><br>
        <select name="tanggal">
            <?php
            for ($i = 1; $i <= 31; $i++) {
                echo "<option value='$i'>$i</option>";
            }
            ?>
        </select>
        <select name="bulan">
            <?php
            for ($i = 1; $i <= 12; $i++) {
                echo "<option value='$i'>$i</option>";
            }
            ?>
        </select>
        <select name="tahun">
            <?php
            for ($i = 1980; $i <= 2005; $i++) {
                echo "<option value='$i'>$i</option>";
            }
            ?>
        </select>
        <br><br>

        <label>alamat rumah:</label><br>
        <input type="text" name="alamat" rows="3" cols="30"><br><br>

        <label>jenis kelamin:</label><br>
        <input type="radio" name="jk" value="Pria" required> Pria
        <input type="radio" name="jk" value="Wanita" required> Wanita
        <br><br>

        <label>asal sekolah:</label><br>
        <input type="text" name="sekolah"><br><br>

        <label>nilai UAN:</label><br>
        <input type="text" name="nilai"><br><br>

        <input type="submit" value="Kirim ">
        <input type="reset" value="Ulangin Dulu">
    </form>
</body>
</html>