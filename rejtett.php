<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $szamol  = 0;
            if (isset($_POST["szamol"])) {
                $szamol = $_POST["szamol"];
            }
            $szamol++;
            echo $szamol;

    
    ?>
    <form action="rejtett.php" method="post">
        <input type="text" name="szamol" value="<?php echo $szamol ?>">
        <input type="submit" value="Növel">
    </form> 
</body>
</html>