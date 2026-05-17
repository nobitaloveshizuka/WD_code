<!DOCTYPE html>
<html>
<body>
    <?php
    $str = "Programming in PHP";
    echo "<b>Original String:</b> " . $str . "<br>";
    echo "<b>Length:</b> " . strlen($str) . "<br>";
    echo "<b>Reverse:</b> " . strrev($str) . "<br>";
    echo "<b>Uppercase:</b> " . strtoupper($str) . "<br>";
    echo "<b>Substring (first 11 chars):</b> " . substr($str, 0, 11) . "<br>";
    ?>
</body>
</html>
