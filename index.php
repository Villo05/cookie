<?php
    setcookie("user", "Villő", time()+5);
    setcookie("user", "Villő", time()+50);

?>


<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        if (isset($_COOKIE["user"])) {
            echo "Üdvözöllek ".$_COOKIE['user'],"!";
        }
        else{
            "Üdvözöllek vendég!";
        }

        if (isset($_COOKIE["user"])){
            echo "Üdvözöllek ".$_COOKIE['user'],"!";
        }
    ?>
</body>
</html>