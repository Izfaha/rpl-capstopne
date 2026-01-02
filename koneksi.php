<?php
date_default_timezone_set('Asia/Jakarta');

$servername = "sql104.infinityfree.com"; // ini harus pake nama service di docker compose nya
$username = "if0_40807533";
$password = "izfaKancil2026";
$db = "if0_40807533_web_journal"; // harus inisialisasi db di docker compose nya 

$conn = new mysqli($servername,$username,$password,$db);

if($conn->connect_error){
    die("[ERR] connection failed : ".$conn->connect_error);
} // echo "connection successfully<hr>";
?>