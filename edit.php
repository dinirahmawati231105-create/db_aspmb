<?php 
//set session
session_start();
require "../fungsi.php";

if(!isset($_SESSION['login'])){
    header("location: ../login.php");
    exit;
}else if($_SESSION['login'] && $_SESSION['peran'] != 'pelamar'){
    echo "<script>
        alert('Anda tidak diijinkan mengakses halaman ini');
        document.location.href = '../panitia/index.php';
        </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Pendaftaran - ASPMB</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #0a192f;
            color: #cbd5e1;
            font-family: 'Inter', sans-serif;
        }
        /* Navbar Utama */
        .navbar-main {
            background-color: #0a192f;
            padding: 1.5rem 2rem;
        }
        .navbar-brand-custom {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.5rem;
            text-decoration: none;
        }
        .nav-link-main {
            color: #cbd5e1;
            text-decoration: none;
            margin-left: 1.5rem;
            transition: color 0.2s;
        }
        .nav-link-main:hover {
            color: #ffffff;
        }
        /* Dashboard Header */
        .dashboard-header {
            padding: 2rem 0;
        }
        .dashboard-title {
            color: #ffffff;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .welcome-text {
            color: #ffffff;
            font-size: 1.25rem;
        }
        .welcome-text strong {
            color: #00d2ff;
        }
        /* Navigasi Menu Tab */
        .nav-tabs-custom {
            background-color: #112240;
            border-radius: 8px;
            padding: 0.5rem;
            display: flex;
            list-style: none;
            margin-bottom: 2rem;
            border: 1px solid #233554;
        }
        .nav-tabs-custom li {
            flex: 1;
            text-align: center;
        }
        .nav-tabs-custom a {
            color: #8892b0;
            text-decoration: none;
            display: block;
            padding: 0.75rem 1rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .nav-tabs-custom a:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.05);
        }
        .nav-tabs-custom li.active a {
            background-color: #233554;
            color: #ffffff;
        }
        /* Form & Card Style */
        .card-custom {
            background-color: #112240;
            border: 1px solid #233554;
            border-radius: 8px;
            padding: 2.5rem;
            margin-bottom: 2rem;
        }
        .form-label {
            color: #cbd5e1;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        .form-control, .form-select {
            background-color: #e2e8f0;
            border: 1px solid #cbd5e1;
            color: #0f172a;
            border-radius: 6px;
            padding: 0.6rem 1rem;
        }
        .form-control:focus, .form-select:focus {
            background-color: #ffffff;
            border-color: #00d2ff;
            box-shadow: 0 0 0 0.25rem rgba(0, 210, 255, 0.25);
            color: #0f172a;
        }
        .form-check-input {
            background-color: #e2e8f0;
            border-color: #cbd5e1;
        }
        .form-check-input:checked {
            background-color: #00d2ff;
            border-color: #00d2ff;
        }
        .form-check-label {
            color: #cbd5e1;
        }
        legend {
            color: #ffffff;
            font-weight: 600;
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #233554;
            padding-bottom: 0.5rem;
        }
        /* Buttons */
        .btn-submit {
            background-color: #00d2ff;
            color: #0a192f;
            font-weight: 600;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 6px;
            transition: background-color 0.2s;
        }
        .btn-submit:hover {
            background-color: #00b4db;
            color: #0a192f;
        }
        .btn-cancel {
            background-color: transparent;
            color: #cbd5e1;
            border: 1px solid #233554;
            padding: 0.75rem 2rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-cancel:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: #ffffff;
        }
    </style>
