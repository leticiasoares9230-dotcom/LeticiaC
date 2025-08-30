<?php
// Habilita exibição de erros em ambiente de teste (opcional)
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

// Função simples de sanitização para saída
function e($str) {
  return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// Captura e valida entradas
$nome     = trim($_POST['nome'] ?? '');
$hospedes = $_POST['hospedes'] ?? '';
$checkin  = $_POST['checkin'] ?? '';
$checkout = $_POST['checkout'] ?? '';

$erros = [];

// Validações básicas
if ($nome === '') {
  $erros[] = 'Informe o nome completo.';
}

if ($hospedes === '' || !ctype_digit(strval($hospedes)) || intval($hospedes) < 1) {
  $erros[] = 'Número de hóspedes inválido (mínimo 1).';
}

// Validação de datas
$dtIn  = DateTime::createFromFormat('Y-m-d', $checkin);
$dtOut = DateTime::createFromFormat('Y-m-d', $checkout);

$checkinValido = $dtIn && $dtIn->format('Y-m-d') === $checkin;
$checkoutValido = $dtOut && $dtOut->format('Y-m-d') === $checkout;

if (!$checkinValido) {
  $erros[] = 'Data de check-in inválida.';
}
if (!$checkoutValido) {
  $erros[] = 'Data de check-out inválida.';
}

// Regra solicitada: check-in NÃO pode ser superior ao check-out
if ($checkinValido && $checkoutValido && $dtIn > $dtOut) {
  $erros[] = 'A data de check-in não pode ser superior à data de check-out.';
}

?>
