<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Rekenmachine</title>
</head>
<body>

<form method="post">
    <input type="number" name="getal1" step="any" required>
    <input type="number" name="getal2" step="any" required>
    <br><br>

    <input type="radio" name="bewerking" value="plus" required> Optellen  
    <input type="radio" name="bewerking" value="min"> Aftrekken  
    <input type="radio" name="bewerking" value="keer"> Vermenigvuldigen  
    <input type="radio" name="bewerking" value="delen"> Delen  
    <br><br>

    <input type="submit" name="bereken" value="Bereken">
</form>

<?php
if (isset($_POST['bereken'])) {
    $a = $_POST['getal1'];
    $b = $_POST['getal2'];
    $bewerking = $_POST['bewerking'];

    switch ($bewerking) {
        case 'plus':
            $resultaat = $a + $b;
            break;
        case 'min':
            $resultaat = $a - $b;
            break;
        case 'keer':
            $resultaat = $a * $b;
            break;
        case 'delen':
            if ($b == 0) {
                $resultaat = "Delen door nul? Nee joh.";
            } else {
                $resultaat = $a / $b;
            }
            break;
    }

    echo "<p>Uitkomst: <strong>$resultaat</strong></p>";
}
?>

</body>
</html>
