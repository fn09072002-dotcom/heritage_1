<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle commande</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="../index.php" method="post">
        <h1>Passer une commande</h1>
        <fieldset>
            <legend>Article 1</legend>
            <label for="prix1">Prix unitaire</label>
            <input type="number" step="0.01" id="prix1" name="panier[0][prix]" required>

            <label for="quantite1">Quantité</label>
            <input type="number" id="quantite1" name="panier[0][quantite]" value="1" required>
        </fieldset>

        <fieldset>
            <legend>Article 2</legend>
            <label for="prix2">Prix unitaire</label>
            <input type="number" step="0.01" id="prix2" name="panier[1][prix]">

            <label for="quantite2">Quantité</label>
            <input type="number" id="quantite2" name="panier[1][quantite]" value="1">
        </fieldset>

        <label for="codePromo">Code promo</label>
        <input type="text" id="codePromo" name="codePromo">

        <button type="submit">Payer</button>
    </form>
</body>
</html>
