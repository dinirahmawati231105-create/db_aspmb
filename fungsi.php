<?php 
//hubungkan php dengan database
require "koneksi.php";

function buatAkun($data){
    global $koneksi;
    $username = strtolower(mysqli_real_escape_string($koneksi, $data['username']));
    $password = mysqli_real_escape_string($koneksi, $data['password']);
    $email = strtolower(mysqli_real_escape_string($koneksi, $data['email']));
    $peran = "pelamar";

    //cek apakah username sudah terdaftar atau tidak
    $queryCekUser = "SELECT username FROM tbl_user WHERE username = '$username'";
    $cekUser = mysqli_query($koneksi, $queryCekUser);

    if(mysqli_num_rows($cekUser) != 0){
        return -1;
    }else{
        //enkripsi password
        $password = password_hash($password, PASSWORD_DEFAULT);

        //kirim data ke database
        $queryBuatAkun = "INSERT INTO tbl_user (username, password, email, peran)
                        VALUES('$username','$password','$email','$peran')";
                        mysqli_query($koneksi, $queryBuatAkun);
        $hasil = mysqli_affected_rows($koneksi);

        if($hasil > 0){
            return 1;
        }

    }
}

function login($akun){
    global $koneksi;
    $username = mysqli_real_escape_string($koneksi, $akun['username']);
    $password = mysqli_real_escape_string($koneksi, $akun['password']);

    //cek username 
    $cekLoginUser = "SELECT username, password, peran FROM tbl_user WHERE username = '$username'";
    $hasilCekLoginUser = mysqli_query($koneksi, $cekLoginUser);

    if(mysqli_num_rows($hasilCekLoginUser) != 1){ 
        return -1; //usernamenya salah
    }else{
        //cek password
        $cekPassword = mysqli_fetch_assoc($hasilCekLoginUser);  
        if(password_verify($password, $cekPassword['password'])){
            if($cekPassword['peran'] == 'pelamar'){
                return 1;
            }else{
                return 2;
            }
        }else{
            return 0; //username benar, password salah
        }
    }
}

//fungsi cek registasi 
function cekregistrasi($username){
    global $koneksi;
    $username = $username;
    //cek username sudah isi form atau tidak
    $queryCekregistrasi = "SELECT username FROM tbl_registrasi WHERE username = '$username'";
    $hasilCekregistrasi = mysqli_query($koneksi, $queryCekregistrasi);

    if(mysqli_num_rows($hasilCekregistrasi) != 0){
        return 1;
    }else{
        return 0;
    }

}
//fungsi registrasi
function registrasi($dtregistrasi){
    global $koneksi;
    
    // 1. Ambil data registrasi pelamar
    $username = $_SESSION['username'];
    $namaDepan = mysqli_real_escape_string($koneksi, $dtregistrasi['namaDepan']);
    $namaBelakang = mysqli_real_escape_string($koneksi, $dtregistrasi['namaBelakang']);
    $tempatLahir = mysqli_real_escape_string($koneksi, $dtregistrasi['tempatLahir']);
    $tglLahir = mysqli_real_escape_string($koneksi, $dtregistrasi['tglLahir']);
    $jenisKelamin = mysqli_real_escape_string($koneksi, $dtregistrasi['jenisKelamin']);
    $nisn = mysqli_real_escape_string($koneksi, $dtregistrasi['nisn']);
    $agama = mysqli_real_escape_string($koneksi, $dtregistrasi['agama']);
    $sekolahAsal = mysqli_real_escape_string($koneksi, $dtregistrasi['sekolahAsal']);
    $alamat = mysqli_real_escape_string($koneksi, $dtregistrasi['alamat']);
    $telpon = mysqli_real_escape_string($koneksi, $dtregistrasi['telepon']); // pastikan name di html adalah 'telepon'

    // 2. Ambil data orang tua (Menggunakan $dtregistrasi, bukan $data)
    $namaAyah = mysqli_real_escape_string($koneksi, $dtregistrasi['namaAyah']);
    $pekerjaanAyah = mysqli_real_escape_string($koneksi, $dtregistrasi['pekerjaanAyah']);
    $penghasilanAyah = (int)$dtregistrasi['penghasilanAyah'];
    $namaIbu = mysqli_real_escape_string($koneksi, $dtregistrasi['namaIbu']);
    $pekerjaanIbu = mysqli_real_escape_string($koneksi, $dtregistrasi['pekerjaanIbu']);
    $penghasilanIbu = (int)$dtregistrasi['penghasilanIbu'];

    // 3. Masukkan data pelamar ke database
    $queryregistrasi = "INSERT INTO tbl_registrasi (username, namaDepan, namaBelakang, tempatLahir, tglLahir, jenisKelamin, nisn, agama, sekolahAsal, alamat, telpon)
                        VALUES ('$username','$namaDepan', '$namaBelakang', '$tempatLahir', '$tglLahir', '$jenisKelamin', '$nisn', '$agama', '$sekolahAsal', '$alamat', '$telpon')";
    
    mysqli_query($koneksi, $queryregistrasi);
    
    // 4. AMBIL ID UTAMA pelamar yang baru saja tersimpan (idRegis)
    $idRegis = mysqli_insert_id($koneksi);

    // 5. Masukkan data orang tua menggunakan idRegis yang didapat
    // Pastikan susunan kolom di dalam ( ) sesuai dengan database di gambar 1.jpg kamu
    $queryOrangTua = "INSERT INTO tbl_orangtua (idRegis, namaAyah, pekerjaanAyah, penghasilanAyah, namaIbu, pekerjaanIbu, penghasilanIbu)
                      VALUES ('$idRegis', '$namaAyah', '$pekerjaanAyah', '$penghasilanAyah', '$namaIbu', '$pekerjaanIbu', '$penghasilanIbu')";
    
    mysqli_query($koneksi, $queryOrangTua);

    // 6. Cukup satu return di paling ujung bawah fungsi
    return mysqli_affected_rows($koneksi);
}

