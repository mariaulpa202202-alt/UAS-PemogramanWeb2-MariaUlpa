<?php
// 1. PENGATURAN SESSION DAN WAKTU
date_default_timezone_set('Asia/Jakarta');
session_start();

// Menyiapkan data karyawan
if (!isset($_SESSION['daftar_karyawan'])) {
    $_SESSION['daftar_karyawan'] = [];
}

// Mengosongkan aktivitas lama satu kali
if (!isset($_SESSION['aktivitas_dibersihkan'])) {
    $_SESSION['aktivitas'] = [];
    $_SESSION['aktivitas_dibersihkan'] = true;
}

// Menyiapkan aktivitas
if (!isset($_SESSION['aktivitas'])) {
    $_SESSION['aktivitas'] = [];
}


// 2. FUNGSI MENCATAT AKTIVITAS
function catatAktivitas($keterangan) {
    $_SESSION['aktivitas'][] = [
        'keterangan' => $keterangan,
        'waktu' => date('d-m-Y H:i')
    ];

    if (count($_SESSION['aktivitas']) > 100) {
        array_shift($_SESSION['aktivitas']);
    }
}

// 3. CLASS PENGGAJIAN
class Penggajian {
    private $nama;
    private $jabatan;
    private $gajiPokok;
    private $tunjangan;
    private $potongan;

    public function __construct($nama, $jabatan, $gaji, $tunjangan, $potongan) {
        $this->nama = $nama;
        $this->jabatan = $jabatan;
        $this->gajiPokok = $gaji;
        $this->tunjangan = $tunjangan;
        $this->potongan = $potongan;
    }

    public function hitungGaji() {
        return $this->gajiPokok + $this->tunjangan - $this->potongan;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getJabatan() {
        return $this->jabatan;
    }
}

// 4. PROSES HAPUS DATA KARYAWAN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    $index = filter_var($_POST['hapus'], FILTER_VALIDATE_INT);

    if (
        $index !== false &&
        isset($_SESSION['daftar_karyawan'][$index])
    ) {
        $namaHapus = $_SESSION['daftar_karyawan'][$index]['nama'];

        catatAktivitas('Karyawan ' . $namaHapus . ' telah dihapus.');

        array_splice($_SESSION['daftar_karyawan'], $index, 1);
    }

    header("Location: penggajian.php");
    exit;
}

// 5. PROSES INPUT DATA KARYAWAN
$pesanError = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hitung'])) {
    $nama = trim($_POST['nama'] ?? '');
    $jabatan = $_POST['jabatan'] ?? '';

    $gajiInput = $_POST['gaji'] ?? '';
    $potonganInput = $_POST['potongan'] ?? '';

    $gajiValid = filter_var($gajiInput, FILTER_VALIDATE_INT);
    $potonganValid = filter_var($potonganInput, FILTER_VALIDATE_INT);

    $gaji = $gajiValid !== false ? $gajiValid : 0;
    $potongan = $potonganValid !== false ? $potonganValid : 0;

    // Menentukan tunjangan berdasarkan jabatan
    switch ($jabatan) {
        case "Manager":
            $tunjangan = 1000000;
            break;

        case "Admin":
            $tunjangan = 500000;
            break;

        case "Staff":
            $tunjangan = 300000;
            break;

        default:
            $tunjangan = 0;
            break;
    }

    // Validasi data
    if ($nama === "") {
        $pesanError = "Nama tidak boleh kosong!";
    } elseif (!in_array($jabatan, ["Manager", "Admin", "Staff"], true)) {
        $pesanError = "Silakan pilih jabatan yang tersedia!";
    } elseif ($gajiValid === false || $gaji <= 0) {
        $pesanError = "Gaji pokok harus berupa angka lebih dari 0!";
    } elseif ($potonganValid === false || $potongan < 0) {
        $pesanError = "Potongan harus berupa angka dan tidak boleh kurang dari 0!";
    } elseif ($potongan > $gaji + $tunjangan) {
        $pesanError = "Potongan tidak boleh melebihi total gaji!";
    } else {
        $karyawan = new Penggajian(
            $nama,
            $jabatan,
            $gaji,
            $tunjangan,
            $potongan
        );

        $_SESSION['daftar_karyawan'][] = [
            'nama' => $karyawan->getNama(),
            'jabatan' => $karyawan->getJabatan(),
            'gaji' => $gaji,
            'tunjangan' => $tunjangan,
            'potongan' => $potongan,
            'bersih' => $karyawan->hitungGaji()
        ];

        catatAktivitas(
            'Karyawan ' . $nama . ' berhasil ditambahkan sebagai ' . $jabatan . '.'
        );

        header("Location: penggajian.php");
        exit;
    }
}

