<?php
$nama_lengkap = "Fasya Anindia Putri";
$nama_panggilan = "Fasya";
$agama = "Islam";
$tempat_lahir = "Semarang";
$tanggal_lahir = 4;
$bulan_lahir = 6;
$tahun_lahir = 2010;
$alamat = "Sendangguwo, Semarang";
$gender = "Perempuan";
$kewarganegaraan = "Indonesia";
$no_wa = "088983336103";
$email = "fasyaanindia4@gmail.com";

$hobi = ["Mendengarkan musik", "Membaca", "Memasak"];
$makanan_fav = ["Udang", "Nasi Goreng", "Mie Ayam"];
$minuman_fav = ["Hot Chocolate", "Matcha", "Avocado Juice"];

$skills = [
    "HTML" => 85,
    "CSS" => 80,
    "PHP" => 75,
    "Public Speaking" => 70
];

$riwayat = [
    ["SD", "MI AL-Hikmah", 2016, 2022],
    ["SMP", "SMPN 02 Semarang", 2022, 2025],
    ["SMK", "SMKN 08 Semarang", 2025, 2028]
];

$tahun_sekarang = date("Y");
$umur = $tahun_sekarang - $tahun_lahir;
$tahun_10 = $tahun_sekarang + 10;
$umur_10 = $umur + 10;
?>

<!DOCTYPE html>
<html>
<head>
<title>Biodata <?php echo $nama_panggilan; ?></title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="foto">
<h2> Biodata Diri</h2>
<img src="foto.jpg" width="200">

<p><b>Nama:</b> <?php echo $nama_lengkap; ?></p>
<p><b>Nama Panggilan:</b> <?php echo $nama_panggilan; ?></p>
<p><b>TTL:</b> <?php echo "$tempat_lahir, $tanggal_lahir-$bulan_lahir-$tahun_lahir"; ?></p>
<p><b>Umur:</b> <?php echo $umur; ?> tahun</p>
<p><b>Agama:</b> <?php echo $agama; ?></p>
<p><b>Alamat:</b> <?php echo $alamat; ?></p>
<p><b>Gender:</b> <?php echo $gender; ?></p>
<p><b>Kewarganegaraan:</b> <?php echo $kewarganegaraan; ?></p>
<p><b>No WA:</b> <?php echo $no_wa; ?></p>
<p><b>Email:</b> <?php echo $email; ?></p>

<h3> Hobi</h3>
<ol>
<?php foreach($hobi as $h){ echo "<li>$h</li>"; } ?>
</ol>

<h3> Skills</h3>
<?php
foreach($skills as $skill => $nilai){
    echo "<p>$skill</p>";
    echo "<progress value='$nilai' max='100'></progress>";
}
?>

<h3> Makanan Favorit</h3>
<ul type="square">
<?php foreach($makanan_fav as $m){ echo "<li>$m</li>"; } ?>
</ul>

<h3> Minuman Favorit</h3>
<ol type="A">
<?php foreach($minuman_fav as $d){ echo "<li>$d</li>"; } ?>
</ol>

<h3> Riwayat Pendidikan</h3>
<table>
<tr>
<th>Tingkat</th>
<th>Nama Sekolah</th>
<th>Tahun Mulai</th>
<th>Tahun Lulus</th>
</tr>

<?php
foreach($riwayat as $r){
echo "<tr>
<td>$r[0]</td>
<td>$r[1]</td>
<td>$r[2]</td>
<td>$r[3]</td>
</tr>";
}
?>
</table>

<h3> Keinginan 10 Tahun Lagi</h3>
<p>
Haloo haii namaku <?php echo $nama_panggilan; ?>, saat ini tahun <?php echo $tahun_sekarang; ?>, 
aku adalah seorang pelajar yang berumur <?php echo $umur; ?> tahun. 
10 tahun kedepan  <?php echo $tahun_10; ?>, di umur <?php echo $umur_10; ?> 
aku adalah seorang wanita sukses secara kecerdasan emosional, mental, serta finansial . aku ingin menjadi pengusaha sukses dan membanggakan orang tua. 
Rencana yang akan aku pilih sebagai jalan untuk mencapainya adalah belajar dengan giat dan mengembangkan skill yang relevan dengan 10 tahun kedepan.
</p>

<h3 class="motto"> Jangan menyerah sebelum mencoba </h3>

<br>
<a href="jadwal.php" class="btn">Lihat Jadwal Pelajaran</a>
<a href="piket.php" class="btn">Lihat Jadwal Piket</a>

</div>

<script>
alert("Selamat datang di biodata <?php echo $nama_panggilan; ?>!");
</script>

</body>
</html>