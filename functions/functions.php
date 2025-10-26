<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$conn = mysqli_connect("localhost", "root", "", "ppdb");
date_default_timezone_set('Asia/Jakarta');

function shows($query)
{
    global $conn;

    $result = mysqli_query($conn, $query);
    $hasil = [];

    while ($results = mysqli_fetch_object($result)) {
        $hasil[] = $results;
    }

    return $hasil;
}

function daftar($data)
{
    global $conn;

    // define
    $nama = htmlspecialchars($data["nama"]);
    $nisn = htmlspecialchars($data["nisn"]);
    $nik = htmlspecialchars($data["nik"]);
    $tempatLahir = htmlspecialchars($data["tempatLahir"]);
    $tanggalLahir = htmlspecialchars($data["tanggalLahir"]);
    $jeniskelamin = htmlspecialchars($data["jenisKelamin"]);
    $agama = htmlspecialchars($data["agama"]);
    $alamat = htmlspecialchars($data["alamat"]);
    $telepon = htmlspecialchars($data["noTelp"]);
    $email = htmlspecialchars($data["email"]);
    $namaortu = htmlspecialchars($data["namaOrtu"]);
    $pekerjaanortu = htmlspecialchars($data["pekerjaanOrtu"]);
    $teleponortu = htmlspecialchars($data["noTelpOrtu"]);
    $jurusan1 = htmlspecialchars($data["jurusan1"]);
    $jurusan2 = htmlspecialchars($data["jurusan2"]);
    $jalur = htmlspecialchars($data["jalur"]);
    $foto = upload();
    $password = htmlspecialchars($data["password"]);
    $passwordConfirmation = htmlspecialchars($data["passwordConfirmation"]);

    if (!$foto) {
        return false;
    }

    // validasi and encrypt password
    $password = mysqli_real_escape_string($conn, $password);

    if ($password !== $passwordConfirmation) {
        echo
            "<script>
        alert('Password tidak sama dengan konfirmasi!')
        </script>
        ";

        return false;
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    $validation = shows("SELECT * FROM siswa")[0];

    if ($nisn == $validation->nisn || $nik == $validation->nik || $email == $validation->email) {
        echo "
        <script>
        alert('Kamu sudah terdaftar')
        </script>
        ";

        return false;
    }

    if ($jurusan1 == $jurusan2) {
        echo "
        <script>
        alert('Jurusan tidak boleh sama!')
        </script>
        ";

        return false;
    }

    // insert
    $query = "  UPDATE siswa SET  nama = '$nama',
                                nisn = '$nisn',
                                nik = '$nik',
                                tempat_lahir = '$tempatLahir',
                                tanggal_lahir = '$tanggalLahir',
                                jenis_kelamin = '$jeniskelamin',
                                agama = '$agama',
                                alamat = '$alamat',
                                telepon = '$telepon',
                                email = '$email', 
                                nama_ortu = '$namaortu',
                                pekerjaan_ortu = '$pekerjaanortu',
                                telepon_ortu = '$teleponortu',
                                jurusan1 = '$jurusan1',
                                jurusan2 = '$jurusan2',
                                jalur = '$jalur',
                                gambar = '$foto',
                                password = '$password',
                                diterima_di = NULL
                                
                WHERE nisn = '$nisn'";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function upload()
{
    //define
    $namaFile = $_FILES["foto"]["name"];
    $tmpName = $_FILES["foto"]["tmp_name"];
    $error = $_FILES["foto"]["error"];
    $size = $_FILES["foto"]["error"];

    // cek ukuran file
    if ($size > 2100152) {
        echo
            "<script>
        alert('File terlalu besar!')
        </script>
        ";

        return false;
    }

    // cek error
    if ($error === 4) {
        echo
            "<script>
        alert('Upload file dulu!')
        </script>
        ";

        return false;
    }

    // cek ekstensi
    $ekstensiValid = ["jpg", "png", "jpeg"];
    $ekstensiUser = strtolower($namaFile);
    $ekstensiUser = explode(".", $namaFile);
    $ekstensiUser = end($ekstensiUser);

    if (!in_array($ekstensiUser, $ekstensiValid)) {
        echo
            "<script>
        alert('Format file tidak valid!')
        </script>
        ";

        return false;
    }

    // upload
    $namaFile = uniqid() . "." . $ekstensiUser;

    move_uploaded_file($tmpName, "../img/$namaFile");

    return $namaFile;
}

function insertNilai($data)
{
    global $conn;

    // define
    $nama = htmlspecialchars($data["nama"]);
    $nisn = htmlspecialchars($data["nisn"]);
    $ipa = htmlspecialchars($data["ipa"]);
    $ips = htmlspecialchars($data["ips"]);
    $mm = htmlspecialchars($data["mm"]);

    // hitung rata rata
    $ratarata = ($ipa + $ips + $mm) / 3;
    $ratarata = number_format($ratarata, 2);

    // insert

    $query = "INSERT INTO siswa VALUES(NULL, '$nama', '$nisn', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$ratarata', NULL, NULL)";
    mysqli_query($conn, $query);
    
    return $hasil = mysqli_affected_rows($conn);
}

function loginSiswa($credentials)
{
    global $conn;

    // define
    $nisn = htmlspecialchars($credentials["nisn"]);
    $password = htmlspecialchars($credentials["password"]);

    if (empty($nisn) || empty($password)) {
        echo "
                <script>
                alert('Isi NISN dan password dulu!')
                </script>
                ";
        return false;
    } else {
        // verifikasi nisn
        $queryNISN = mysqli_query($conn, "SELECT nisn FROM siswa WHERE nisn = '$nisn'");
        if (mysqli_num_rows($queryNISN)) {
            // verifikasi password
            $queryPW = mysqli_query($conn, "SELECT password FROM siswa WHERE nisn = '$nisn'");
            if (mysqli_num_rows($queryPW)) {
                if (password_verify($password, mysqli_fetch_assoc($queryPW)["password"])) {
                    $_SESSION["login"] = true;
                    $_SESSION["data"] = shows("SELECT * FROM siswa WHERE nisn = '$nisn'")[0];
                    header("Location: dashboardSiswa.php");
                } else {
                    echo "
                <script>
                alert('Password salah!')
                </script>
                ";

                    return false;
                }
            }
        } else {
            echo "
                <script>
                alert('NISN tidak ditemukan!')
                </script>
                ";

            return false;
        }
    }
}


function registerAdmin($credentials)
{
    global $conn;

    // define
    $username = htmlspecialchars($credentials["username"]);
    $nickname = htmlspecialchars($credentials["nickname"]);
    $password = htmlspecialchars($credentials["password"]);
    $passwordConfirmation = htmlspecialchars($credentials["passwordConfirmation"]);

    if (empty($username) || empty($password)) {
        echo "
        <script>
        alert('Isi dulu username dan password!')
        </script>
        ";

        return false;
    } else {
        // validasi username
        $username = stripslashes(strtolower($username));
        $nickname = stripslashes($nickname);

        if ($username == shows("SELECT username FROM users WHERE username = '$username'")[0] -> username) {
            echo "
        <script>
        alert('Username sudah terdaftar!')
        </script>
        ";

        return false;
        }

        // validasi password dan encrypt
        $password = mysqli_real_escape_string($conn, $password);

        if ($password !== $passwordConfirmation) {
            echo "
        <script>
        alert('Password tidak sama dengan konfirmasi!')
        </script>
        ";

            return false;
        }

        $password = password_hash($password, PASSWORD_DEFAULT);

        // insert
        $query = "INSERT INTO users VALUES(NULL, '$nickname', '$username', '$password')";

        mysqli_query($conn, $query);

        return mysqli_affected_rows($conn);
    }
}

function loginAdmin($credentials)
{
    global $conn;

    // define
    $username = htmlspecialchars($credentials["username"]);
    $password = htmlspecialchars($credentials["password"]);

    if (empty($username) || empty($password)) {
        echo "
        <script>
        alert('Isi dulu username dan password!')
        </script>
        ";

        return false;
    } else {
        // check username
        $queryUsername = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");

        if (mysqli_num_rows($queryUsername)) {
            // check password
            $queryPassword = mysqli_query($conn, "SELECT password FROM users WHERE username = '$username'");
            $results = mysqli_fetch_assoc($queryPassword);

            if (password_verify($password, $results["password"])) {
                $_SESSION["login"] = true;
                $_SESSION["data"] = shows("SELECT nickname FROM users WHERE username = '$username'");
                header("Location: index.php");
            }
        }

    }
}


function VerifikasiPassword($password) {
    global $conn;

    // define
    $pw = $password["password"];
    $nisn = $_SESSION["data"] -> nisn;

    $checkPassword = mysqli_query($conn, "SELECT password FROM siswa WHERE nisn = '$nisn'");
    if (mysqli_num_rows($checkPassword)) {
        $hasil = mysqli_fetch_object($checkPassword);

        if (!password_verify($pw, $hasil -> password)) {
            return false;
        } else {
            $_SESSION["ChangePassword"] = true;
            header("Location: GantiPassword.php");
        }
    
    } else {
        return false;
    }
}

function GantiPassword($password) {
    global $conn;

    // define
    $pw = $password["password"];
    $pwc = $password["passwordConfirmation"];
    $nisn = $_SESSION["data"] -> nisn;

    // validasi password
    if ($pw !== $pwc) {
        echo "
        <script>
        alert('Password tidak cocok dengan konfirmasi')
        </script>
        ";
        return false;
    }

    // encrypt pw
    $pw = password_hash($pw, PASSWORD_DEFAULT);

    // ganti pw
    mysqli_query($conn, "UPDATE siswa SET password = '$pw' WHERE nisn = '$nisn'");

    return mysqli_affected_rows($conn);

}

function LoginAdminGeneral($credentials) {
    global $conn;

    // define
    $username = $credentials["username"];
    $password = $credentials["password"];

    // check username
    $checkUsername = mysqli_query($conn, "SELECT username FROM admin WHERE username = '$username'");
    if (mysqli_num_rows($checkUsername)) {
        // check password
        $checkPassword = shows("SELECT password FROM admin WHERE username = '$username'")[0];
        if (!password_verify($password, $checkPassword -> password)) {
            echo "
            <script>
            alert('Password salah!')
            </script>
            ";

            return false;
        } else {
            $_SESSION["admin"] = true;
            $_SESSION["nickname"] = shows("SELECT nickname FROM admin WHERE username = '$username'")[0] -> nickname;
            header("Location: index.php");
        }
    } else {
        echo "
        <script>
        alert('Username tidak ditemukan!')
        </script>
        ";

        return false;
    }
}

function RegisterAdminGeneral($credentials) {
    global $conn;

    // define
    $nickname = $credentials["nickname"];
    $username = $credentials["username"];
    $password = $credentials["password"];
    $passwordConfirmation = $credentials["passwordConfirmation"];


    // username validation
    $username = strtolower(stripslashes($username));
    
    // password validation
    $password = mysqli_real_escape_string($conn, $password);

    if ($password !== $passwordConfirmation) {
        echo "
        <script>
        alert('Password tidak sama dengan konfirmasi!')
        </script>
        ";

        return false;
    }

    // encrypt password
    $password = password_hash($password, PASSWORD_DEFAULT);

    // insert
    $query = "INSERT INTO admin VALUES(NULL, '$username', '$password', '$nickname')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}


function InsertDiterima() {
    global $conn;

    $siswa_diterima = shows("SELECT * FROM siswa WHERE diterima_di IN ('TKJ', 'RPL', 'MM', 'AKL', 'OTKP', 'BDP')");

    foreach ($siswa_diterima as $siswa) {
        $nama = $siswa->nama;
        $nisn = $siswa->nisn;
        $nik = $siswa->nik;
        $jurusan = $siswa->diterima_di;
        $jeniskelamin = $siswa->jenis_kelamin;
        $alamat = $siswa->alamat;
        $tanggallahir = $siswa->tanggal_lahir;
        $email = $siswa->email;
        $foto = $siswa->gambar;

        mysqli_query($conn, "INSERT INTO murid VALUES(
            NULL,
            '$nama',
            '$nisn',
            '$nik',
            '$jurusan',
            '$jeniskelamin',
            '$alamat',
            '$tanggallahir',
            '$email',
            '$foto'
        )");
    }

    return mysqli_affected_rows($conn);
}


function InsertDataGuru($data) {
    global $conn;

    // define
    $nama = $data["nama"];
    $alamat = $data["alamat"];
    $jeniskelamin = $data["jeniskelamin"];
    $jabatan = $data["jabatan"];
    $lainnya = $data["lainnya"];
    $foto = upload();

    if (!$foto) {
        return false;
    }

    $query = "INSERT INTO gurukaryawan VALUES(NULL, '$nama', '$alamat', '$jeniskelamin', '$jabatan', '$lainnya', '$foto')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function InsertDataSiswa($data) {
    global $conn;

    // define
    $nama = $data["nama"];
    $alamat = $data["alamat"];
    $nisn = $data["nisn"];
    $jurusan = $data["jurusan"];
    $jeniskelamin = $data["jeniskelamin"];
    $nik = $data["nik"];
    $tanggallahir = $data["tanggallahir"];
    $email = $data["email"];
    $foto = upload();

    if (!$foto) {
        return false;
    }

    $query = "INSERT INTO murid VALUES( NULL,
                                        '$nama',
                                        '$nisn',
                                        '$nik',
                                        '$jurusan',
                                        '$jeniskelamin',
                                        '$alamat',
                                        '$tanggallahir',
                                        '$email',
                                        '$foto')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function TambahGaleri($data) {
    global $conn;

    // define
    $judul = $data["title"];
    $deskripsi = $data["description"];
    $foto = upload();
    $uploader = $data["uploader"];

    if (!$foto) {
        return false;
    }

    $now = date("Y-m-d H:i:s");

    $query = "INSERT INTO postingan VALUES(NULL, '$judul', '$deskripsi', '$foto', '1', '$now', '$uploader')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function EditGaleri($data) {
    global $conn;

    // define 
    $id = $data["id"];
    $judul = $data["title"];
    $deskripsi = $data["description"];
    $fotoLama = $data["fotolama"];
    $uploader = $data["uploader"];
    $now = date("Y-m-d H:i:s");

    if ($_FILES["foto"]["error"] == 4) {
        $foto = $fotoLama;
    } else {
        $foto = upload();
    }

    $query = "UPDATE postingan SET
                judul = '$judul',
                deskripsi = '$deskripsi',
                foto = '$foto',
                date = '$now',
                uploader = '$uploader'
            WHERE id = '$id'";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}