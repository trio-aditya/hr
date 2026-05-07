<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Icon   -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <div class="col-lg-12">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Data Karyawan</h5>
                <button onclick="logout()" class="btn btn-danger"> <i class="bi bi-box-arrow-right"></i> Logout </button>
            </div>
            <div class="table-responsive">
                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalAdd">
                    <i class="bi bi-plus-circle"></i> Tambah Data
                </button>
                <button onclick="printData()" class="btn btn-primary btn-sm"> <i class="bi bi-printer"></i> Cetak</button>
                <div id="printArea">
                    <table class="table table-striped mt-2">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">No.</th>
                                <th>Nama Karyawan</th>
                                <th>Gaji</th>
                                <th class="text-center no-print" style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <!-- Start Tambah Data -->
    <div class="modal fade" id="modalAdd" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama karyawan...">
                        </div>
                        <div class="form-group mt-2">
                            <label for="gaji">Gaji</label>
                            <input type="text" class="form-control" id="gaji" name="gaji" placeholder="Masukkan gaji karyawan...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button onclick="tambahData()" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Tambah Data -->

    <!-- Start Edit Data -->
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-id">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input type="text" class="form-control" id="edit-nama" placeholder="Masukkan nama karyawan...">
                        </div>
                        <div class="form-group mt-2">
                            <label for="gaji">Gaji</label>
                            <input type="text" class="form-control" id="edit-gaji" placeholder="Masukkan gaji karyawan...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button onclick="updateData()" class="btn btn-primary">Update</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Edit Data -->


    <script>
        let token = localStorage.getItem('token');
        if (!token) {
            //Jika belum login
            window.location.href = 'login.php';
        } else {
            try {
                //Decode Payload JWT
                let payload = JSON.parse(
                    atob(token.split('.')[1])
                );

                //Waktu Sekarang
                let now = Math.floor(
                    Date.now() / 1000
                );

                //Cek Expired
                if (payload.exp < now) {
                    alert('Session expired');
                    localStorage.removeItem('token');
                    window.location.href = 'login.php';
                }
            } catch (error) {
                localStorage.removeItem('token');
                window.location.href = 'login.php';
            }
        }

        loadData();

        //Start Menampilkan Data
        function loadData() {
            fetch('api/karyawan/index.php')
                .then(response => response.json())
                .then(data => {
                    let rows = '';
                    // Jika data kosong
                    if (!data || data.length === 0) {
                        rows = `<tr><td colspan="4" class="text-center">Data kosong</td></tr>`;
                    } else {
                        data.forEach((item, index) => {
                            rows += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${item.nama}</td>
                                <td>
                                    Rp ${Number(item.gaji)
                                        .toLocaleString('id-ID')}
                                </td>
                                <td class="no-print">
                                    <button onclick="showEditModal(
                                        '${item.id}',
                                        '${item.nama}',
                                        '${item.gaji}',
                                    )" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button onclick="hapusData(${item.id})" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        });
                    }
                    document.getElementById('tbody').innerHTML = rows;
                })
                .catch(error => {
                    console.log(error);
                    alert('Gagal load data!');
                });
        }
        // End Menampilkan Data

        //Start Tambah Data
        function tambahData() {

            fetch('api/karyawan/store.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        nama: document.getElementById('nama').value,
                        gaji: document.getElementById('gaji').value,
                    })
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    bootstrap.Modal.getInstance(
                        document.getElementById('modalAdd')
                    ).hide();
                    loadData();
                });
        }
        // End Tambah Data

        //Start Update Data
        function updateData() {

            let id = document.getElementById('edit-id').value;
            fetch(
                    'api/karyawan/update.php?id=' + id, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            nama: document.getElementById('edit-nama').value,
                            gaji: document.getElementById('edit-gaji').value,
                        })
                    }
                )
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    bootstrap.Modal.getInstance(
                        document.getElementById('modalEdit')
                    ).hide();
                    loadData();
                });
        }
        //End Update Data

        //Start Menampilkan Modal Edit
        function showEditModal(id, nama, gaji, ) {

            console.log(id);
            console.log(nama);
            console.log(gaji);
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-gaji').value = gaji;

            let modal = new bootstrap.Modal(
                document.getElementById('modalEdit')
            );

            modal.show();
        }
        //End Menampilkan Modal Edit

        //Start Hapus Data
        function hapusData(id) {

            let konfirmasi = confirm(
                'Yakin ingin menghapus data?'
            );

            if (konfirmasi) {
                fetch('api/karyawan/delete.php?id=' + id, {
                        method: 'GET'
                    })
                    .then(res => res.json())
                    .then(data => {
                        alert(data.message);
                        loadData();
                    })
                    .catch(error => {
                        console.log(error);
                        alert('Gagal menghapus data!');
                    });
            }
        }
        //End Hapus Data

        //Start Cetak Data
        function printData() {
            let printContents = document.getElementById('printArea').innerHTML;
            let originalContents = document.body.innerHTML;

            document.body.innerHTML = `${printContents}`;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload();
        }
        //End Cetak Data

        //Start Logout
        function logout() {
            localStorage.removeItem('token');
            window.location = 'login.php';
        }
        //End Logout
    </script>
</body>

</html>