<?php
$kleur = "white";

if (isset($_POST['verzend'])) {
    $kleur = $_POST['kleur'];
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Achtergrondkleur kiezen</title>
</head>

<body style="background-color: <?php echo $kleur; ?>;">

<form method="post">
    <input type="radio" name="kleur" value="red" required> Rood<br>
    <input type="radio" name="kleur" value="blue"> Blauw<br>
    <input type="radio" name="kleur" value="green"> Groen<br>
    <input type="radio" name="kleur" value="yellow"> Geel<br><br>

    <input type="submit" name="verzend" value="Kleur instellen">
</form>

</body>
</html>
