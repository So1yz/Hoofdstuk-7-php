<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>BTW Calculator</title>
</head>
<body>

<form method="post">
    Bedrag exclusief BTW:
    <input type="number" name="bedrag" step="0.01" required>
    <br><br>

    <input type="radio" name="btw" value="0.09" required> Laag, 9%  
    <input type="radio" name="btw" value="0.21"> Hoog, 21%
    <br><br>

    <input type="submit" name="uitrekenen" value="Uitrekenen">
</form>

<?php
if (isset($_POST['uitrekenen'])) {
    $bedrag = $_POST['bedrag'];
    $btw = $_POST['btw'];

    $totaal = $bedrag * (1 + $btw);

    echo "<p>Bedrag inclusief " . ($btw * 100) . "% BTW: € " . number_format($totaal, 2, ',', '.') . "</p>";
}
?>

</body>
</html>
