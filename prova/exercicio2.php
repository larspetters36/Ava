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
        height: 300px;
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

        <form action="exercicio2.php" method="post">
            <label for="valor">Valor da compra:</label>
            <input class="barradasilva" name="valor" id="valor" type="text" />

            <label for="desconto">Desconto:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
            <input class="barradasilva" name="desconto" id="desconto" type="text" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            
            <button type="submit">Calcular</button>
        </form>
    </body>
    <?php
        if($_POST){
            $valor = $_POST['valor'];
            $desconto = $_POST['desconto'];  

            if($valor >= 500){
                if($desconto == 'AMIGAO10'){
                    $valor1 = $valor - (($valor/100)*10);
                    $valortotal = $valor1 - (($valor1/100)*10);
                    $descontoaplicado = $valor - $valortotal;
                    echo "<p class='saldo'>Valor original: $valor </br> Desconto aplicado: $descontoaplicado</br> Valor final: $valortotal</p>";
                }
                else{
                    $valortotal = $valor - (($valor/100)*10);
                    $descontoaplicado = $valor - $valortotal;
                    echo "<p class='saldo'>Valor original: $valor </br> Desconto aplicado: $descontoaplicado</br> Valor final: $valortotal</p>";
                }
            }
            else {
                if($desconto == 'AMIGAO10'){
                    $valortotal = $valor - (($valor/100)*10);
                    $descontoaplicado = $valor - $valortotal;
                    echo "<p class='saldo'>Valor original: $valor </br> Desconto aplicado: $descontoaplicado</br> Valor final: $valortotal</p>";
                }
                else{
                    echo "<p class='saldo'>Valor original: $valor </br> Desconto aplicado: 0</br> Valor final: $valor</p>";
                }
            }
        }

    ?>
    </div>
</div>
</html>