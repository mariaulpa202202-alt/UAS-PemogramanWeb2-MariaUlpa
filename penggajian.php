<?php
session_start();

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

$karyawan = new Penggajian(
    "Maria",
    "Admin",
    3000000,
    500000,
    100000
);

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
}
    if ($nama == "") {
        echo "Nama tidak boleh kosong!";
    } elseif ($gaji <= 0) {
        echo "Gaji pokok harus lebih dari 0!";
    } elseif ($potongan > $gaji + $tunjangan) {
        echo "Potongan tidak boleh melebihi total gaji!";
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

<div class="container mt-5 p-4 bg-white shadow rounded">
    <h1>Sistem Penggajian Karyawan</h1>
    <p>Selamat Datang di Aplikasi Penggajian Karyawan</p>
    <p>UAS Pemrograman Web 2</p>
    <p>Program Studi Sistem Informasi</p>
    <h2>Data Penggajian</h2>
    <h2 class="text-primary mb-4">Input Data Karyawan</h2>

    <form method="POST" action="" class="mt-3">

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

<table class="table table-bordered table-striped table-hover text-center mt-3">
    <thead class="table-primary">

<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Jabatan</th>
    <th>Gaji Pokok</th>
    <th>Tunjangan</th>
    <th>Potongan</th>
    <th>Gaji Bersih</th>
</tr>
    </thead>
<?php
$no = 1;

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
</tr>

<?php } ?>

</table>
<?php
$totalGaji = 0;

foreach ($_SESSION['daftar_karyawan'] as $data) {
    $totalGaji += $data['bersih'];
}
?>

<h3>
    Total Seluruh Gaji Bersih:
    Rp <?= number_format($totalGaji, 0, ',', '.'); ?>
</h3>

    <p>Nama: <?php echo $karyawan->getNama(); ?></p>
    <p>Jabatan: <?php echo $karyawan->getJabatan(); ?></p>
    <p>Gaji Bersih: Rp
    <?php echo number_format($karyawan->hitungGaji(), 0, ',', '.'); ?>
    </p>
</div>

</body>
</html>