// 6. FILTER JABATAN MENGGUNAKAN PHP
$filterJabatan = $_GET['jabatan'] ?? '';

if (!in_array($filterJabatan, ['', 'Manager', 'Admin', 'Staff'], true)) {
    $filterJabatan = '';
}

$karyawanTampil = [];

foreach ($_SESSION['daftar_karyawan'] as $index => $data) {
    if ($filterJabatan === '' || $data['jabatan'] === $filterJabatan) {
        $karyawanTampil[$index] = $data;
    }
}

// 7. MENGHITUNG TOTAL GAJI
$totalGaji = 0;
$jumlahJabatan = [];

foreach ($_SESSION['daftar_karyawan'] as $data) {
    $totalGaji += $data['bersih'];
    $jumlahJabatan[$data['jabatan']] =
        ($jumlahJabatan[$data['jabatan']] ?? 0) + 1;
}

// 8. MENYIAPKAN DATA GRAFIK
$namaKaryawan = [];
$gajiKaryawan = [];
$gajiMaksimal = 1;

foreach ($_SESSION['daftar_karyawan'] as $data) {
    $namaKaryawan[] = $data['nama'];
    $gajiKaryawan[] = $data['bersih'];

    if ($data['bersih'] > $gajiMaksimal) {
        $gajiMaksimal = $data['bersih'];
    }
}

