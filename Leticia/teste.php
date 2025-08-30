<?php
$hora = date("H");
if($hora>=7 && $hora < 12){
 echo"Hora de acorda";
}elseif($hora >= 13 && $hora < 15 ){
    echo "Boa tarde";
}elseif ($hora >= 18 && $hora <21){
echo "Boa noite"; 
}else {
echo "Já passou da hora de dormir";

}

 





?>