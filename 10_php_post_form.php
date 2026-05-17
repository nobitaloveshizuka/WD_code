<!DOCTYPE html>
<html>
<body>
    <form method="POST" action="">
        Enter your Name: <input type="text" name="username" required>
        <input type="submit" value="Submit">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = htmlspecialchars($_POST['username']);
        echo "<h3>Hello, " . $name . "! Your data was submitted using POST.</h3>";
    }
    ?>
</body>
</html>
