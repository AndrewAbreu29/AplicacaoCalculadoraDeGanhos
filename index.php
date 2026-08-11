<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculo de Viagens</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1>Calculo de Viagens</h1>
        </div>
        <div class="row">
            <div class="col-sm-8">
                <h3>Calculo</h3>
                <form action="" method="POST">
                    <div class="form-group">
                        <input class="form-control" type="number" name="kmI" placeholder="Kilometro Inicial" />  
                    </div>
                    <div class="form-group">
                        <input class="form-control" type="number" name="kmF" placeholder="Kimoletro Final" />
                    </div>
                    <div class="form-group">
                        <input class="form-control" type="number" name="ganhou" placeholder="Quanto ganhei hoje" />
                    </div>
                    <input class="btn btn-primary" type="submit" name="calcular" value="Calcular" />
                </form>
            </div>
        </div>
        <?php
        if(isset($_POST['calcular'])){
            require_once("calcular.php");
            require_once("db.connect.php");
        
            //atributos
            $kmI = $_POST["kmI"] ?? 0;
            $kmF = $_POST["kmF"] ?? 0;
            $ganhou = $_POST["ganhou"] ?? 0;
        
            //instanciar
            $uber = new Diaria();
        
            $objDb = new db();
        
            //settar
            $uber->kilometroInicialSet($kmI);
            $uber->kilometroFinalSet($kmF);
            $uber->quantoGanhouSet($ganhou);
        
            //metodo
            $uber->calcular();
        
            //gettar
            $kilometroRodado = $uber->kilometroRodadoGet();
            $reaisPorKilometro = $uber->reaisPorKilometroGet();
        
            //CONEXÃO
            $link = $objDb->connect_mysql();
            $sql = "INSERT INTO tb_uber(kilometroInicial,kilometroFinal,GanhouDiaria,kilometroRodado,reaisPorKilometro) VALUES('$kmI','$kmF','$ganhou','$kilometroRodado','$reaisPorKilometro')";
        
            $conexao = mysqli_query($link,$sql);
        }
        ?>
        <div class="row">
            <div class="col-sm-8">
                <h3>Resultado</h3>
            </div>
            <form>
                <div class="form-group">
                    <input class="form-control" type="text" value="<?php echo $kilometroRodado ?? 0; ?>" placeholder="Kilometro Rodado Hoje" readonly />
                </div>
                <div class="form-group">
                    <input class="form-control" type="text" value="<?php echo $reaisPorKilometro ?? 0; ?>" placeholder="Reais por Kilometro Rodado" readonly />
                </div>
            </form>
        </div>
        <?php
            if($conexao){
                echo '<p style="color:blue;">A inserção da informação no banco de dados foi bem sucedida</p>';
            }else{
                echo '<p style="color:red;">A inserção da informação no banco de dados foi mal sucedida</p>';
            }
        ?>
    </div>
</body>
</html>
