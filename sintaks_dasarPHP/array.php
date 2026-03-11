<?php
function cetak($arr) {
    for ($x = 0; $x < count($arr); $x++) {
        echo "Nama:  $arr[$x] \n";

    }
}

$nama = array("revan", "ucok", "baba" );
cetak($nama);

echo "setelah di update \n";
$nama[2] = "haikal";
cetak($nama);

?>