</head>
<body>

    <!-- Navbar Horizontal Atas -->
    <nav class="navbar-main d-flex justify-content-between align-items-center">
        <a href="index.php" class="navbar-brand-custom">ASPMB</a>
        <div class="d-flex">
            <a href="index.php" class="nav-link-main">Beranda</a>
            <a href="../logout.php" class="nav-link-main">Logout</a>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Dashboard Header -->
        <div class="dashboard-header d-flex justify-content-between align-items-baseline flex-wrap">
            <div>
                <h1 class="dashboard-title">DASHBOARD REGISTRASI</h1>
                <p class="text-muted">Silahkan ubah data anda dengan benar</p>
            </div>
            <div class="welcome-text">
                Selamat Datang, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong>!
            </div>
        </div>

        <!-- Navigasi Tab Horizontal Sekunder -->
        <ul class="nav-tabs-custom">
            <li class="active"><a href="registrasi.php">Registrasi</a></li>
            <li><a href="dokumen.php">Dokumen</a></li>
        </ul>

        <!-- Main Content Area (Form Edit) -->
        <div class="card-custom">
            <?php 
                $username = $_SESSION['username'];
                $dtPendaftar = tampilPendaftar($username);
                foreach($dtPendaftar as $pendaftar):
            ?>
            <form action="" method="POST">
                <input type="hidden" name="username" value="<?= htmlspecialchars($username); ?>">
                <input type="hidden" name="idRegis" value="<?= htmlspecialchars($pendaftar['idRegis']); ?>">

                <!-- Fieldset Biodata -->
                <fieldset class="mb-5">
                    <legend>Biodata Calon Siswa</legend>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="namaDepan" class="form-label">Nama Depan</label>
                            <input type="text" name="namaDepan" id="namaDepan" class="form-control" value="<?= htmlspecialchars($pendaftar['namaDepan']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="namaBelakang" class="form-label">Nama Belakang</label>
                            <input type="text" name="namaBelakang" id="namaBelakang" class="form-control" value="<?= htmlspecialchars($pendaftar['namaBelakang']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="tempatLahir" class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempatLahir" id="tempatLahir" class="form-control" value="<?= htmlspecialchars($pendaftar['tempatLahir']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="tglLahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tglLahir" id="tglLahir" class="form-control" value="<?= htmlspecialchars($pendaftar['tglLahir']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label d-block">Jenis Kelamin</label>
                            <div class="form-check form-check-inline mt-2">
                                <input class="form-check-input" type="radio" name="jeniskelamin" id="laki-laki" value="laki-laki" <?= $pendaftar['jeniskelamin'] == 'laki-laki' ? 'checked': ''; ?> required>
                                <label class="form-check-label" for="laki-laki">Laki-laki</label>
                            </div>
                            <div class="form-check form-check-inline mt-2">
                                <input class="form-check-input" type="radio" name="jeniskelamin" id="perempuan" value="perempuan" <?= $pendaftar['jeniskelamin'] == 'perempuan' ? 'checked': ''; ?>>
                                <label class="form-check-label" for="perempuan">Perempuan</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="nisn" class="form-label">NISN</label>
                            <input type="text" name="nisn" id="nisn" class="form-control" maxlength="10" value="<?= htmlspecialchars($pendaftar['nisn']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="agama" class="form-label">Agama</label>
                            <select name="agama" id="agama" class="form-select" required>
                                <option value="">Pilih salah Satu</option>
                                <option value="Islam" <?= $pendaftar['agama'] == 'Islam' ? 'selected': ''; ?>>Islam</option>
                                <option value="Hindu" <?= $pendaftar['agama'] == 'Hindu' ? 'selected': ''; ?>>Hindu</option>
                                <option value="Protestan" <?= $pendaftar['agama'] == 'Protestan' ? 'selected': ''; ?>>Protestan</option>
                                <option value="Katholik" <?= $pendaftar['agama'] == 'Katholik' ? 'selected': ''; ?>>Katholik</option>
                                <option value="Budha" <?= $pendaftar['agama'] == 'Budha' ? 'selected': ''; ?>>Budha</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="asalSekolah" class="form-label">Asal Sekolah</label>
                            <input type="text" name="sekolahAsal" id="asalSekolah" class="form-control" value="<?= htmlspecialchars($pendaftar['sekolahAsal']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="telpon" class="form-label">Telpon/WA</label>
                            <input type="text" name="telpon" id="telpon" class="form-control" value="<?= htmlspecialchars($pendaftar['telpon']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control" rows="2" required><?= htmlspecialchars($pendaftar['alamat']); ?></textarea>
                        </div>
                    </div>
                </fieldset>

                <!-- Fieldset Data Orang Tua -->
                <fieldset class="mb-4">
                    <legend>Data Orang Tua</legend>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="namaAyah" class="form-label">Nama Ayah</label>
                            <input type="text" name="namaAyah" id="namaAyah" class="form-control" value="<?= htmlspecialchars($pendaftar['namaAyah']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="pekerjaanAyah" class="form-label">Pekerjaan Ayah</label>
                            <input type="text" name="pekerjaanAyah" id="pekerjaanAyah" class="form-control" value="<?= htmlspecialchars($pendaftar['pekerjaanAyah']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="penghasilanAyah" class="form-label">Penghasilan Ayah</label>
                            <input type="number" name="penghasilanAyah" id="penghasilanAyah" class="form-control" value="<?= htmlspecialchars($pendaftar['penghasilanAyah']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="namaIbu" class="form-label">Nama Ibu</label>
                            <input type="text" name="namaIbu" id="namaIbu" class="form-control" value="<?= htmlspecialchars($pendaftar['namaIbu']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="pekerjaanIbu" class="form-label">Pekerjaan Ibu</label>
                            <input type="text" name="pekerjaanIbu" id="pekerjaanIbu" class="form-control" value="<?= htmlspecialchars($pendaftar['pekerjaanIbu']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="penghasilanIbu" class="form-label">Penghasilan Ibu</label>
                            <input type="number" name="penghasilanIbu" id="penghasilanIbu" class="form-control" value="<?= htmlspecialchars($pendaftar['penghasilanIbu']); ?>" required>
                        </div>
                    </div>
                </fieldset>

                <div class="mt-4">
                    <button type="submit" name="editregistrasi" class="btn btn-submit me-2">Edit Data</button>
                    <a href="registrasi.php" class="btn btn-cancel">Batal</a>
                </div>
            </form>
            <?php 
                endforeach; 
            ?>

            <!-- Proses Logic Edit PHP -->
            <?php 
                if(isset($_POST['editregistrasi'])){
                    if(editRegistrasi($_POST) == 1){
                        echo "<script>
                            alert('Data berhasil diubah');
                            document.location.href = 'registrasi.php';
                            </script>";
                    }else{
                        echo "<script>
                            alert('Error!!! Data Gagal diubah');
                            </script>";
                    }
                }
            ?>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>