<?php
header('Content-Type: text/html; charset=UTF-8');

require_once __DIR__ . '/assets/logos.php';

$programas = $programas ?? (require __DIR__ . '/programas.php');
$destino = $nexoDestino ?? 'index.php';
$erro = $erro ?? null;
$logos = [
    'logoLog'    => $logoLog,
    'logoId'     => $logoId,
    'logoTv'     => $logoTv,
    'logoPay'    => $logoPay,
    'logoEnergy' => $logoEnergy,
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acesso — <?= htmlspecialchars(NEXO_NAME, ENT_QUOTES, 'UTF-8') ?> Help</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
          <span class="profile-badge"><?= htmlspecialchars(NEXO_TAGLINE, ENT_QUOTES, 'UTF-8') ?></span>
        </div>

        <div>
          <div class="form-title">Acesso restrito</div>
          <div class="form-desc">Demo de portfólio — entre com uma conta de exemplo</div>
        </div>

        <?php if ($erro): ?>
          <div class="alert alert-error" role="alert"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" action="" autocomplete="on">
          <input type="hidden" name="destino" value="<?= htmlspecialchars($destino, ENT_QUOTES, 'UTF-8') ?>">
          <div class="form-group">
            <label for="usuario">Usuário</label>
            <input type="text" id="usuario" name="usuario" class="form-control" autocomplete="username" required>
          </div>
          <div class="form-group">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" class="form-control" autocomplete="current-password" required>
          </div>
          <button type="submit" class="btn-primary">Entrar</button>
        </form>

        <div class="login-ft">
          <p><strong>admin</strong> / demo — vê todos os produtos</p>
          <p><strong>operador</strong> / demo — vê só o Nexo Log</p>
        </div>
      </div>
      <div class="sidebar-footer">
        <img src="<?= htmlspecialchars($logoMark, ENT_QUOTES, 'UTF-8') ?>" alt="" width="48" height="48">
        <div class="developer-text">Projeto de portfólio · Leandro Campagnaro</div>
      </div>
    </div>

    <div class="presentation-panel">
      <div class="services">
        <div class="services-head">
          <h2>Escolha o sistema</h2>
          <p>Entre à esquerda e abra a ajuda do produto</p>
        </div>
        <div class="services-grid">
          <?php foreach ($programas as $s): ?>
            <?php
              $logoSrc = $logos[$s['logo'] ?? ''] ?? '';
              $ativo = !empty($s['ativo']);
            ?>
            <div class="service-card<?= $ativo ? '' : ' is-disabled' ?>">
              <div class="service-logo">
                <?php if ($logoSrc !== ''): ?>
                  <img src="<?= htmlspecialchars($logoSrc, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($s['nome'], ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
              </div>
              <div class="service-name"><?= htmlspecialchars($s['nome'], ENT_QUOTES, 'UTF-8') ?></div>
              <div class="service-tag"><?= htmlspecialchars($s['tag'], ENT_QUOTES, 'UTF-8') ?></div>
              <?php if (!$ativo): ?>
                <div class="service-soon">Em breve</div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
