<?php
header('Content-Type: application/json');
include 'koneksi.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

// ==========================================
// 1. MODUL API: MAHASISWA
// ==========================================
if ($action == 'list_mahasiswa') {
    $q = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");
    $data = [];
    while ($row = mysqli_fetch_assoc($q)) { $data[] = $row; }
    echo json_encode($data); exit;
}

if ($action == 'get_single_mahasiswa') {
    $id = intval($_GET['id']);
    $q = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id = $id");
    echo json_encode(mysqli_fetch_assoc($q)); exit;
}

if ($action == 'save_mahasiswa') {
    $id = $_POST['id'] ?? '';
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // --- VALIDASI NIM GANDA ---
    if (empty($id)) {
        // Jika Tambah Data Baru: Cek apakah NIM sudah ada di database
        $cek_nim = mysqli_query($conn, "SELECT nim FROM mahasiswa WHERE nim = '$nim'");
    } else {
        // Jika Edit Data: Cek apakah NIM digunakan oleh data lain (selain data dirinya sendiri)
        $cek_nim = mysqli_query($conn, "SELECT nim FROM mahasiswa WHERE nim = '$nim' AND id != $id");
    }

    if (mysqli_num_rows($cek_nim) > 0) {
        // Jika NIM ditemukan, kirim respon status 'duplicate' ke frontend
        echo json_encode(['status' => 'duplicate', 'message' => 'NIM sudah terdaftar di sistem!']);
        exit;
    }
    // --- AKHIR VALIDASI ---

    // Jalankan query simpan seperti biasa jika lolos validasi
    if (empty($id)) {
        $sql = "INSERT INTO mahasiswa (nim, nama, jurusan, email) VALUES ('$nim', '$nama', '$jurusan', '$email')";
    } else {
        $sql = "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan', email='$email' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) { 
        echo json_encode(['status' => 'success']); 
    } else { 
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]); 
    }
    exit;
}

if ($action == 'delete_mahasiswa') {
    $id = intval($_POST['id']);
    if (mysqli_query($conn, "DELETE FROM mahasiswa WHERE id = $id")) { echo json_encode(['status' => 'success']); } 
    else { echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]); }
    exit;
}

// ==========================================
// 2. MODUL API: DOSEN
// ==========================================
if ($action == 'list_dosen') {
    $q = mysqli_query($conn, "SELECT * FROM dosen ORDER BY id DESC");
    $data = [];
    while ($row = mysqli_fetch_assoc($q)) { $data[] = $row; }
    echo json_encode($data); exit;
}

if ($action == 'get_single_dosen') {
    $id = intval($_GET['id']);
    $q = mysqli_query($conn, "SELECT * FROM dosen WHERE id = $id");
    echo json_encode(mysqli_fetch_assoc($q)); exit;
}

if ($action == 'save_dosen') {
    $id = $_POST['id'] ?? '';
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    if (empty($id)) {
        $sql = "INSERT INTO dosen (nama, alamat) VALUES ('$nama', '$alamat')";
    } else {
        $sql = "UPDATE dosen SET nama='$nama', alamat='$alamat' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) { echo json_encode(['status' => 'success']); } 
    else { echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]); }
    exit;
}

if ($action == 'delete_dosen') {
    $id = intval($_POST['id']);
    if (mysqli_query($conn, "DELETE FROM dosen WHERE id = $id")) { echo json_encode(['status' => 'success']); } 
    else { echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]); }
    exit;
}

// ==========================================
// 3. MODUL API: MATA KULIAH
// ==========================================
if ($action == 'list_matkul') {
    $q = mysqli_query($conn, "SELECT * FROM matkul ORDER BY id DESC");
    $data = [];
    while ($row = mysqli_fetch_assoc($q)) { $data[] = $row; }
    echo json_encode($data); exit;
}

if ($action == 'get_single_matkul') {
    $id = intval($_GET['id']);
    $q = mysqli_query($conn, "SELECT * FROM matkul WHERE id = $id");
    echo json_encode(mysqli_fetch_assoc($q)); exit;
}

