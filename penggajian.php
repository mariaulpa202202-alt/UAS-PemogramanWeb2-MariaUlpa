
<?php
// 1. PENGATURAN SESSION DAN WAKTU

date_default_timezone_set('Asia/Jakarta');
session_start();

// Menyiapkan session data karyawan
if (!isset($_SESSION['daftar_karyawan'])) {
    $_SESSION['daftar_karyawan'] = [];
}

// Menyiapkan session aktivitas
if (!isset($_SESSION['aktivitas'])) {
    $_SESSION['aktivitas'] = [];
}

// 2. FUNGSI MENCATAT AKTIVITAS

function catatAktivitas($keterangan) {
    $_SESSION['aktivitas'][] = [
        'keterangan' => $keterangan,
        'waktu' => date('d-m-Y H:i')
    ];

    // Membatasi riwayat maksimal 100 aktivitas
    if (count($_SESSION['aktivitas']) > 100) {
        array_shift($_SESSION['aktivitas']);
    }
}

// 3. PROSES HAPUS DATA KARYAWAN

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {

    $index = filter_var($_POST['hapus'], FILTER_VALIDATE_INT);

    if (
        $index !== false &&
        isset($_SESSION['daftar_karyawan'][$index])
    ) {
        $namaHapus = $_SESSION['daftar_karyawan'][$index]['nama'];

        catatAktivitas(
            'Karyawan ' . $namaHapus . ' telah dihapus.'
        );

        array_splice($_SESSION['daftar_karyawan'], $index, 1);
    }

    header("Location: penggajian.php");
    exit;
}

// 4. CLASS PENGGAJIAN

class Penggajian {

    // Property
    private $nama;
    private $jabatan;
    private $gajiPokok;
    private $tunjangan;
    private $potongan;

    // Constructor
    public function __construct($nama, $jabatan, $gaji, $tunjangan, $potongan) {
        $this->nama = $nama;
        $this->jabatan = $jabatan;
        $this->gajiPokok = $gaji;
        $this->tunjangan = $tunjangan;
        $this->potongan = $potongan;
    }

    // Method menghitung gaji bersih
    public function hitungGaji() {
        return $this->gajiPokok + $this->tunjangan - $this->potongan;
    }

    // Method mengambil nama
    public function getNama() {
        return $this->nama;
    }

    // Method mengambil jabatan
    public function getJabatan() {
        return $this->jabatan;
    }
}

// 5. PROSES INPUT DATA KARYAWAN

$pesanError = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hitung'])) {

    $nama = trim($_POST['nama'] ?? '');
    $jabatan = $_POST['jabatan'] ?? '';

    $gajiInput = $_POST['gaji'] ?? '';
    $potonganInput = $_POST['potongan'] ?? '';

    // Validasi format angka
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

    // Validasi data karyawan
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

        // Membuat objek karyawan
        $karyawan = new Penggajian(
            $nama,
            $jabatan,
            $gaji,
            $tunjangan,
            $potongan
        );

        // Menyimpan data karyawan
        $_SESSION['daftar_karyawan'][] = [
            'nama' => $karyawan->getNama(),
            'jabatan' => $karyawan->getJabatan(),
            'gaji' => $gaji,
            'tunjangan' => $tunjangan,
            'potongan' => $potongan,
            'bersih' => $karyawan->hitungGaji()
        ];

        // Mencatat aktivitas penambahan
        catatAktivitas(
            'Karyawan ' . $nama . ' berhasil ditambahkan sebagai ' . $jabatan . '.'
        );

        header("Location: penggajian.php");
        exit;
    }
}

// 6. MENGHITUNG TOTAL GAJI BERSIH

$totalGaji = 0;

foreach ($_SESSION['daftar_karyawan'] as $data) {
    $totalGaji += $data['bersih'];
}

// 7. MENYIAPKAN DATA GRAFIK

$namaKaryawan = array_column($_SESSION['daftar_karyawan'], 'nama');
$gajiKaryawan = array_column($_SESSION['daftar_karyawan'], 'bersih');

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Penggajian Karyawan</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- CSS Utama -->
    <link rel="stylesheet" href="penggajian.css">

    <style>
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
    </style>

</head>

