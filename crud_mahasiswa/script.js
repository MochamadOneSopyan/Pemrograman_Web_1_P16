// Inisialisasi Instansiasi Komponen Modal Bootstrap DOM
const mhsModal = new bootstrap.Modal(document.getElementById("mahasiswaModal"));
const dsnModal = new bootstrap.Modal(document.getElementById("dosenModal"));
const mtkModal = new bootstrap.Modal(document.getElementById("matkulModal"));
const jdwModal = new bootstrap.Modal(document.getElementById("jadwalModal"));

// Memuat data mahasiswa pertama kali halaman dimuat
document.addEventListener("DOMContentLoaded", () => {
  loadMahasiswa();
});

// ==========================================
// CONTROLLER: MAHASISWA
// ==========================================
function loadMahasiswa() {
  fetch("api.php?action=list_mahasiswa")
    .then((res) => res.json())
    .then((data) => {
      let html = "";
      if (data.length === 0) {
        html =
          '<tr><td colspan="6" class="text-center p-4 text-muted">Belum ada data mahasiswa.</td></tr>';
      } else {
        data.forEach((mhs, index) => {
          html += `<tr>
                        <td class="align-middle">${index + 1}</td>
                        <td class="align-middle">${mhs.nim}</td>
                        <td class="align-middle">${mhs.nama}</td>
                        <td class="align-middle">${mhs.jurusan}</td>
                        <td class="align-middle">${mhs.email}</td>
                        <td class="text-center align-middle">
                            <button class="btn btn-warning btn-sm me-1" onclick="siapkanEditMahasiswa(${mhs.id})">Edit</button>
                            <button class="btn btn-danger btn-sm" onclick="hapusMahasiswa(${mhs.id})">Hapus</button>
                        </td>
                    </tr>`;
        });
      }
      document.getElementById("tempat-data-mahasiswa").innerHTML = html;
    });
}

function bukaModalMahasiswa(tipe) {
  document.getElementById("mhsModalTitle").innerText =
    tipe === "tambah" ? "Tambah Data Mahasiswa" : "Ubah Data Mahasiswa";
  document.getElementById("formMahasiswa").reset();
  document.getElementById("mhs_id").value = "";
  mhsModal.show();
}

function siapkanEditMahasiswa(id) {
  fetch(`api.php?action=get_single_mahasiswa&id=${id}`)
    .then((res) => res.json())
    .then((data) => {
      document.getElementById("mhs_id").value = data.id;
      document.getElementById("mhs_nim").value = data.nim;
      document.getElementById("mhs_nama").value = data.nama;
      document.getElementById("mhs_jurusan").value = data.jurusan;
      document.getElementById("mhs_email").value = data.email;
      document.getElementById("mhsModalTitle").innerText =
        "Ubah Data Mahasiswa";
      mhsModal.show();
    });
}

