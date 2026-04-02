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
   <h1>Calculo de rendimento</h1>

          <form action="exercicio3.php" method="post">

            
            <label for="nivel">Nivel atual:</label>
            <input class="barradasilva" name="nivel" id="nivel" type="text" />

            <label for="xp">XP acumulado:</label>
            <input class="barradasilva" name="xp" id="xp" type="text" size="15" />

            <p class="dificuldade">Dificuldade da missão:</p>
            <input type="radio" id="facil" name="dificuldade" value="ez">
            <label for="facil">Facil</label><br>
            <input type="radio" id="twitch" name="dificuldade" value="maomenos">
            <label for="medio">Medio</label><br>
            <input type="radio" id="dificil" name="dificuldade" value="paia">
            <label for="dificil">Dificil</label><br>
            <button type="submit">Calcular</button>


</form>

</body>

<?php
        if($_POST){
            $nivel = $_POST['nivel'];
            $xp = $_POST['xp'];
            $dificuldade = $_POST['dificuldade'];


             if( $dificuldade == 'ez' ){ 
                 $xpatual = $xp + 100;
                 if( $xpatual >= 1000){
                     $nivelatual = $nivel + 1;
                     $xpatual = $xpatual - 1000;
                     echo "<p class='saldo'>Nivel atual: $nivelatual </br> XP acumulado: $xpatual</p>";
                 }
                 else {
                    echo "<p class='saldo'>Nivel atual: $nivel </br> XP acumulado: $xpatual</p>";
                 }  
              }
              else if( $dificuldade == 'maomenos' ){ 
                 $xpatual = $xp + 150;
                 if( $xpatual >= 1000){
                     $nivelatual = $nivel + 1;
                     $xpatual = $xpatual - 1000;
                     echo "<p class='saldo'>Nivel atual: $nivelatual </br> XP acumulado: $xpatual</p>";
                 }
                 else {
                    echo "<p class='saldo'>Nivel atual: $nivel </br> XP acumulado: $xpatual</p>";
                 }
              }
              else if( $dificuldade == 'paia' ){ 
                 $xpatual = $xp + 200;
                 if( $xpatual >= 1000){
                     $nivelatual = $nivel + 1;
                     $xpatual = $xpatual - 1000;
                     echo "<p class='saldo'>Nivel atual: $nivelatual </br> XP acumulado: $xpatual</p>";
                 }
                 else {
                    echo "<p class='saldo'>Nivel atual: $nivel </br> XP acumulado: $xpatual</p>";
                 }
              }
              else {

              }
        }
    ?>
    </div>
    </div>
</body>
</html>