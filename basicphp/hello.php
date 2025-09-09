<!DOCTYPE html>
<html>
    <head>

    </head>
    <body>
        <?php
            class Mobil {
                public $model;
                public $warna;

                public function __construct($c,$m) {
                    $this->model = $m;
                    $this->warna = $c;
                }

                public function info() {
                    return "Mobilku adalah " . $this->model . " " . $this->warna; 
                }
            }

            // komentar
            /* multi line
                komentar */
            # ini juga komentar
    
            echo "My First PHP Script";
            $x = 15; //global scope
            $y = "John Dave";  //global scope
            echo "<p>$y punya $x kucing";
            
            
            function testscope() {
                $x = 10;
                $y = "X";
                echo "<p>$y punya $x kucing";
            }
            
            testscope();

            echo "Tipe Data:<br>";
            echo "<br>";
            var_dump($x);
            echo "<br>";
            var_dump($y);

            $x = 10.25;
            echo "<br>";
            var_dump($x);

            $x = true;
            echo "<br>";
            var_dump($x);

            $buah = array("Mangga","Pisang","Jambu");
            echo "<br>";
            var_dump($buah);

            $mobilku = new Mobil("Merah","Avanza");
            echo "<br>";
            var_dump($mobilku);

            echo "<br>Info Mobil: " . $mobilku->info();
    ?>

    </body>
</html>
