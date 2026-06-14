<?php

function ganjil() {
    $val = 0;
    for ($i=10; $i < 123456; $i++) { 
        # code...
        if ($i % 2 != 0) {
            # code...
            $val++;
            // echo "$i adalah bilangan ganjil <br>";
        }
    }
    echo "<br>Jumlah bilangan ganjil adalah : $val <br>";
}

echo "Program bilangan ganjil : <br>";
ganjil();