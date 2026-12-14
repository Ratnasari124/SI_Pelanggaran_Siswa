<?php
/** @var mysqli $conn */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = intval($_GET['id'] ?? 0);
$pesan_alert = '';
$swal_error  = '';
$daftar_kategori = ['Ringan', 'Sedang', 'Berat', 'Sangat Berat'];

if ($id <= 0) {
    $pesan_alert = "<div class='alert alert-danger'>ID sanksi tidak valid.</div>";
}

// 1. Proses jika tombol update diklik
if ($id > 0 && isset($_POST['update'])) {
    $nama_sanksi_raw = trim($_POST['nama_sanksi'] ?? '');
    $kategori_raw    = trim($_POST['kategori'] ?? '');
    $min_poin        = intval($_POST['min_poin'] ?? 0);
    $max_poin        = intval($_POST['max_poin'] ?? 0);

    if ($nama_sanksi_raw === '') {
        $pesan_alert = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                            <strong>Gagal!</strong> Nama / bentuk sanksi wajib diisi.
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                        </div>";
    } elseif (!in_array($kategori_raw, $daftar_kategori, true)) {
        $pesan_alert = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                            <strong>Gagal!</strong> Silakan pilih tingkatan sanksi yang valid.
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                        </div>";
    } elseif ($max_poin < $min_poin) {
        $pesan_alert = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                            <strong>Gagal!</strong> Poin maksimal tidak boleh lebih kecil dari poin minimal.
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                        </div>";
    } else {
        $nama_sanksi   = mysqli_real_escape_string($conn, $nama_sanksi_raw);
        $kategori_safe = mysqli_real_escape_string($conn, $kategori_raw);
        $sql_update    = "UPDATE sanksi
                          SET nama_sanksi = '$nama_sanksi',
                              kategori = '$kategori_safe',
                              min_poin = $min_poin,
                              max_poin = $max_poin
                          WHERE id = $id";
        $update = mysqli_query($conn, $sql_update);

        if ($update) {
            $_SESSION['status_pesan'] = [
                'tipe'  => 'success',
                'judul' => 'Berhasil!',
                'teks'  => 'Data sanksi berhasil diubah.'
            ];
            echo "<script>window.location.href = 'index.php?page=sanksi';</script>";
            exit;
        } else {
            $err_msg = htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8');
            $swal_error = "
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat mengubah data: {$err_msg}',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
            </script>";
        }
    }
}

// 2. Ambil data sanksi terbaru dari database
$data = null;
if ($id > 0) {
    $query_data = mysqli_query($conn, "SELECT id, nama_sanksi, kategori, min_poin, max_poin FROM sanksi WHERE id = $id LIMIT 1");
    if ($query_data && mysqli_num_rows($query_data) > 0) {
        $data = mysqli_fetch_assoc($query_data);
    } elseif ($pesan_alert === '') {
        $pesan_alert = "<div class='alert alert-warning'>Data sanksi tidak ditemukan.</div>";
    }
}
?>

<?= $swal_error ?>

<div class="card shadow-sm mb-4 border-0">
    <div class="card-header bg-warning text-dark py-3">
        <h5 class="m-0 fw-bold"><i class="fas fa-edit"></i> Edit Data Sanksi</h5>
    </div>
    <div class="card-body p-4 bg-white">
        <?= $pesan_alert ?>

        <?php if ($data): ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label fw-bold">Nama / Bentuk Sanksi</label>
                <textarea name="nama_sanksi" class="form-control" rows="4" required><?= htmlspecialchars($data['nama_sanksi'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tingkatan Sanksi</label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih Tingkatan --</option>
                    <?php foreach ($daftar_kategori as $kat): ?>
                        <?php $selected = (($data['kategori'] ?? '') === $kat) ? 'selected' : ''; ?>
                        <option value="<?= htmlspecialchars($kat); ?>" <?= $selected; ?>>
                            <?= htmlspecialchars($kat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold">Akumulasi Poin Minimal</label>
                    <input type="number" name="min_poin" class="form-control" value="<?= intval($data['min_poin']); ?>" min="0" required>
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold">Akumulasi Poin Maksimal</label>
                    <input type="number" name="max_poin" class="form-control" value="<?= intval($data['max_poin']); ?>" min="0" required>
                </div>
            </div>

            <div class="border-top pt-3 d-flex justify-content-end">
                <a href="index.php?page=sanksi" class="btn btn-secondary me-2 px-4"><i class="fas fa-arrow-left"></i> Batal</a>
                <button type="submit" name="update" class="btn btn-warning px-4 fw-bold"><i class="fas fa-save"></i> Update Data</button>
            </div>
        </form>
        <?php else: ?>
        <a href="index.php?page=sanksi" class="btn btn-secondary px-4"><i class="fas fa-arrow-left"></i> Kembali</a>
        <?php endif; ?>
    </div>
</div>