<?php
// AKTIFKAN ERROR REPORTING
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
include 'header.php';

// Cek apakah data dikirim via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $nama = isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '';
    $nim = isset($_POST['nim']) ? htmlspecialchars($_POST['nim']) : '';
    $program_studi = isset($_POST['program_studi']) ? htmlspecialchars($_POST['program_studi']) : '';
    $semester = isset($_POST['semester']) ? (int)$_POST['semester'] : 0;
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';

    // Validasi sederhana
    if (empty($nama) || empty($nim) || empty($program_studi) || $semester <= 0 || empty($email)) {
        echo '<div class="message warning">Semua field harus diisi dengan benar!</div>';
        echo '<a href="form.php">Kembali ke Form</a>';
        include 'footer.php';
        exit;
    }

    // Percabangan berdasarkan semester
    if ($semester <= 4) {
        $status = 'Mahasiswa Baru / Awal';
        $class = 'info';
    } elseif ($semester >= 5 && $semester <= 8) {
        $status = 'Mahasiswa Tingkat Menengah';
        $class = 'success';
    } else {
        $status = 'Mahasiswa Senior (di atas semester 8)';
        $class = 'warning';
    }
    ?>
    <h2>Hasil Data Mahasiswa</h2>
    <table>
        <tr>
            <th>Nama</th>
            <td><?= $nama ?></td>
        </tr>
        <tr>
            <th>NIM</th>
            <td><?= $nim ?></td>
        </tr>
        <tr>
            <th>Program Studi</th>
            <td><?= $program_studi ?></td>
        </tr>
        <tr>
            <th>Semester</th>
            <td><?= $semester ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= $email ?></td>
        </tr>
    </table>

    <div class="message <?= $class ?>">
        <strong>Status:</strong> <?= $status ?>
    </div>

    <p><a href="form.php">Kembali ke Form</a> | <a href="index.php">Ke Beranda</a></p>
    <?php
} else {
    // Jika bukan POST, redirect ke form
    header('Location: form.php');
    exit;
}

include 'footer.php';
?>