if ($action == 'save_matkul') {
    $id = $_POST['id'] ?? '';
    $matkul = mysqli_real_escape_string($conn, $_POST['matkul']);
    $sks = intval($_POST['sks']);

    // --- VALIDASI NAMA MATKUL GANDA ---
    if (empty($id)) {
        // Jika Tambah Baru: Cek apakah nama matkul sudah ada
        $cek_matkul = mysqli_query($conn, "SELECT matkul FROM matkul WHERE matkul = '$matkul'");
    } else {
        // Jika Edit: Cek apakah nama matkul digunakan oleh data lain
        $cek_matkul = mysqli_query($conn, "SELECT matkul FROM matkul WHERE matkul = '$matkul' AND id != $id");
    }

    if (mysqli_num_rows($cek_matkul) > 0) {
        echo json_encode(['status' => 'duplicate', 'message' => 'Mata Kuliah dengan nama tersebut sudah terdaftar!']);
        exit;
    }
    // --- AKHIR VALIDASI ---

    if (empty($id)) {
        $sql = "INSERT INTO matkul (matkul, sks) VALUES ('$matkul', $sks)";
    } else {
        $sql = "UPDATE matkul SET matkul='$matkul', sks=$sks WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) { echo json_encode(['status' => 'success']); } 
    else { echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]); }
    exit;
}

if ($action == 'delete_matkul') {
    $id = intval($_POST['id']);
    if (mysqli_query($conn, "DELETE FROM matkul WHERE id = $id")) { echo json_encode(['status' => 'success']); } 
    else { echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]); }
    exit;
}

// ==========================================
// 4. MODUL API: JADWAL (INNER JOIN)
// ==========================================
if ($action == 'list_jadwal') {
    $sql = "SELECT jadwal.*, dosen.nama AS nama_dosen, matkul.matkul AS nama_matkul 
            FROM jadwal 
            INNER JOIN dosen ON jadwal.id_dosen = dosen.id 
            INNER JOIN matkul ON jadwal.id_matkul = matkul.id 
            ORDER BY jadwal.id DESC";
    $q = mysqli_query($conn, $sql);
    $data = [];
    while ($row = mysqli_fetch_assoc($q)) { $data[] = $row; }
    echo json_encode($data); exit;
}

if ($action == 'get_single_jadwal') {
    $id = intval($_GET['id']);
    $q = mysqli_query($conn, "SELECT * FROM jadwal WHERE id = $id");
    echo json_encode(mysqli_fetch_assoc($q)); exit;
}

if ($action == 'save_jadwal') {
    $id = $_POST['id'] ?? '';
    $id_dosen = intval($_POST['id_dosen']);
    $id_matkul = intval($_POST['id_matkul']);
    $waktu = mysqli_real_escape_string($conn, $_POST['waktu']);
    $ruang = mysqli_real_escape_string($conn, $_POST['ruang']);

    // --- VALIDASI BENTROK JADWAL (Dosen & Waktu ATAU Ruang & Waktu) ---
    if (empty($id)) {
        // Jika Tambah Baru
        $cek_bentrok = mysqli_query($conn, "SELECT id FROM jadwal WHERE (id_dosen = $id_dosen AND waktu = '$waktu') OR (ruang = '$ruang' AND waktu = '$waktu')");
    } else {
        // Jika Edit
        $cek_bentrok = mysqli_query($conn, "SELECT id FROM jadwal WHERE ((id_dosen = $id_dosen AND waktu = '$waktu') OR (ruang = '$ruang' AND waktu = '$waktu')) AND id != $id");
    }

    if (mysqli_num_rows($cek_bentrok) > 0) {
        echo json_encode(['status' => 'duplicate', 'message' => 'Jadwal bentrok! Dosen sudah memiliki jadwal di waktu tersebut, atau ruangan sedang digunakan oleh kelas lain.']);
        exit;
    }
    // --- AKHIR VALIDASI ---

    if (empty($id)) {
        $sql = "INSERT INTO jadwal (id_dosen, id_matkul, waktu, ruang) VALUES ($id_dosen, $id_matkul, '$waktu', '$ruang')";
    } else {
        $sql = "UPDATE jadwal SET id_dosen=$id_dosen, id_matkul=$id_matkul, waktu='$waktu', ruang='$ruang' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) { echo json_encode(['status' => 'success']); } 
    else { echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]); }
    exit;
}

if ($action == 'delete_jadwal') {
    $id = intval($_POST['id']);
    if (mysqli_query($conn, "DELETE FROM jadwal WHERE id = $id")) { echo json_encode(['status' => 'success']); } 
    else { echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]); }
    exit;
}
?>