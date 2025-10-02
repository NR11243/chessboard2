<!DOCTYPE html>
<html>
<head>
    <title>Chess Board</title>
</head>
<body>
    <b>Chess Board</b><br><br>

    <table width="270px" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
        <?php
            $cellSize = 30;
            $rows = 9; 
            $cols = 9; 

            for ($i = 0; $i < $rows; $i++) {
                echo "<tr>";
                for ($j = 0; $j < $cols; $j++) {
                    s
                    if (($i + $j) % 2 == 0) {
                        $color = "#FFFFFF";
                    } else {
                        $color = "#000000";
                    }
                    echo "<td bgcolor='$color' width='{$cellSize}px' height='{$cellSize}px'></td>";
                }
                echo "</tr>";
            }
        ?>
    </table>
</body>
</html>
