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
    //Konstans
    define("PI", 3.14);
    echo "<br> A pi értéke: " . PI;

    //Adat típusok: string, int, float, boolean, array, object, null
    $message = "1";
    echo "<br>";
    echo "Kiír", $message, "értéket.","<br>\n";
    echo "Kiír $message értéket. <br>\n";
    echo "Kiír {$message}darab értéke <br>\n";
    
    /*
    git parancsok:
    -git init:Helyi repo létrehozása
    -git add . :minden fájl hozzáadása a stage-hez
    -git commit -m "üzenet": verzió mentése/követése
    -git branch -M main:branch átnevezése main-re
    -git remote add origin <url>:távoli repo hozzáadása
    -git push -u origin main:push a main branchre
    */
?>