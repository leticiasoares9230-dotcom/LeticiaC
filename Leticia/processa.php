<?php
//Verifica se dados foram enviados via post
if($_SERVER ["REQUEST_METHOD"]  == "POST"){

$nome = $_POST['nome']; 
$email = $_POST ['email'] ; 
$telefone = $_POST ['telefone'] ;
//exibir dados
echo "<h2>Dados cadastrados</h2>" ;
echo "Nome: " . $nome . "<br>" ;
echo "Email: ".  $email .  "<br>" ;
echo "Telefone" . $telefone .  "<br>" ;


}else {
echo "Nenhum dado foi enviado" ; 


};











?>