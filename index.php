<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Ristorante Digitale</title>
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $piatto = $_POST["piatto"];
    $allergie = isset($_POST["allergie"]) ? $_POST["allergie"] : [];

    echo "<h1>Scheda ordine</h1>";

    if ($nome) {
        echo "Ciao $nome, benvenuto<br>";
    } else {
        echo "Benvenuto, ospite<br>";
    }

    if ($piatto) {
        echo "Hai scelto il piatto: $piatto.<br>";
    } else {
        echo "Non hai scelto un piatto, ti sorprenderemo noi<br>";
    }

    if ($allergie) {
        echo "Allergie indicate: " . implode(", ", $allergie) . "<br>";
    } else {
        echo "Nessuna allergia segnalata.<br>";
    }

    echo "Curiosità: la tua richiesta arriva da " . $_SERVER["REMOTE_ADDR"];
} 
else {
    ?>
    <h1>Benvenuto</h1>
    <form method="post">
        Nome: <input type="text" name="nome">
        <br>
        <br>
        Piatto preferito: <input type="text" name="piatto">
        <br>
        <br>
        Allergie:
        <br>
        <input type="checkbox" name="allergie[]" value="Glutine"> Glutine<br>
        <input type="checkbox" name="allergie[]" value="Lattosio"> Lattosio<br>
        <input type="checkbox" name="allergie[]" value="Frutta secca"> Frutta secca<br>
        <input type="checkbox" name="allergie[]" value="Crostacei"> Crostacei<br><br>
        <button type="submit">Invia</button>
    </form>
    <?php
}
?>