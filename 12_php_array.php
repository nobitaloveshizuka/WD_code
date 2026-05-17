<!DOCTYPE html>
<html>
<body>
    <?php
    $technologies = array("HTML", "CSS", "JavaScript", "PHP", "MySQL");
    echo "<h3>Web Technologies:</h3>";
    echo "<ul>";
    foreach ($technologies as $tech) {
        echo "<li>" . $tech . "</li>";
    }
    echo "</ul>";
    ?>
</body>
</html>