<body>

    <!-- 8. SCROLL PROGRESS -->

    <div class="scroll-progress" id="scrollProgress"></div>

    <!-- 9. MENU RADIAL -->

    <div class="radial-menu">

        <button
            type="button"
            class="radial-toggle"
            onclick="toggleMenu()"
            aria-label="Buka menu navigasi"
        >
            ☰
        </button>

        <a
            href="#dashboard"
            class="radial-item active"
            onclick="pilihMenu(this)"
        >
            <span>⌂</span>
            <span class="menu-label">Beranda</span>
        </a>

        <a
            href="#karyawan"
            class="radial-item"
            onclick="pilihMenu(this)"
        >
            <span>☆</span>
            <span class="menu-label">Karyawan</span>
        </a>

        <a
            href="#penggajian"
            class="radial-item"
            onclick="pilihMenu(this)"
        >
            <span>▣</span>
            <span class="menu-label">Penggajian</span>
        </a>

        <a
            href="#total"
            class="radial-item"
            onclick="pilihMenu(this)"
        >
            <span>♙</span>
            <span class="menu-label">Total Gaji</span>
        </a>

    </div>

    <!-- 10. DASHBOARD UTAMA -->

    <div id="dashboard" class="container mt-5 p-4 shadow rounded">

        <h1>Sistem Penggajian Karyawan</h1>

        <p>Selamat Datang di Aplikasi Penggajian Karyawan</p>

        <!-- 11. RINGKASAN DASHBOARD -->

        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h5>Jumlah Karyawan</h5>
                    <h2>
                        <?= count($_SESSION['daftar_karyawan']); ?>
                    </h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h5>Total Gaji Bersih</h5>
                    <h2>
                        Rp <?= number_format($totalGaji, 0, ',', '.'); ?>
                    </h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h5>Jumlah Jabatan</h5>
                    <h2>3</h2>
                </div>
            </div>

        </div>

        <!-- 12. GRAFIK PENGGAJIAN -->

        <div class="card shadow-sm p-4 mb-4">

            <h4>Grafik Ringkasan Penggajian</h4>

            <canvas id="grafikGaji"></canvas>

        </div>

        <!-- 13. AKTIVITAS TERBARU -->

        <div class="activity-card">

            <h4>Aktivitas Terbaru</h4>

            <?php if (empty($_SESSION['aktivitas'])): ?>

                <p style="color: #51213e !important;">
                    Belum ada aktivitas. Silakan tambahkan karyawan baru.
                </p>

            <?php else: ?>

                <?php
                $aktivitasTerbaru = array_slice(
                    array_reverse($_SESSION['aktivitas']),
                    0,
                    10
                );
                ?>

                <?php foreach ($aktivitasTerbaru as $aktivitas): ?>

                    <div class="activity-item">

                        <p style="color: #51213e !important; margin-bottom: 5px;">
                            <?= htmlspecialchars($aktivitas['keterangan']); ?>
                        </p>

                        <small style="color: #888 !important;">
                            <?= htmlspecialchars($aktivitas['waktu']); ?>
                        </small>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <!-- 14. FORM INPUT KARYAWAN -->

        <h2 class="mb-4">Input Data Karyawan</h2>

        <?php if (!empty($pesanError)): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($pesanError); ?>
            </div>

        <?php endif; ?>

        <form
            id="karyawan"
            method="POST"
            action=""
            class="mt-3"
        >

            <p>Nama Karyawan</p>

            <input
                type="text"
                name="nama"
                class="form-control"
                placeholder="Masukkan nama"
                required
            >

            <p class="mt-3">Jabatan</p>

            <select
                name="jabatan"
                class="form-select"
                required
            >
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

            <br>

            <button
                type="submit"
                name="hitung"
                class="btn btn-primary w-100 mt-3"
            >
                Hitung Gaji
            </button>

        </form>

        <!-- 15. DAFTAR KARYAWAN -->

        <h2 class="mt-4 mb-3">Daftar Karyawan</h2>

        <!-- Filter Jabatan -->

        <select
            id="filterJabatan"
            class="form-select mb-3"
            onchange="terapkanFilterJabatan()"
        >
            <option value="">Semua Jabatan</option>
            <option value="Manager">Manager</option>
            <option value="Admin">Admin</option>
            <option value="Staff">Staff</option>
        </select>

        <!-- 16. TABEL KARYAWAN -->

        <div class="table-responsive">

            <table
                id="penggajian"
                class="table table-bordered table-striped table-hover text-center"
            >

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

                    <?php if (empty($_SESSION['daftar_karyawan'])): ?>

                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data karyawan.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($_SESSION['daftar_karyawan'] as $index => $data): ?>

                            <tr>

                                <td>
                                    <?= $index + 1; ?>
                                </td>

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
                                            onclick="return confirm('Yakin ingin menghapus data karyawan ini?')"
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

        <!-- 17. TOTAL GAJI BERSIH -->

        <h3 id="total" class="mt-4">

            Total Seluruh Gaji Bersih:

            Rp <?= number_format($totalGaji, 0, ',', '.'); ?>

        </h3>

    </div>

    <!-- 18. CHART JS -->

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const namaKaryawan = <?= json_encode($namaKaryawan); ?>;
        const gajiKaryawan = <?= json_encode($gajiKaryawan); ?>;

        const elemenGrafik = document.getElementById('grafikGaji');

        if (elemenGrafik) {
            new Chart(elemenGrafik, {
                type: 'bar',

                data: {
                    labels: namaKaryawan,

                    datasets: [{
                        label: 'Gaji Bersih',
                        data: gajiKaryawan
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: true
                }
            });
        }
    </script>

    <!-- 19. JAVASCRIPT UTAMA -->

    <script src="penggajian.js?v=3"></script>

</body>
</html>
