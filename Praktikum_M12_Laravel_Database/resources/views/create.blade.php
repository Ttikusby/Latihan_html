<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">PT. Rangga</span>
</nav>

<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-header">
            Tambah Karyawan Baru
        </div>

        <div class="card-body">
            <form action="/pegawai/simpan" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control"
                        placeholder="Ex: Budi Santoso" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Posisi / Jabatan</label>
                    <select name="posisi" class="form-select" required>
                        <option value="">Pilih Posisi</option>
                        <option value="Project Manager">Project Manager</option>
                        <option value="Programmer">Programmer</option>
                        <option value="Staff">Staff</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gaji (IDR)</label>
                    <input type="number" name="gaji" class="form-control"
                        placeholder="Ex: 5000000" required>
                </div>

                <div class="text-end">
                    <a href="/" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>