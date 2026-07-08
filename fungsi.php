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
    //mengambil username dari session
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
    $telpon = mysqli_real_escape_string($koneksi, $dtregistrasi['telpon']);

    //masukkan data ke database
    $queryregistrasi = "INSERT INTO tbl_registrasi (username, namaDepan, namaBelakang, tempatLahir, tglLahir, jenisKelamin, nisn, agama, sekolahAsal, alamat, telpon)
                        VALUES ('$username','$namaDepan', '$namaBelakang', '$tempatLahir', '$tglLahir', '$jenisKelamin', '$nisn', '$agama', '$sekolahAsal', '$alamat', '$telpon')";
                        mysqli_query($koneksi, $queryregistrasi);
    $hasilregistrasi = mysqli_affected_rows($koneksi);

    if($hasilregistrasi == 1){
        return  1;
    }else{
        return 0;
    }
                    
}
?>