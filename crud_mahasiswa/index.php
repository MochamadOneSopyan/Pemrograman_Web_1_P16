<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand" href="#">SIAKAD MODERN</a>
        <div class="navbar-nav ms-auto">
            <span class="nav-link text-light me-3">Selamat Datang, <strong><?= $_SESSION['username']; ?></strong></span>
            <a class="btn btn-danger btn-sm px-3 text-white" href="logout.php">Keluar</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    
    <ul class="nav nav-tabs mb-4" id="siakadTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" id="mahasiswa-tab" data-bs-toggle="tab" data-bs-target="#panel-mahasiswa" type="button" onclick="loadMahasiswa()">Data Mahasiswa</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="dosen-tab" data-bs-toggle="tab" data-bs-target="#panel-dosen" type="button" onclick="loadDosen()">Data Dosen</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="matkul-tab" data-bs-toggle="tab" data-bs-target="#panel-matkul" type="button" onclick="loadMatkul()">Data Matkul</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="jadwal-tab" data-bs-toggle="tab" data-bs-target="#panel-jadwal" type="button" onclick="loadJadwal()">Jadwal Perkuliahan</button>
        </li>
    </ul>

    <div class="tab-content" id="siakadTabContent">
        <div class="tab-pane fade show active" id="panel-mahasiswa">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Daftar Mahasiswa</h2>
                <button class="btn btn-primary" onclick="bukaModalMahasiswa('tambah')">Tambah Mahasiswa</button>
            </div>
            <div class="card shadow border-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Email</th><th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tempat-data-mahasiswa"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="panel-dosen">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Daftar Dosen Pengampu</h2>
                <button class="btn btn-primary" onclick="bukaModalDosen('tambah')">Tambah Dosen</button>
            </div>
            <div class="card shadow border-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th><th>Nama Dosen</th><th>Alamat</th><th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tempat-data-dosen"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="panel-matkul">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Daftar Mata Kuliah</h2>
                <button class="btn btn-primary" onclick="bukaModalMatkul('tambah')">Tambah Matkul</button>
            </div>
            <div class="card shadow border-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th><th>Nama Mata Kuliah</th><th>SKS</th><th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tempat-data-matkul"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="panel-jadwal">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Jadwal Perkuliahan</h2>
                <button class="btn btn-primary" onclick="bukaModalJadwal('tambah')">Tambah Jadwal</button>
            </div>
            <div class="card shadow border-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th><th>Dosen</th><th>Mata Kuliah</th><th>Waktu</th><th>Ruang</th><th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tempat-data-jadwal"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="mahasiswaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mhsModalTitle">Form Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formMahasiswa" onsubmit="simpanMahasiswa(event)">
                <div class="modal-body">
                    <input type="hidden" id="mhs_id" name="id">
                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" class="form-control" id="mhs_nim" name="nim" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="mhs_nama" name="nama" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <input type="text" class="form-control" id="mhs_jurusan" name="jurusan" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="mhs_email" name="email" required autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="dosenModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dosenModalTitle">Form Dosen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formDosen" onsubmit="simpanDosen(event)">
                <div class="modal-body">
                    <input type="hidden" id="dosen_id" name="id">
                    <div class="mb-3">
                        <label class="form-label">Nama Dosen</label>
                        <input type="text" class="form-control" id="dosen_nama" name="nama" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" id="dosen_alamat" name="alamat" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="matkulModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="matkulModalTitle">Form Mata Kuliah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formMatkul" onsubmit="simpanMatkul(event)">
                <div class="modal-body">
                    <input type="hidden" id="matkul_id" name="id">
                    <div class="mb-3">
                        <label class="form-label">Nama Mata Kuliah</label>
                        <input type="text" class="form-control" id="matkul_nama" name="matkul" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah SKS</label>
                        <input type="number" class="form-control" id="matkul_sks" name="sks" min="1" max="6" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="jadwalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="jadwalModalTitle">Form Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formJadwal" onsubmit="simpanJadwal(event)">
                <div class="modal-body">
                    <input type="hidden" id="jadwal_id" name="id">
                    <div class="mb-3">
                        <label class="form-label">Pilih Dosen</label>
                        <select class="form-select" id="jadwal_id_dosen" name="id_dosen" required></select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilih Mata Kuliah</label>
                        <select class="form-select" id="jadwal_id_matkul" name="id_matkul" required></select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Waktu (Hari, Jam)</label>
                        <input type="text" class="form-control" id="jadwal_waktu" name="waktu" placeholder="Contoh: Selasa, 10:00 - 12:30" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ruang</label>
                        <input type="text" class="form-control" id="jadwal_ruang" name="ruang" placeholder="Contoh: Ruang 402" required autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>