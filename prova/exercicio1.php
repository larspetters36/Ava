<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    body {
        background: #ffff;
        font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    }

    .centralizar {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .conteudo {
        background: #303030;
        height: 400px;
        max-width: 300px;
        display: flex;
        flex-direction: column;
        border-radius: 10px;
        color: #f6d6bc;
        padding: 20px;
        font-weight: bold;
        font-size: 20px;
    }

    h1 {
        color: #5d87b1;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 25px;
    }

    .plataforma {
        padding: none;
    }

    .saldo {
        font-size: 15px;
        color: #ffff;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .barradasilva {
        background-color: #303030;
        border-bottom: 5px solid #5d87b1;
        color: #ffff;
    }

    button {
        background-color: #5d87b1;
        border-radius: 10px;
        border: none;
        color: #ffff;
        height: 30px;
        width: 100px;
    }
</style>

<body>
    <div class="centralizar">
        <div class="conteudo">
            <h1>Calculo de frete</h1>
            <form action="exercicio1.php" method="post">

                <p class="tipo">Tipo de envio</p>
                <input type="radio" id="expresso" name="envio" value="normal">
                <label for="normal">Normal</label><br>
                <input type="radio" id="expresso" name="envio" value="expresso">
                <label for="expresso">Expresso</label><br>

                <label for="distancia">Distancia(km):</label>
                <input class="barradasilva" name="distancia" id="distancia" type="text" size="18" />

                <label for="peso">Peso(kg):</label>
                <input class="barradasilva" name="peso" id="peso" type="text" size="25" />
                <button type="submit">Calcular</button>
            </form>

</body>
<?php
if ($_POST) {
    $distancia = $_POST['distancia'];
    $peso = $_POST['peso'];
    $envio = $_POST['envio'];

    if ($peso <= 20) {
        if ($envio == 'normal') {
            $valortotal = ($distancia * 0.50) + 10;
            echo "<p class='saldo'>Valor de frete: R$$valortotal</p>";
        } else if ($envio == 'expresso') {
            $adicao = ($distancia * 0.50) + 10;
            $valortotal = $adicao + (($adicao / 100) * 20);
            echo "<p class='saldo'>Valor de frete: R$$valortotal</p>";
        } else {

        }
    } else {
        if ($peso >= 20) {
            if ($envio == 'normal') {
                $valortotal = ($distancia * 0.50) + 40;
                echo "<p class='saldo'>Valor de frete: R$$valortotal</p>";
            } else if ($envio == 'expresso') {
                $adicao = ($distancia * 0.50) + 40;
                $valortotal = $adicao + (($adicao / 100) * 20);
                echo "<p class='saldo'>Valor de frete: R$$valortotal</p>";
            }
        }

    }
}
?>
</div>
</div>

</html>