<!DOCTYPE html>
<html>
<head>
    <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>
    <h1>Test Penyisipan PHP Pada HTML</h1>
Kapal Asing, Silahkan identifikasikan diri Anda!<br>
<?php
//Berikut ini adalah inisiasi beberapa variabel
$namad = "Bejo";
$namat = "Noto";
$namab = "Negoro";
?>
<p>
<b>Ini adalah kapal Federasi Planet USS Enterprise.</br>
<?php
    print "Saya $namad,$namat,$namab,kapten kapal.</b>";
echo "<br>";
echo "Saya", $namad,$namat,$namab;
?>

<h3>Nama : Dimas Arya Pratama   NIM : A12.2024.07180
</body>
</html>