<?php
    $x = 10;
    if ($x>10) {
        echo "x lebih besar dari 10";
    } else {
        echo "x lebih kecil atau sama dengan 10";
    }

    echo "<p>";

    $warna = "blue";
    switch($warna) {
        case "red":
            echo "Warnanya merah";
            break;
        case "blue":
            echo "Warnanya biru";
            break;
        case "green":
            echo "Warnanya hijau";
            break;
        default:
            echo "Warnanya bukan merah atau hijau atau biru";
            break;
    }
?>