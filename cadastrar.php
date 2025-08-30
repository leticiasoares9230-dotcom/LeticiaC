<?php
include "conexao.php";


$nome = $_POST ["nome"];
$idade = $_POST ["idade"];
$cpf = $_POST ["cpf"];
$sexo = $_POST ["sexo"];
$data_nacimento = $_POST ["data_de_nacimento"];
$telefone = $_POST ["telefone"];
$endereco = $_POST ["endereco"];
$sintomas = $_POST ["sintomas"];
$doencas_preexistentes = $_POST ["doencas_pre_existentes"];
$uso_de_medicamentos = $_POST ["uso_de_medicamentos"];
$alergias = $_POST ["alergias"];
$pressao_alterial = $_POST ["pressao_alterial"];
$temperatura = $_POST ["temparatura"];
$frequencia_cardiaca = $_POST ["frequencia_cardiaca"];
$saturacao = $_POST ["saturacao"];
$observacoes = $_POST ["observacoes"];

$sql = "INSERT INTO triagem (nome, idade, cpf, sexo, data_nacimento, telefone, endereco, sintomas,doencas_preexistentes, uso_de_medicamentos, alergias, pressao_arterial, temperatura, frequencia_cardiaca, saturacao, observacoes )VALUES('$nome', '$idade', '$cpf', '$sexo','$data_nacimento', '$telefone', '$endereco', '$sintomas', '$doencas_preexistentes', '$uso_de_medicamentos', '$alergias', '$pressao_arterial', '$temperatura', '$frequencia_cardiaca', '$saturacao', '$observacoes')";


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paciente Cadastrado</title>
</head>
<body>

<div class = "container">
<?php
if($coon-> query($sql)== TRUE){
echo "<h2> Paciente Cadastrado com Sucesso</h2>";
echo "<div class = 'paciente'></div>";
echo"<b>Nome:</b> $nome <br>";
echo"<b>Idade:</b> $idade <br>";
echo"<b>CPF:</b> $cpf <br>";
echo"<b>Sexo:</b> $sexo <br>";
echo"<b>Data de Nacimento:</b> $data_nacimento  <br>";
echo"<b>Endereco:</b> $endereco <br>";
echo"<b>Sintomas:</b> $sintomas <br>";
echo"<b>Doencas Preexistentes:</b> $doencas_preexistentes <br>";
echo"<b>Uso de Medicamentos:</b> $uso_de_medicamentos <br>";
echo"<b>Alergias:</b> $alergias <br>";
echo"<b>Pressao Arterial:</b> $pressao_arterial <br>";
echo"<b>Temperatura:</b> $temperatura <br>";
echo"<b>Frequencia cardiaca:</b> $frequencia_cardiaca <br>";
echo"<b>Saturacao:</b> $saturacao <br>";
echo"<b>Observacoes:</b> $observacoes <br>";




}else{
    echo"<p> Erro ao cadastrar Paciente" . $coon-> error . "<p>";

    }
    $coon ->close();

?>

</div>
    
</body>
</html>









