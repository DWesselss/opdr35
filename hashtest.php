<?php
$wachtwoord = "geheim123";

$hash = password_hash($wachtwoord, PASSWORD_DEFAULT);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Password Hash Test</title>
</head>
<body>
    <h1>Password hash testen</h1>

    <p><strong>Normaal wachtwoord:</strong> <?php echo $wachtwoord; ?></p>
    <p><strong>Hash:</strong> <?php echo $hash; ?></p>

    <h2>Uitleg</h2>
    <p>
        De hash ziet er elke keer anders uit omdat PHP automatisch een random salt gebruikt.
        Dit is goed, want daardoor zijn wachtwoorden veel moeilijker te kraken.
        Een hash is geen gewone tekst en je kunt het wachtwoord er niet zomaar uit teruglezen.
    </p>
</body>
</html>