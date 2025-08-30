<?php
// Verifica se o formulario foi submetido
if ($_SERVER ["REQUEST_METHOD"] == "POST" ){
   
 $peso = $_POST["peso"] ; 
$altura = $_POST ["altura"];


$imc = $peso / ($altura * $altura);

 if ($imc<18.5){
 echo " (Abaixo do peso) " ;
}elseif ($imc >= 25 && $imc < 30)
{
    echo "(Sobrepeso)" ;
}else {
        echo "(Obesidade)" ;
}
}
?>