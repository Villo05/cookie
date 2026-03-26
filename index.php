<?php
    //kezdő érték
    if (!isset($_COOKIE["visits"])) {
        $visits = 1;
    }
    //mikor növelem
    else{
        $visits = $_COOKIE['visits'] + 1;
    }

    setcookie("user", "Villő", time()+5);
    setcookie("visits", $visits, time()+35);

?>


<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie</title>
</head>
<body>
    <?php
        if (isset($_COOKIE["user"])) {
            echo "Üdvözöllek ".$_COOKIE['user'],"!";
        }
        else{
            echo "Üdvözöllek vendég!";
        }

         echo "<br>Látogatás ".$visits, "!";

        
    ?>
</body>
</html>