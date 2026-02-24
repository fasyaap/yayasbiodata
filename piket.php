<?php
$nama_kamu = "Fasya";
?>

<!DOCTYPE html>
<html>
<head>
<title>Jadwal Piket</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2> Jadwal Piket</h2>

<table>
<tr>
<th>Hari</th>
<th>Nama</th>
</tr>

<?php
$data = [
["Senin","Fasya"],
["Selasa","Aisyah"],
["Rabu","Nabila"],
["Kamis","Salsa"],
["Jumat","Rani"]
];

foreach($data as $d){
$highlight = ($d[1] == $nama_kamu) ? "class='highlight'" : "";
echo "<tr>
<td>$d[0]</td>
<td $highlight>$d[1]</td>
</tr>";
}
?>

</table>

<br>
<a href="index.php" class="btn">Kembali ke Biodata</a>

</body>
</html>