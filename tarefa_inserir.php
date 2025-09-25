<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefa :: inserir</title>
</head>
<body>
    include "referencias.php"
</body>
</html>
   <body>
    <?php
    //1 PASSO: Capturar os dados de entrada
    $descricao = $_POST ["txtDescricao"];
    $data_entrega = $_POST ["txtPrioridade"];
    $prioridade = $_POST ["txtPrioridade"];
    $responsavel = $_POST ["txtResponsavel"];

    //2 PASSO: Montar o comando SQL - Insert
    $SQL = "INSERT INTO tarefa(Descricao,Data_Entrega,Prioridade,Responsavel) VALUES (?,?,?,?"

    //3 PASSO: preparar o comando SQL para ser executado
    //ou seja, relacionar o comando SQL que sera executado
    $comando = $conexao->prepare ($sql);

    //4 PASSO: vincular os ???? com as variaveis de 
    //entrada de dados
    $comando->bind_param("ssss",$descricao,$data_entrega,$prioridade,$responsavel);

    //5 PASSO; executar o comando
    if ($comando->execute())
    {
        echo "<h1>Tarefa agendada</h1>";
    }
    else
    {
        echo "<h1>Erro!</h1>";
    }
    ?>

</body>
</html>