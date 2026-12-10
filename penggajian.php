<?php
session_start();
if (isset($_POST['hapus'])) {
    $index = $_POST['hapus'] - 1;

    if (isset($_SESSION['daftar_karyawan'][$index])) {
        array_splice($_SESSION['daftar_karyawan'], $index, 1);
    }

    header("Location: penggajian.php");
    exit;
}
if (!isset($_SESSION['daftar_karyawan'])) {
    $_SESSION['daftar_karyawan'] = [];
}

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

// Proses input dari formulir
if (isset($_POST['hitung'])) {

    $nama = trim($_POST['nama']);
    $jabatan = $_POST['jabatan'];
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
    $gaji = (int) $_POST['gaji'];
    $potongan = (int) $_POST['potongan'];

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
} $pesanError = "";
    if ($nama == "") {
    $pesanError = "Nama tidak boleh kosong!";
} elseif ($gaji <= 0) {
    $pesanError = "Gaji pokok harus lebih dari 0!";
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
    'nama' => $nama,
    'jabatan' => $jabatan,
    'gaji' => $gaji,
    'tunjangan' => $tunjangan,
    'potongan' => $potongan,
    'bersih' => $karyawan->hitungGaji()
];
header("Location: penggajian.php");
exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="penggajian.css">
    </head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penggajian Karyawan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            text-align: center;
            padding: 50px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 600px;
            margin: auto;
        }

        h1 {
            color: #2563eb;
        }
    </style>
</head>
<body class="bg-light">
    <div class="scroll-progress" id="scrollProgress"></div>
<!-- MENU RADIAL -->
<div class="radial-menu">
    <button class="radial-toggle" onclick="toggleMenu()">☰</button>

    <a href="#dashboard" class="radial-item">⌂</a>
    <a href="#karyawan" class="radial-item">☆</a>
    <a href="#penggajian" class="radial-item">▣</a>
    <a href="#total" class="radial-item">♙</a>
</div>

<div id="dashboard" class="container" mt-5 p-4 bg-white shadow rounded">
    <h1>Sistem Penggajian Karyawan</h1>
    <p>Selamat Datang di Aplikasi Penggajian Karyawan</p>
    <p>UAS Pemrograman Web 2</p>
<p>Program Studi Sistem Informasi</p>

<!-- DASHBOARD SUMMARY -->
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
            <h2>Rp <?= number_format(array_sum(array_column($_SESSION['daftar_karyawan'], 'bersih')), 0, ',', '.'); ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <h5>Jumlah Jabatan</h5>
            <h2>3</h2>
        </div>
    </div>

</div>
<!-- GRAFIK PENGGAJIAN -->
<div class="card shadow-sm p-4 mb-4">
    <h4>Grafik Ringkasan Penggajian</h4>
    <canvas id="grafikGaji"></canvas>
</div>

<!-- AKTIVITAS TERBARU -->
<div class="activity-card">
    <h4>Aktivitas Terbaru</h4>

    <?php if (empty($_SESSION['daftar_karyawan'])): ?>
        <p>Belum ada aktivitas.</p>
    <?php else: ?>
        <?php foreach (array_reverse($_SESSION['daftar_karyawan']) as $data): ?>
            <div>
                Karyawan <strong><?= htmlspecialchars($data['nama']); ?></strong>
                telah ditambahkan sebagai <?= htmlspecialchars($data['jabatan']); ?>.
            </p>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<h2>Data Penggajian</h2>
    <h2 class="text-primary mb-4">Input Data Karyawan</h2>
<?php if (!empty($pesanError)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($pesanError); ?>
    </div>
<?php endif; ?>
    <form id="karyawan" method="POST" action="" class="mt-3">

        <p>Nama Karyawan</p>
        <input type="text" name="nama" placeholder="Masukkan nama" required>

        <p>Jabatan</p>
        <select name="jabatan" class="form-select" required>
            <option value="">Pilih Jabatan</option>
            <option value="Manager">Manager</option>
            <option value="Admin">Admin</option>
            <option value="Staff">Staff</option>
        </select>

        <p>Gaji Pokok</p>
        <input type="number" name="gaji" class="form-control" placeholder="Masukkan gaji pokok" min="1" required>

        <p>Potongan</p>
        <input type="number" name="potongan" class="form-control" placeholder="Masukkan potongan" min="0" required>

        <br><br>
        <button type="submit" name="hitung" class="btn btn-primary w-100 mt-3">
            Hitung Gaji</button>

    </form>
    <h2 class="text-primary mt-4 mb3">Daftar Karyawan</h2>

<table id="penggajian" class="table table-bordered table-striped 
table-hover text-center">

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
<?php
$no = 1;

if (empty($_SESSION['daftar_karyawan'])) {
?>
    <tr>
        <td colspan="7" class="text-center">
            Belum ada data karyawan.
        </td>
    </tr>
<?php
} else {
    foreach ($_SESSION['daftar_karyawan'] as $data) {
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= htmlspecialchars($data['nama']); ?></td>
    <td><?= htmlspecialchars($data['jabatan']); ?></td>
    <td>Rp <?= number_format($data['gaji'], 0, ',', '.'); ?></td>
    <td>Rp <?= number_format($data['tunjangan'], 0, ',', '.'); ?></td>
    <td>Rp <?= number_format($data['potongan'], 0, ',', '.'); ?></td>
    <td>Rp <?= number_format($data['bersih'], 0, ',', '.'); ?></td>
    <td>
    <form method="POST">
        <input type="hidden" name="hapus" value="<?= $no - 1; ?>">
        <button type="submit" class="btn btn-danger btn-sm"
    onclick="return confirm('Yakin ingin menghapus data karyawan ini?')">
    Hapus
</button>
    </form>
</td>
</tr>

<?php
    }
}
?>
</table>
<?php
$totalGaji = 0;

foreach ($_SESSION['daftar_karyawan'] as $data) {
    $totalGaji += $data['bersih'];
}
?>

<h3 id ="total">
    Total Seluruh Gaji Bersih:
    Rp <?= number_format($totalGaji, 0, ',', '.'); ?>
</h3>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const namaKaryawan = <?= json_encode(array_column($_SESSION['daftar_karyawan'], 'nama')); ?>;
const gajiKaryawan = <?= json_encode(array_column($_SESSION['daftar_karyawan'], 'bersih')); ?>;

new Chart(document.getElementById('grafikGaji'), {
    type: 'bar',
    data: {
        labels: namaKaryawan,
        datasets: [{
            label: 'Gaji Bersih',
            data: gajiKaryawan
        }]
    },
    options: {
        responsive: true
    }
});
</script>
<script src="penggajian.js"></script>
</body>
</html>