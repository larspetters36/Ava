<!DOCTYPE html>
<html lang="pt-br">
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
   <h1>Calculo de rendimento</h1>

          <form action="exercicio4.php" method="post">

            <p class="plataforma">Plataforma:</p>
            <input type="radio" id="yt" name="plataforma" value="yt">
            <label for="yt">Youtube</label><br>
            <input type="radio" id="twitch" name="plataforma" value="twitch">
            <label for="twitch">Twitch</label><br>

            <label for="Donate">Donates:</label>
            <input class="barradasilva" name="donate" id="donate" type="text" />

            <label for="subs">Subs:</label>
            <input class="barradasilva" name="subs" id="subs" type="text" size="25" />
            <button type="submit">Calcular</button>
</form>

</body>

<?php
        if($_POST){
            $donate = $_POST['donate'];
            $subs = $_POST['subs'];
            $plataforma = $_POST['plataforma'];


             if( $plataforma == 'twitch' ){ 
                $subss = $subs * 10;
                 $substwitch = $subss / 2;
                 $valortotal = $substwitch + $donate;
              }
              else if($plataforma == 'yt') {
                $subss = $subs * 9;
                  $subsyt = ($subss / 100)*70;
                  $valortotal = $subsyt + $donate;
              }
              else {

              }

            echo "<p class='saldo'>Seu rendimento: $valortotal</p>";
            if($valortotal < 100) { 
            echo '<p class="saldo">Saldo insuficiente para saque mínimo</p>';

            }
            else {}
        }
    ?>
    </div>
    </div>
</html>