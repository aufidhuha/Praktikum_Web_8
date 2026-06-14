<?php

function tampil_ganjil(){
    for ($i=0; $i < 10; $i++) { 
        # code...
        if ($i % 2 == 1) {
            # code...
            echo "$i ";
        }
    }
}

echo "Bilangan ganjil dari 1-10 adalah: <br>"; tampil_ganjil();

?>