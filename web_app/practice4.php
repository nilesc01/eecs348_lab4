    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $n = $_POST["number"];

        if (ctype_digit($n) && $n > 0) { // Check if input is a positive integer
            echo "<h3>Table up to $n</h3>";
            echo "<table>";

            echo "<tr><td style='font: size 10pt; font-weight:bold'>*</td>";
            for ($c = 1; $c <= $n; $c++) {
                echo "<td style='font-size:10pt; font-weight:bold'>$c</td>";
            }
            echo "</tr>";

            for ($r = 1; $r <= $n; $r++) {
                echo "<tr>";
                echo "<td style='font-size:10pt; font-weight:bold'>$r</td>"; 
                for ($c = 1; $c <= $n; $c++) {
                    $val = $r * $c;
                    echo "<td style='font-size:10pt'>$val</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        } else {    
            echo "Entry must be a positive integer.";
        }
    }
    ?>