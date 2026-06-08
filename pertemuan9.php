<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 
<form method="POST"> 
    <input type="number" placeholder="Masukkan umur Anda" name="umur" 
required> 
    <button type="submit" name="submit">Cek Status</button> 
</form> 
 
<?php 
if (isset($_POST['submit'])) { 
    $age = (int) $_POST['umur']; 
 
    if ($age <= 13) { 
        echo "<p>Umur Anda $age tahun. Anda Anak-anak.</p>"; 
    } else if ($age <= 17) { 
        echo "<p>Umur Anda $age tahun. Anda Remaja.</p>"; 
    } else if ($age <= 59) { 
        echo "<p>Umur Anda $age tahun. Anda sudah Dewasa.</p>"; 
    }  else { 
        echo "<p>Umur Anda $age tahun. Anda sudah Lansia.</p>"; 
    } 
} 
?>

</body>
</html>