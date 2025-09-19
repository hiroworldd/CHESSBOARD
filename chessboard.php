<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>CHESSBOARD</h1>
    <?php
    echo "<table border='1' width='270px' cellspacing='0' cellpadding='0'>";

    for ($row = 1; $row <= 8; $row++) {
        echo "<tr>";
        for ($col = 1; $col <= 8; $col++) {       
            if (($row + $col) % 2 == 0) {
                $color = "#FFFFFF"; 
            } else {
                $color = "#000000";
            }
            echo "<td style='width:30px; height:30px; background-color: $color;'></td>";
        }
        echo "</tr>";
    }

    echo "</table>";
?>


</body>
</html>