// 9. AKTIVITAS TERBARU
$aktivitasTerbaru = array_slice(
    array_reverse($_SESSION['aktivitas']),
    0,
    10
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Penggajian Karyawan</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="penggajian.css?v=2">
</head>

<body>

<div class="container mt-5 p-4 shadow rounded">

    <!-- DASHBOARD -->
    <h1 id="dashboard">Sistem Penggajian Karyawan</h1>
    <p>Selamat Datang di Aplikasi Penggajian Karyawan</p>

    <!-- NAVIGASI -->
    <nav class="menu-navigasi mb-4">
        <a href="#dashboard">Beranda</a>
        <a href="#karyawan">Input Karyawan</a>
        <a href="#penggajian">Daftar Karyawan</a>
        <a href="#total">Total Gaji</a>
    </nav>

    <!-- RINGKASAN DASHBOARD -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5>Jumlah Karyawan</h5>
                <h2><?= count($_SESSION['daftar_karyawan']); ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5>Total Gaji Bersih</h5>
                <h2>Rp <?= number_format($totalGaji, 0, ',', '.'); ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5>Jumlah Jabatan</h5>
                <h2><?= count($jumlahJabatan); ?></h2>
            </div>
        </div>

    </div>

    <!-- GRAFIK PENGGAJIAN -->
    <div class="card shadow-sm p-4 mb-4">
        <h4>Grafik Ringkasan Penggajian</h4>

        <?php if (empty($gajiKaryawan)): ?>
            <p>Belum ada data grafik penggajian.</p>
        <?php else: ?>

            <div class="grafik-container">
                <?php foreach ($namaKaryawan as $i => $nama): ?>

                    <div class="grafik-item">
                        <div class="grafik-label">
                            <?= htmlspecialchars($nama); ?>
                        </div>

                        <div class="grafik-latar">
                            <div
                                class="grafik-batang"
                                style="width: <?= ($gajiKaryawan[$i] / $gajiMaksimal) * 100; ?>%;"
                            ></div>
                        </div>

                        <small>
                            Rp <?= number_format($gajiKaryawan[$i], 0, ',', '.'); ?>
                        </small>
                    </div>

                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </div>

    <!-- AKTIVITAS TERBARU -->
    <div class="activity-card mb-4">
        <h4>Aktivitas Terbaru</h4>

        <?php if (empty($aktivitasTerbaru)): ?>

            <p>Belum ada aktivitas. Silakan tambahkan karyawan baru.</p>

        <?php else: ?>

            <?php foreach ($aktivitasTerbaru as $aktivitas): ?>

                <div class="activity-item">
                    <p>
                        <?= htmlspecialchars($aktivitas['keterangan']); ?>
                    </p>

                    <small>
                        <?= htmlspecialchars($aktivitas['waktu']); ?>
                    </small>
                </div>

            <?php endforeach; ?>

        <?php endif; ?>
    </div>

    <!-- FORM INPUT KARYAWAN -->
    <h2 id="karyawan" class="mb-4">Input Data Karyawan</h2>

    <?php if (!empty($pesanError)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($pesanError); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" class="mt-3">

        <p>Nama Karyawan</p>
        <input
            type="text"
            name="nama"
            class="form-control"
            placeholder="Masukkan nama"
            required
        >

        <p class="mt-3">Jabatan</p>
        <select name="jabatan" class="form-select" required>
            <option value="">Pilih Jabatan</option>
            <option value="Manager">Manager</option>
            <option value="Admin">Admin</option>
            <option value="Staff">Staff</option>
        </select>

        <p class="mt-3">Gaji Pokok</p>
        <input
            type="number"
            name="gaji"
            class="form-control"
            placeholder="Masukkan gaji pokok"
            min="1"
            step="1"
            required
        >

        <p class="mt-3">Potongan</p>
        <input
            type="number"
            name="potongan"
            class="form-control"
            placeholder="Masukkan potongan"
            min="0"
            step="1"
            required
        >

        <button
            type="submit"
            name="hitung"
            class="btn btn-primary w-100 mt-3"
        >
            Hitung Gaji
        </button>

    </form>

    <!-- DAFTAR KARYAWAN -->
    <h2 id="penggajian" class="mt-4 mb-3">Daftar Karyawan</h2>

    <!-- FILTER JABATAN PHP -->
    <form method="GET" action="#penggajian" class="mb-3">
        <label class="mb-2">Filter Jabatan</label>

        <div class="d-flex gap-2">
            <select name="jabatan" class="form-select">
                <option value="" <?= $filterJabatan === '' ? 'selected' : ''; ?>>
                    Semua Jabatan
                </option>

                <option value="Manager" <?= $filterJabatan === 'Manager' ? 'selected' : ''; ?>>
                    Manager
                </option>

                <option value="Admin" <?= $filterJabatan === 'Admin' ? 'selected' : ''; ?>>
                    Admin
                </option>

                <option value="Staff" <?= $filterJabatan === 'Staff' ? 'selected' : ''; ?>>
                    Staff
                </option>
            </select>

            <button type="submit" class="btn btn-primary">
                Filter
            </button>

            <a href="penggajian.php#penggajian" class="btn btn-secondary">
                Reset
            </a>
        </div>
    </form>

    <!-- TABEL KARYAWAN -->
    <div class="table-responsive">

        <table class="table table-bordered table-striped table-hover text-center">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Potongan</th>
                    <th>Gaji Bersih</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($karyawanTampil)): ?>

                    <tr>
                        <td colspan="8">
                            Tidak ada data karyawan.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php $nomor = 1; ?>

                    <?php foreach ($karyawanTampil as $index => $data): ?>

                        <tr>
                            <td><?= $nomor++; ?></td>

                            <td>
                                <?= htmlspecialchars($data['nama']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['jabatan']); ?>
                            </td>

                            <td>
                                Rp <?= number_format($data['gaji'], 0, ',', '.'); ?>
                            </td>

                            <td>
                                Rp <?= number_format($data['tunjangan'], 0, ',', '.'); ?>
                            </td>

                            <td>
                                Rp <?= number_format($data['potongan'], 0, ',', '.'); ?>
                            </td>

                            <td>
                                Rp <?= number_format($data['bersih'], 0, ',', '.'); ?>
                            </td>

                            <td>
                                <form method="POST">
                                    <input
                                        type="hidden"
                                        name="hapus"
                                        value="<?= $index; ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

    <!-- TOTAL GAJI -->
    <h3 id="total" class="mt-4">
        Total Seluruh Gaji Bersih:
        Rp <?= number_format($totalGaji, 0, ',', '.'); ?>
    </h3>

</div>

</body>
</html>
