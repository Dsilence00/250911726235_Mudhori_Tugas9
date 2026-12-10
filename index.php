<?php
// Memanggil modul header
include 'layout/header.php';

// Inisialisasi variabel data dinamis
$nama_seniman    = "Dian Pramesti";
$judul_karya     = "Ukiran Topeng Panji";
$kategori_karya  = "Seni Kriya Kayu";
$hari_terlambat  = 0;      // Ubah ke 0 untuk menguji kondisi Tepat Waktu (IF False)
$tarif_per_hari  = 20000;  // Biaya perawatan/penyimpanan Rp 20.000 per hari
$total_biaya     = 0;
$status_karya    = "";

// Logika pengondisian (Selection)
if ($hari_terlambat > 0) {
    $total_biaya  = $hari_terlambat * $tarif_per_hari;
    $status_karya = "Terlambat Diambil (" . $hari_terlambat . " hari)";
} else {
    $status_karya = "Diambil Tepat Waktu (Bebas Biaya)";
}
?>

<main>
    <h2>Cek Status Pengambilan Karya Pameran</h2>
    <p>Berikut adalah hasil pengecekan otomatis status pengambilan karya pasca-pameran di Galeri Seni Ruang Ekspresi:</p>

    <table>
        <tr>
            <th>Nama Seniman</th>
            <td><?= $nama_seniman ?></td>
        </tr>
        <tr>
            <th>Judul Karya</th>
            <td><?= $judul_karya ?></td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td><?= $kategori_karya ?></td>
        </tr>
        <tr>
            <th>Status Pengambilan</th>
            <td><strong><?= $status_karya ?></strong></td>
        </tr>
        <tr>
            <th>Total Biaya Penyimpanan</th>
            <td>
                <?php
                if ($total_biaya > 0) {
                    echo "<strong style='color: #D32F2F;'>Rp " . number_format($total_biaya, 0, ',', '.') . "</strong>";
                } else {
                    echo "<strong style='color: #388E3C;'>Rp 0 (Gratis)</strong>";
                }
                ?>
            </td>
        </tr>
    </table>
</main>

<?php
// Memanggil modul footer
include 'layout/footer.php';
?>