<?php
    // --- DATI CLIENTE ---
    $nome = isset($_POST['nome']) ? $_POST['nome'] : '';
    $piatto = isset($_POST['piatto']) ? $_POST['piatto'] : '';
    $allergie = isset($_POST['allergie']) ? $_POST['allergie'] : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ristorante Annese</title>
</head>
<body>
    <form method="post">
        <label for="nome">Nome cliente:</label>
        <input type="text" id="nome" name="nome" value="<?php echo $nome?>"><br><br>
        
        <label for="piatto">Piatto preferito:</label>
        <input type="text" id="piatto" name="piatto" value="<?php echo $piatto?>"><br><br>

        <p>Allergie alimentari:</p>
        <input type="checkbox" name="allergie[]" value="Glutine">
        <label for="allergie">Glutine</label><br>

        <input type="checkbox" name="allergie[]" value="Lattosio">
        <label for="allergie">Lattosio</label><br>

        <input type="checkbox" name="allergie[]" value="Frutta secca">
        <label for="allergie">Frutta secca</label><br>

        <input type="checkbox" name="allergie[]" value="Crostacei">
        <label for="allergie">Crostacei</label><br><br>

        <input type="submit" value="Invia">
    </form>

    <div>
        <?php
            if($_SERVER['REQUEST_METHOD'] == "POST"){
                if(!empty($nome)){
                    echo "Ciao $nome, benvenuto nel nostro ristorante!<br>";
                } else {
                    echo "Ciao A FANTASTICO, benvenuto nel nostro ristorante!<br>";
                }
                if(!empty($piatto)){
                    echo "Anvedi, hai scelto di assaggiare: $piatto.<br>";
                } else {
                    echo "Non hai indicato un piatto: ti piacciono le sorprese? Ti portiamo una brasiliana nel piatto allora.<br>";
                }
                if(!empty($allergie)){
                    echo "Ci hai segnalato le seguenti allergie: ";
                    foreach($allergie as $allergia){
                        echo "- $allergia ";
                    }
                } else {
                    echo "Nessuna allergia segnalata, ottimo!<br>";
                }

                $ip = $_SERVER['REMOTE_ADDR'];
                echo "<br>Piccola chicca dalla nostra cucina digitale: la tua richiesta arriva dall'indirizzo <b>$ip</b>!";
            }
        ?>
    </div>
</body>
</html>