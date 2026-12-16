<?php
session_start();
session_unset(); // menghapus semua variabel session
session_destroy(); // menghancurkan session

// panggil dulu (start)
//  kosongkan isinya (unset) 
//  hancurkan wadahnya (destroy), baru lempar ke beranda (header).

header("Location: index.php");
exit;
?>