<?php
require __DIR__ . '/auth.php';
nexoHandleLogout();

$perfil = nexoPerfilAtual();
if ($perfil === null) {
    nexoShowLoginForm('index.php');
}

require_once __DIR__ . '/assets/logos.php';

$programas = require __DIR__ . '/programas.php';
$perfilLabel = ($perfil === 'admin') ? 'Administrador' : 'Operador';
$nome = $_SESSION['nexo_nome'] ?? ($_SESSION['nexo_user'] ?? '');
$logos = [
    'logoLog'    => $logoLog,
    'logoId'     => $logoId,
    'logoTv'     => $logoTv,
    'logoPay'    => $logoPay,
    'logoEnergy' => $logoEnergy,
];

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Central de Ajuda | <?= htmlspecialchars(NEXO_NAME, ENT_QUOTES, 'UTF-8') ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/help.css">
</head>
<body>
  <div class="app-container">
    <div class="sidebar">
      <div class="sidebar-content">
        <div class="brand-container">
          <img src="<?= htmlspecialchars($logoMark, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars(NEXO_NAME, ENT_QUOTES, 'UTF-8') ?>" width="72" height="72">
        </div>
        <div class="brand-head">
          <h1>Central de Ajuda</h1>
          <p><?= htmlspecialchars(NEXO_TAGLINE, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="user-box">
          <div class="hello">Bem-vindo,</div>
          <div class="name"><?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?></div>
          <span class="profile-badge"><?= htmlspecialchars($perfilLabel, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <a class="btn-logout" href="?logout=1">Sair</a>
      </div>
      <div class="sidebar-footer">
        <div class="developer-text">Projeto de portfólio · Leandro Campagnaro</div>
      </div>
    </div>

    <div class="hub-panel">
      <div class="hub">
        <div class="hub-head">
          <h2>Escolha o sistema</h2>
          <p>Abrindo a ajuda na versão <?= htmlspecialchars($perfilLabel, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="hub-grid">
          <?php foreach ($programas as $s): ?>
            <?php
              $url = $s['ajuda'][$perfil] ?? null;
              $ativo = !empty($s['ativo']) && !empty($url);
              $logoSrc = $logos[$s['logo'] ?? ''] ?? '';
            ?>
            <?php if ($ativo): ?>
              <a class="service-card" href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>">
            <?php else: ?>
              <div class="service-card is-disabled">
            <?php endif; ?>
                <div class="service-logo">
                  <?php if ($logoSrc !== ''): ?>
                    <img src="<?= htmlspecialchars($logoSrc, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($s['nome'], ENT_QUOTES, 'UTF-8') ?>">
                  <?php endif; ?>
                </div>
                <div class="service-name"><?= htmlspecialchars($s['nome'], ENT_QUOTES, 'UTF-8') ?></div>
                <div class="service-tag"><?= htmlspecialchars($s['tag'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php if (!$ativo): ?>
                  <div class="service-soon"><?= empty($s['ativo']) ? 'Em breve' : 'Indisponível no seu perfil' ?></div>
                <?php endif; ?>
            <?php if ($ativo): ?>
              </a>
            <?php else: ?>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
