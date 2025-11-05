<html>
  <head>
    <title>Baca input dari form</title>
  </head>
  <body>
    <h1>Baca input dari form</h1>

    <form action="script6-1proses.php" method="post">
      <table>
        <tr>
          <td>Nama Anda</td>
          <td><input type="text" name="nama" size="30"></td>
        </tr>

        <tr>
          <td>Alamat</td>
          <td><textarea name="alamat" rows="10" cols="20"></textarea></td>
        </tr>

        <tr>
          <td>Jenis kelamin</td>
          <td>
            <input type="radio" name="sex" value="L">Laki-laki
            <input type="radio" name="sex" value="P">Perempuan
          </td>
        </tr>

        <tr>
          <td>Pilih Pekerjaan</td>
          <td>
            <select name="job">
              <option value="Petani">Pekerjaanku adalah Petani</option>
              <option value="Guru">Pekerjaanku adalah Guru</option>
              <option value="Dokter">Pekerjaanku adalah Dokter</option>
            </select>
          </td>
        </tr>

        <tr>
          <td>Status Menikah</td>
          <td><input type="checkbox" name="status" value="Menikah">Menikah</td>
        </tr>

        <tr>
          <td colspan="2">
            <input type="submit" name="submit" value="Submit">
            <input type="reset" name="reset" value="Hapus">
          </td>
        </tr>
      </table>
    </form>
  </body>
</html>