function tampilPendaftar($pendaftar){
    global $koneksi;
    $username = $pendaftar;

    // Perbaikan pada nama alias tabel (r) dan kejelasan kolom JOIN
    $tampilDtPendaftar = "SELECT * FROM tbl_registrasi r
                        INNER JOIN tbl_orangtua o
                        ON r.idRegis = o.idRegis
                        WHERE r.username = '$username'";
                        
    $queryTampilDtPendaftar = mysqli_query($koneksi, $tampilDtPendaftar);

    // Proteksi tambahan: Cek jika query gagal agar tidak memunculkan fatal error lagi
    if (!$queryTampilDtPendaftar) {
        die("Query Error: " . mysqli_error($koneksi));
    }

    $rows = [];
    while($row = mysqli_fetch_assoc($queryTampilDtPendaftar)){
        $rows[] = $row;
    }
    return $rows;
}

//fungsi edit registrasi
function editregistrasi($dtedit){
    global $koneksi;
    $username = $dtedit['username'];
    $idRegis = $dtedit['idRegis'];
    $namaDepan = mysqli_real_escape_string($koneksi, $dtedit['namaDepan']);
    $namaBelakang = mysqli_real_escape_string($koneksi, $dtedit['namaBelakang']);
    $tempatLahir = mysqli_real_escape_string($koneksi, $dtedit['tempatLahir']);
    $tglLahir = mysqli_real_escape_string($koneksi, $dtedit['tglLahir']);
    $jeniskelamin = mysqli_real_escape_string($koneksi, $dtedit['jeniskelamin']);
    $nisn = mysqli_real_escape_string($koneksi, $dtedit['nisn']);
    $agama = mysqli_real_escape_string($koneksi, $dtedit['agama']);
    $sekolahAsal = mysqli_real_escape_string($koneksi, $dtedit['sekolahAsal']);
    $alamat = mysqli_real_escape_string($koneksi, $dtedit['alamat']);
    $telpon = mysqli_real_escape_string($koneksi, $dtedit['telpon']);

    //tangkap data orang tua
    $namaAyah = mysqli_real_escape_string($koneksi, $dtedit['namaAyah']);
    $pekerjaanAyah = mysqli_real_escape_string($koneksi, $dtedit['pekerjaanAyah']);
    $penghasilanAyah = mysqli_real_escape_string($koneksi, $dtedit['penghasilanAyah']);
    $namaIbu = mysqli_real_escape_string($koneksi, $dtedit['namaIbu']);
    $pekerjaanIbu = mysqli_real_escape_string($koneksi, $dtedit['pekerjaanIbu']);
    $penghasilanIbu = mysqli_real_escape_string($koneksi, $dtedit['penghasilanIbu']);

    //buat query edit data
    $queryEdit = "UPDATE tbl_registrasi
                 SET namaDepan = '$namaDepan',
                     namaBelakang = '$namaBelakang',
                     tempatLahir = '$tempatLahir',
                     tglLahir = '$tglLahir',
                     jeniskelamin = '$jeniskelamin',
                     nisn = '$nisn',
                     agama = '$agama',
                     sekolahAsal = '$sekolahAsal',
                     alamat = '$alamat',
                     telpon = '$telpon'
                 WHERE username = '$username'";
                 mysqli_query($koneksi, $queryEdit);
    $hasilEdit = mysqli_affected_rows($koneksi);

       
    //ubah data orang tua
    $editOrtu = "UPDATE tbl_orangtua
                SET namaAyah = '$namaAyah',
                    pekerjaanAyah = '$pekerjaanAyah',
                    penghasilanAyah = '$penghasilanAyah',
                    namaIbu = '$namaIbu',
                    pekerjaanIbu = '$pekerjaanIbu',
                    penghasilanIbu = '$penghasilanIbu'
                WHERE idRegis = '$idRegis'";
                mysqli_query($koneksi, $editOrtu);
    $hasilEditOrtu = mysqli_affected_rows($koneksi);

    if($hasilEdit != 1 && $hasilEditOrtu != 1){
        return 0;
    }else{
        return 1;
    }

        
    
}

//hapus php
//fungsi hapus pendaftaran
function hapusPendaftaran($username){
    global $koneksi;
    $username = $username;
    
    
    
    //query hapus pendaftaran
    $hapusReg = "DELETE FROM tbl_registrasi WHERE username = '$username'";
                mysqli_query($koneksi, $hapusReg);
    $hasilHapusReg = mysqli_affected_rows($koneksi);  
    
    if($hasilHapusReg == 1){
        return 1;
    }else{
        return 0;
    }
}
?>