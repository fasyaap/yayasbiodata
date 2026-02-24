<!DOCTYPE html>
<html>
<head>
<title>Jadwal Pelajaran</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2> Jadwal Pelajaran</h2>

<table>
<tr>
<th>Hari</th>
<?php for($i=1;$i<=10;$i++){ echo "<th>Jam $i</th>"; } ?>
</tr>

<?php
$hari = ["Senin","Selasa","Rabu","Kamis","Jumat"];
foreach($hari as $h){
echo "<tr>";
echo "<td>$h</td>";
for($i=1;$i<=10;$i++){
echo "<td>Mapel</td>";
}
echo "</tr>";
}
?>
</table>

<br>
<a href="index.php" class="btn">Kembali ke Biodata</a>

</body>
</html>