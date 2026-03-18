<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <?php
$username = "root";
$pasword = "";
$conn = new PDO("mysql:host=localhost;dbname=pokemon", $username, $pasword);
$pokemon = $conn->prepare("SELECT * FROM pokemon");
$pokemon->execute();
$bakje_met_pokemon = $pokemon->fetchAll();
?>
<ul>
<?php 
foreach($bakje_met_pokemon as $pokemon) {
    echo "<li>" . $pokemon['name'] . "</li>";
}
?>
</body>
</html>