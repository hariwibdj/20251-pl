<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="post" action="">
        <label for="number">Enter a number:</label>
        <input type="number" id="number" name="number" required>
        <input type="submit" value="Submit" name="proses">
</body>

</html>

<?php
if (isset($_POST['proses'])) {
    for ($i = 1; $i <= $_POST['number']; $i++) {
        echo "<br> Ini adalah perulangan ke-$i";
    }
}
?>