<?php
    /*
    Szükséges programok:
    - XAMPP (Apache, MySQL),Git, github repo, VS Code
    Hogyan kell használni:
    - <?php echo "szia"; ?> - kiírja, hogy szia
    - <?php phpinfo(); ?> - kiírja a PHP infótrmációkat
    Változók:
    - $valtozoNev = "érték" (angolul irva);
    - echo $valtozoNev; - kiírja a változó értékét
    */
    $name = "boros";
    $age = 19;
    $city = "Tiszaszentimre";
    var_dump($name);

    echo "<br>";
    echo "Név: " . $name . "<br>  Kor: " . $age . "<br> Város: " . $city;
?>