function simpanMahasiswa(event) {
  event.preventDefault();
  const formData = new FormData(document.getElementById("formMahasiswa"));

  fetch("api.php?action=save_mahasiswa", {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((res) => {
      if (res.status === "success") {
        // Pop-up modern sukses
        Swal.fire({
          icon: "success",
          title: "Berhasil!",
          text: "Data mahasiswa berhasil disimpan.",
          confirmButtonText: "OK",
        });
        mhsModal.hide();
        loadMahasiswa();
      } else if (res.status === "duplicate") {
        // Pop-up modern peringatan data ganda/primary key sama
        Swal.fire({
          icon: "warning",
          title: "Duplikasi Terdeteksi",
          text: res.message,
          confirmButtonText: "Mengerti",
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Terjadi Kesalahan",
          text: res.message,
        });
      }
    })
    .catch((err) => {
      console.error("Gagal mengirim data: ", err);
      Swal.fire(
        "Error",
        "Terjadi kesalahan sistem saat menyimpan data.",
        "error",
      );
    });
}

function hapusMahasiswa(id) {
  if (confirm("Hapus mahasiswa ini?")) {
    const fData = new FormData();
    fData.append("id", id);
    fetch("api.php?action=delete_mahasiswa", { method: "POST", body: fData })
      .then((res) => res.json())
      .then((res) => {
        if (res.status === "success") loadMahasiswa();
      });
  }
}

// ==========================================
// CONTROLLER: DOSEN
// ==========================================
function loadDosen() {
  fetch("api.php?action=list_dosen")
    .then((res) => res.json())
    .then((data) => {
      let html = "";
      if (data.length === 0) {
        html =
          '<tr><td colspan="4" class="text-center p-4 text-muted">Belum ada data dosen.</td></tr>';
      } else {
        data.forEach((dsn, index) => {
          html += `<tr>
                        <td class="align-middle">${index + 1}</td>
                        <td class="align-middle">${dsn.nama}</td>
                        <td class="align-middle">${dsn.alamat}</td>
                        <td class="text-center align-middle">
                            <button class="btn btn-warning btn-sm me-1" onclick="siapkanEditDosen(${dsn.id})">Edit</button>
                            <button class="btn btn-danger btn-sm" onclick="hapusDosen(${dsn.id})">Hapus</button>
                        </td>
                    </tr>`;
        });
      }
      document.getElementById("tempat-data-dosen").innerHTML = html;
    });
}

function bukaModalDosen(tipe) {
  document.getElementById("dosenModalTitle").innerText =
    tipe === "tambah" ? "Tambah Data Dosen" : "Ubah Data Dosen";
  document.getElementById("formDosen").reset();
  document.getElementById("dosen_id").value = "";
  dsnModal.show();
}

function siapkanEditDosen(id) {
  fetch(`api.php?action=get_single_dosen&id=${id}`)
    .then((res) => res.json())
    .then((data) => {
      document.getElementById("dosen_id").value = data.id;
      document.getElementById("dosen_nama").value = data.nama;
      document.getElementById("dosen_alamat").value = data.alamat;
      document.getElementById("dosenModalTitle").innerText = "Ubah Data Dosen";
      dsnModal.show();
    });
}

function simpanDosen(event) {
  event.preventDefault();
  const formData = new FormData(document.getElementById("formDosen"));
  fetch("api.php?action=save_dosen", { method: "POST", body: formData })
    .then((res) => res.json())
    .then((res) => {
      if (res.status === "success") {
        dsnModal.hide();
        loadDosen();
      }
    });
}

function hapusDosen(id) {
  if (confirm("Hapus dosen ini?")) {
    const fData = new FormData();
    fData.append("id", id);
    fetch("api.php?action=delete_dosen", { method: "POST", body: fData })
      .then((res) => res.json())
      .then((res) => {
        if (res.status === "success") loadDosen();
      });
  }
}

// ==========================================
// CONTROLLER: MATA KULIAH
// ==========================================
function loadMatkul() {
  fetch("api.php?action=list_matkul")
    .then((res) => res.json())
    .then((data) => {
      let html = "";
      if (data.length === 0) {
        html =
          '<tr><td colspan="4" class="text-center p-4 text-muted">Belum ada data mata kuliah.</td></tr>';
      } else {
        data.forEach((mtk, index) => {
          html += `<tr>
                        <td class="align-middle">${index + 1}</td>
                        <td class="align-middle">${mtk.matkul}</td>
                        <td class="align-middle">${mtk.sks} SKS</td>
                        <td class="text-center align-middle">
                            <button class="btn btn-warning btn-sm me-1" onclick="siapkanEditMatkul(${mtk.id})">Edit</button>
                            <button class="btn btn-danger btn-sm" onclick="hapusMatkul(${mtk.id})">Hapus</button>
                        </td>
                    </tr>`;
        });
      }
      document.getElementById("tempat-data-matkul").innerHTML = html;
    });
}

function bukaModalMatkul(tipe) {
  document.getElementById("matkulModalTitle").innerText =
    tipe === "tambah" ? "Tambah Mata Kuliah" : "Ubah Mata Kuliah";
  document.getElementById("formMatkul").reset();
  document.getElementById("matkul_id").value = "";
  mtkModal.show();
}

function siapkanEditMatkul(id) {
  fetch(`api.php?action=get_single_matkul&id=${id}`)
    .then((res) => res.json())
    .then((data) => {
      document.getElementById("matkul_id").value = data.id;
      document.getElementById("matkul_nama").value = data.matkul;
      document.getElementById("matkul_sks").value = data.sks;
      mtkModal.show();
    });
}

function simpanMatkul(event) {
  event.preventDefault();
  const formData = new FormData(document.getElementById("formMatkul"));

  fetch("api.php?action=save_matkul", {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((res) => {
      if (res.status === "success") {
        Swal.fire({
          icon: "success",
          title: "Berhasil!",
          text: "Data mata kuliah berhasil disimpan.",
          confirmButtonText: "OK",
        });
        mtkModal.hide();
        loadMatkul();
      } else if (res.status === "duplicate") {
        Swal.fire({
          icon: "warning",
          title: "Duplikasi Terdeteksi",
          text: res.message,
          confirmButtonText: "Mengerti",
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Terjadi Kesalahan",
          text: res.message,
        });
      }
    })
    .catch((err) => {
      console.error("Gagal mengirim data: ", err);
      Swal.fire("Error", "Terjadi kesalahan sistem.", "error");
    });
}

function hapusMatkul(id) {
  Swal.fire({
    title: "Apakah Anda yakin?",
    text: "Data mata kuliah yang dihapus tidak dapat dikembalikan!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#6c757d",
    confirmButtonText: "Ya, hapus!",
    cancelButtonText: "Batal",
  }).then((result) => {
    if (result.isConfirmed) {
      const fData = new FormData();
      fData.append("id", id);

      fetch("api.php?action=delete_matkul", {
        method: "POST",
        body: fData,
      })
        .then((res) => res.json())
        .then((res) => {
          if (res.status === "success") {
            Swal.fire(
              "Terhapus!",
              "Data mata kuliah telah dihapus.",
              "success",
            );
            loadMatkul();
          } else {
            Swal.fire("Error", res.message, "error");
          }
        })
        .catch((err) => {
          Swal.fire("Error", "Terjadi kesalahan sistem.", "error");
        });
    }
  });
}

function hapusMatkul(id) {
  if (confirm("Hapus mata kuliah ini?")) {
    const fData = new FormData();
    fData.append("id", id);
    fetch("api.php?action=delete_matkul", { method: "POST", body: fData })
      .then((res) => res.json())
      .then((res) => {
        if (res.status === "success") loadMatkul();
      });
  }
}

// ==========================================
// CONTROLLER: JADWAL KULIAH
// ==========================================
function loadDropdownOptions() {
  fetch("api.php?action=list_dosen")
    .then((res) => res.json())
    .then((data) => {
      let opt = '<option value="">-- Pilih Dosen --</option>';
      data.forEach(
        (d) => (opt += `<option value="${d.id}">${d.nama}</option>`),
      );
      document.getElementById("jadwal_id_dosen").innerHTML = opt;
    });
  fetch("api.php?action=list_matkul")
    .then((res) => res.json())
    .then((data) => {
      let opt = '<option value="">-- Pilih Mata Kuliah --</option>';
      data.forEach(
        (m) =>
          (opt += `<option value="${m.id}">${m.matkul} (${m.sks} SKS)</option>`),
      );
      document.getElementById("jadwal_id_matkul").innerHTML = opt;
    });
}

function loadJadwal() {
  fetch("api.php?action=list_jadwal")
    .then((res) => res.json())
    .then((data) => {
      let html = "";
      if (data.length === 0) {
        html =
          '<tr><td colspan="6" class="text-center p-4 text-muted">Belum ada jadwal perkuliahan.</td></tr>';
      } else {
        data.forEach((jdw, index) => {
          html += `<tr>
                        <td class="align-middle">${index + 1}</td>
                        <td class="align-middle"><strong>${jdw.nama_dosen}</strong></td>
                        <td class="align-middle">${jdw.nama_matkul}</td>
                        <td class="align-middle">${jdw.waktu}</td>
                        <td class="align-middle">${jdw.ruang}</td>
                        <td class="text-center align-middle">
                            <button class="btn btn-warning btn-sm me-1" onclick="siapkanEditJadwal(${jdw.id})">Edit</button>
                            <button class="btn btn-danger btn-sm" onclick="hapusJadwal(${jdw.id})">Hapus</button>
                        </td>
                    </tr>`;
        });
      }
      document.getElementById("tempat-data-jadwal").innerHTML = html;
    });
}

function bukaModalJadwal(tipe) {
  document.getElementById("jadwalModalTitle").innerText =
    tipe === "tambah" ? "Tambah Jadwal Perkuliahan" : "Ubah Jadwal Perkuliahan";
  document.getElementById("formJadwal").reset();
  document.getElementById("jadwal_id").value = "";
  loadDropdownOptions();
  jdwModal.show();
}

function siapkanEditJadwal(id) {
  loadDropdownOptions();
  setTimeout(() => {
    fetch(`api.php?action=get_single_jadwal&id=${id}`)
      .then((res) => res.json())
      .then((data) => {
        document.getElementById("jadwal_id").value = data.id;
        document.getElementById("jadwal_id_dosen").value = data.id_dosen;
        document.getElementById("jadwal_id_matkul").value = data.id_matkul;
        document.getElementById("jadwal_waktu").value = data.waktu;
        document.getElementById("jadwal_ruang").value = data.ruang;
        jdwModal.show();
      });
  }, 200);
}

function simpanJadwal(event) {
  event.preventDefault();
  const formData = new FormData(document.getElementById("formJadwal"));

  fetch("api.php?action=save_jadwal", {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((res) => {
      if (res.status === "success") {
        Swal.fire({
          icon: "success",
          title: "Berhasil!",
          text: "Data jadwal perkuliahan berhasil disimpan.",
          confirmButtonText: "OK",
        });
        jdwModal.hide();
        loadJadwal();
      } else if (res.status === "duplicate") {
        Swal.fire({
          icon: "error",
          title: "Jadwal Bentrok",
          text: res.message,
          confirmButtonText: "Tutup",
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Terjadi Kesalahan",
          text: res.message,
        });
      }
    })
    .catch((err) => {
      console.error("Gagal mengirim data: ", err);
      Swal.fire("Error", "Terjadi kesalahan sistem.", "error");
    });
}

function hapusJadwal(id) {
  Swal.fire({
    title: "Hapus Jadwal Ini?",
    text: "Data jadwal kuliah akan dihapus secara permanen.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#6c757d",
    confirmButtonText: "Hapus",
    cancelButtonText: "Batal",
  }).then((result) => {
    if (result.isConfirmed) {
      const fData = new FormData();
      fData.append("id", id);

      fetch("api.php?action=delete_jadwal", {
        method: "POST",
        body: fData,
      })
        .then((res) => res.json())
        .then((res) => {
          if (res.status === "success") {
            Swal.fire("Terhapus!", "Jadwal berhasil dihapus.", "success");
            loadJadwal();
          } else {
            Swal.fire("Error", res.message, "error");
          }
        })
        .catch((err) => {
          Swal.fire("Error", "Terjadi kesalahan sistem.", "error");
        });
    }
  });
}

function hapusJadwal(id) {
  if (confirm("Hapus jadwal ini?")) {
    const fData = new FormData();
    fData.append("id", id);
    fetch("api.php?action=delete_jadwal", { method: "POST", body: fData })
      .then((res) => res.json())
      .then((res) => {
        if (res.status === "success") loadJadwal();
      });
  }
}
