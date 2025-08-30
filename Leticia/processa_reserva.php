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
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <title>Resultado da Reserva</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 2rem; }
    .card { max-width: 640px; padding: 1.25rem; border: 1px solid #ddd; border-radius: 8px; }
    .erro { color: #b00020; }
    ul { margin: .5rem 0 1rem; }
    a.button { display: inline-block; padding: .6rem .9rem; border: 1px solid #333; border-radius: 6px; text-decoration: none; }
  </style>
</head>
<body>
  <div class="card">
    <?php if (!empty($erros)): ?>
      <h1>Corrija os seguintes erros</h1>
      <ul class="erro">
        <?php foreach ($erros as $msg): ?>
          <li><?= e($msg) ?></li>
        <?php endforeach; ?>
      </ul>
      <p><a class="button" href="reserva.html">Voltar ao formulário</a></p>
    <?php else: ?>
      <h1>Reserva recebida ✅</h1>
      <p><strong>Nome:</strong> <?= e($nome) ?></p>
      <p><strong>Número de hóspedes:</strong> <?= e($hospedes) ?></p>
      <p><strong>Check-in:</strong> <?= e($dtIn->format('d/m/Y')) ?></p>
      <p><strong>Check-out:</strong> <?= e($dtOut->format('d/m/Y')) ?></p>

      <?php
        // Se quiser calcular quantidade de noites quando forem diferentes:
        // (A regra do enunciado permite check-in igual ao check-out; nesse caso, noites = 0)
        $noites = $dtOut->diff($dtIn)->days;
      ?>
      <p><strong>Noites:</strong> <?= e($noites) ?></p>

      <p><a class="button" href="reserva.html">Fazer nova reserva</a></p>
    <?php endif; ?>
  </div>
</body>
</html>