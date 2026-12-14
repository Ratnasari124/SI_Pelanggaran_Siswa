<?php
/** @var mysqli $conn */

$pesan = "";
$daftar_kategori = ['Ringan', 'Sedang', 'Berat', 'Sangat Berat'];

if (isset($_POST['simpan'])) {
    $nama_sanksi = mysqli_real_escape_string($conn, trim($_POST['nama_sanksi'] ?? ''));
    $kategori    = trim($_POST['kategori'] ?? '');
    $min_poin    = intval($_POST['min_poin'] ?? 0);
    $max_poin    = intval($_POST['max_poin'] ?? 0);

    if ($nama_sanksi === '') {
        $pesan = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    <strong>Gagal!</strong> Nama Sanksi wajib diisi.
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                  </div>";
    } elseif (!in_array($kategori, $daftar_kategori, true)) {
        $pesan = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    <strong>Gagal!</strong> Silakan pilih tingkatan sanksi yang valid.
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                  </div>";
    } elseif ($max_poin < $min_poin) {
        $pesan = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    <strong>Gagal!</strong> Nilai Poin Maksimal tidak boleh lebih kecil dari Poin Minimal.
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                  </div>";
    } else {
        $kategori_safe = mysqli_real_escape_string($conn, $kategori);
        $sql   = "INSERT INTO sanksi (nama_sanksi, kategori, min_poin, max_poin)
                  VALUES ('$nama_sanksi', '$kategori_safe', '$min_poin', '$max_poin')";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            $_SESSION['status_pesan'] = [
                'tipe'  => 'success',
                'judul' => 'Berhasil!',
                'teks'  => 'Data tingkatan sanksi berhasil ditambahkan.'
            ];
            echo "<script>window.location.href = 'index.php?page=sanksi';</script>";
            exit;
        } else {
            $pesan = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                        <strong>Gagal Menyimpan:</strong> " . htmlspecialchars(mysqli_error($conn)) . "
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                      </div>";
        }
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Tambah Tingkatan Sanksi</h2>
    <a href="index.php?page=sanksi" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<?= $pesan; ?>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Sanksi</label>
                <input type="text" name="nama_sanksi" class="form-control" placeholder="Contoh: Peringatan Keras, Skorsing 3 Hari" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tingkatan Sanksi</label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih Tingkatan --</option>
                    <?php foreach ($daftar_kategori as $kat): ?>
                        <option value="<?= htmlspecialchars($kat); ?>"><?= htmlspecialchars($kat); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Minimal Akumulasi Poin</label>
                    <input type="number" name="min_poin" class="form-control" placeholder="Contoh: 51" min="0" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Maksimal Akumulasi Poin</label>
                    <input type="number" name="max_poin" class="form-control" placeholder="Contoh: 100" min="0" required>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-end gap-2">
                <button type="submit" name="simpan" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Sanksi</button>
                <button type="reset" class="btn btn-outline-secondary">Reset</button>
            </div>
        </form>
    </div>
</div>