<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Korting Calculator</title>
</head>
<body>
    <h2>Korting Calculator</h2>
    <form method="post" action="">
        <label for="bedrag">Geldbedrag (€):</label><br>
        <input type="number" step="0.01" name="bedrag" id="bedrag" required><br><br>

        <label for="korting">Kortingspercentage (%):</label><br>
        <input type="number" step="0.01" name="korting" id="korting" required><br><br>

        <button type="submit" name="bereken">Bereken</button>
    </form>

    <?php
    if(isset($_POST['bereken'])){
        $bedrag = floatval($_POST['bedrag']);
        $korting = floatval($_POST['korting']);

        $bedrag_na_korting = $bedrag - ($bedrag * $korting / 100);

        echo "<h3>Bedrag inclusief korting: €" . number_format($bedrag_na_korting, 2) . "</h3>";
    }
    ?>
</body>
</html>
