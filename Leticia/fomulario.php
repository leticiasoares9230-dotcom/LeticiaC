<?php
// tipo de variavel de texto
$usuario = "admin" ; 
$senha =3112; 

$usuario1 = $_POST ["usuario"] ; 
$senha1 = $_POST ["senha"] ; 

if ( $usuario == $usuario1 && $senha == $senha1 ) {
echo "Login realizado com sucesso" ; 
}else{
    echo "Usuario ou senha incorreta" ;
}



?>