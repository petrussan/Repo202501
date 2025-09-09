<?php

echo "<p>While Loop:</p>";
    $i = 1;
    while ($i<10) {
        echo $i;
        echo "<br>";
        $i++;
    }

echo "<p>Do-While Loop:</p>";
    $i = 1;
    dO {
        echo $i;
        echo "<br>";
        $i++;
    } while ($i<10);

echo "<p>For Loop:</p>";
    for($x=0;$x<10;$x++) {
        echo $x;
        echo "<br>";
    }

echo "<p>Foreach Loop:</p>";
$buah = array("Mangga","Pisang","Jambu");
     foreach ($buah as $x) {
        echo "$x <br>";
     }

?>