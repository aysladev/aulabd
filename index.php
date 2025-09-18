<?php 
    //header("location: cadastro.php");

    require_once("Conexao.php");
    $conexao = new Conexao("localhost", "3306", "roteiro1", "root", "");
    if($conexao->conectar()){
        $query = "SELECT * FROM  fundos"; //busca todas as colunas de uma vez de fundos
        $resultado = $conexao->executar($query);
    }
    if($resultado){
        // foreach($resultado as $linha){
        //     echo("Id: " .$linha["id"] . "<br>");
        //     echo("Nome: " .$linha["nome"] . "<br>");//extrair os campos de consulta
        //     echo("Ticker: " .$linha["ticker"] . "<br>");
        //     echo("Valor: " .$linha["valor"] . "<br>") ;
        //     echo("Quantidade: " .$linha["quantidade"] . "<br>");
        //     echo("Data: " .$linha["data"] . "<br>" . "<br>");
        // }
    }
    echo ("Teste");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Lista de Fundos</h1>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Ticker</th>
                    <th scope="col">Valor</th>
                    <th scope="col">Quantidade</th>
                    <th scope="col">Data</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if($resultado){
                    foreach($resultado as $linha){ ?>
                        <tr>
                            <td><?= $linha["id"]; ?></td>
                            <td><?= $linha["nome"]; ?></td>
                            <td><?= $linha["ticker"]; ?></td>
                            <td><?= $linha["valor"]; ?></td>
                            <td><?= $linha["quantidade"]; ?></td>
                            <td><?= $linha["data"]; ?></td>
                        </tr>
                <?php 
                    }
                } else { ?>
                    <tr>
                        <td colspan="6" class="text-center">Nenhum dado encontrado</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>