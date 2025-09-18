<?php
require("Conexao.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nome = $_POST["nome"];
    $ticker = $_POST["ticker"];
    $valor = $_POST["valor"];
    $quantidade = $_POST["quantidade"];
    $data = $_POST["data"];

    if(empty($nome) || !isset($nome)){
        echo "O campo nome está vazio";
    }else if(empty($ticker) || !isset($ticker)){
        echo "O campo ticker está vazio";
    }else if(empty($valor) || !isset($valor)){
        echo "O campo valor está vazio";
    }else if(empty($quantidade) || !isset($quantidade)){
        echo "O campo quantidade está vazio";
    }else if(empty($data) || !isset($data)){
        echo "O campo data está vazio";
    }else{
        $conexao = new Conexao("localhost", "3306", "roteiro1", "root", "");

            if($conexao->conectar()){

                $queryInsert = "INSERT INTO `fundos`(id, nome, ticker, valor, quantidade, data) 
                VALUES(null,'$nome', $ticker, $valor, $quantidade, '$data')";

                $conexao->executar($queryInsert);
                header("location: index.php");

            }
        }

    }
?>
    
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banco de dados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container-md">
        <form action="Cadastro.php" method="post">
            <h1 class="text-center p-5">Formulário</h1>
            <div class="row">
                <div class="mb-4 col-8">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" class="form-control" name="nome" placeholder="Nome">
                </div>
                <div class="mb-4 col-4">
                    <label for="data" class="form-label">Data</label>
                    <input type="date" class="form-control" name="data" placeholder="data">
                    
                </div>
                <div class="mb-4 col-6">
                    <label for="valor" class="form-label">Valor</label>
                    <input type="number" class="form-control" name="valor" placeholder="Valor">
                </div>
                <div class="mb-4 col-6">
                    <label for="quantidade" class="form-label">Quantidade</label>
                    <input type="number" class="form-control" name="quantidade" placeholder="Quantidade">
                </div>
                <div class="mb-4">
                    <label for="ticker" class="form-label">Ticker</label>
                    <input type="number" class="form-control" name="ticker" placeholder="Ticker">
                </div>
                <div class="mb-12 text-center">
                    <button type="submit" class="btn btn-primary">Enviar</button>
                </div>
            </div>
        </form>
    </div>
</body>

</html>
