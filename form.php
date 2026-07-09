<?php
// AKTIFKAN ERROR REPORTING
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
include 'header.php';
?>

<h2>Form Data Mahasiswa</h2>
<form action="hasil.php" method="POST">
    <div class="form-group">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" required placeholder="Masukkan nama lengkap">
    </div>
    <div class="form-group">
        <label for="nim">NIM</label>
        <input type="text" id="nim" name="nim" required placeholder="Contoh: 12345678">
    </div>
    <div class="form-group">
        <label for="program_studi">Program Studi</label>
        <select id="program_studi" name="program_studi" required>
            <option value="">-- Pilih Program Studi --</option>
            <option value="Teknik Informatika">Teknik Informatika</option>
            <option value="Sistem Informasi">Sistem Informasi</option>
            <option value="Teknik Komputer">Teknik Komputer</option>
            <option value="Manajemen Informatika">Manajemen Informatika</option>
        </select>
    </div>
    <div class="form-group">
        <label for="semester">Semester</label>
        <input type="number" id="semester" name="semester" required min="1" max="14" placeholder="Contoh: 4">
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required placeholder="contoh@email.com">
    </div>
    <div class="form-group">
        <input type="submit" value="Kirim Data">
    </div>
</form>

<?php
include 'footer.php';
?>