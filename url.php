<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $szamol  = 0;
        if (isset($_GET["szamol"])) {
            $szamol = $_GET["szamol"];
        }
        //echo $szamol;
        $szamol++;
    ?>
    <a href="url.php?szamol=<?php echo $szamol ?>">Növel</a>
</body>
</html>