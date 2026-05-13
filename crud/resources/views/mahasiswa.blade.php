<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-color: #ffe6f0;
        }

        .header-pink{
            background-color: #ff69b4;
            color: white;
        }

        .btn-pink{
            background-color: #ff69b4;
            color: white;
        }

        .btn-pink:hover{
            background-color: #ff1493;
            color: white;
        }

        .table thead{
            background-color: #ffc0cb;
        }

    </style>

</head>
<body>

<div class="container mt-5">

    <div class="card shadow-lg border-0 rounded-4">

        <!-- Header -->
        <div class="card-header header-pink text-center rounded-top-4">
            <h2>🌸 Daftar Mahasiswa 🌸</h2>
        </div>

        <div class="card-body">

            <!-- Tombol Tambah Data -->
            <button class="btn btn-pink mb-4"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#formMahasiswa">

                Tambah Data

            </button>

            <!-- Form -->
            <div class="collapse" id="formMahasiswa">

                <div class="card card-body mb-4 border-0 shadow-sm">

                    <h4 class="text-center mb-4 text-secondary">
                        Tambah Data Mahasiswa
                    </h4>

                    <form id="formData">

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text"
                                   class="form-control"
                                   id="nama"
                                   placeholder="Masukkan nama"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NIM</label>
                            <input type="text"
                                   class="form-control"
                                   id="nim"
                                   placeholder="Masukkan NIM"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jurusan</label>
                            <input type="text"
                                   class="form-control"
                                   id="jurusan"
                                   placeholder="Masukkan jurusan"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-pink w-100">

                            Simpan Data

                        </button>

                    </form>

                </div>

            </div>

            <!-- Tabel -->
            <table class="table table-bordered table-hover text-center">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Jurusan</th>
                    </tr>
                </thead>

                <tbody id="tabelMahasiswa">

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

    let nomor = 1;

    document.getElementById('formData').addEventListener('submit', function(e){

        e.preventDefault();

        let nama = document.getElementById('nama').value;
        let nim = document.getElementById('nim').value;
        let jurusan = document.getElementById('jurusan').value;

        let tabel = document.getElementById('tabelMahasiswa');

        let row = `
            <tr>
                <td>${nomor++}</td>
                <td>${nama}</td>
                <td>${nim}</td>
                <td>${jurusan}</td>
            </tr>
        `;

        tabel.innerHTML += row;

        document.getElementById('formData').reset();

    });

</script>

</body>
</html>