<?php
$numeros = [10, 20, 30, 40, 50];

$soma = array_sum ($numeros);

$media = $soma/count ($numeros);

//Exibindo os resultados
echo "Array:" . implode(",", $numeros) . "<br>";
echo "Soma dos valores: $soma<br>";
echo "Média dos valores: $media<br>";


?>