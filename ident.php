<?php
$nexoPerfil = 'admin';
require __DIR__ . '/auth.php';
nexoRequireAuth($nexoPerfil);
require __DIR__ . '/inc/doc.php';
header('Content-Type: text/html; charset=UTF-8');

nexoDocStart([
    'title' => 'Ajuda Nexo ID',
    'desc' => 'Solicitação de certificados digitais — produto fictício.',
    'perfil_label' => 'Administrador',
    'home' => 'ident.php',
    'logo_name' => 'Ajuda Nexo ID',
]);
nexoDocHero('Central de Ajuda <em>Nexo ID</em>', 'Pedir, acompanhar e renovar certificados. Conteúdo de demonstração.', 'Buscar: solicitar, relatório, alerta…');
nexoDocAviso('Você está na central <strong>&nbsp;Nexo ID&nbsp;</strong> — disponível no perfil administrador.');
?>
<div class="page-body">
  <div class="sidebar-col">
    <nav class="doc-nav" id="docNav" aria-label="Índice">
      <p class="doc-nav-title">Índice</p>
      <ul role="list">
        <li><a href="#o-que-e" aria-current="location"><span class="nav-icon" aria-hidden="true">1</span> O que é</a></li>
        <li><a href="#solicitar"><span class="nav-icon" aria-hidden="true">2</span> Solicitar</a></li>
        <li><a href="#relatorio"><span class="nav-icon" aria-hidden="true">3</span> Relatório</a></li>
        <li><a href="#alertas"><span class="nav-icon" aria-hidden="true">4</span> Alertas</a></li>
      </ul>
    </nav>
  </div>
  <main class="doc-content" id="conteudo-principal">

    <article class="doc-section" id="o-que-e" aria-labelledby="h-o-que-e">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-o-que-e">O que é o Nexo ID</h2><p>Identidade digital de exemplo</p></div>
      </header>
      <div class="section-bd">
        <p>Painel para solicitar certificados e-CNPJ / e-CPF fictícios, acompanhar o status e receber alerta de vencimento.</p>
        <div class="preco-grid">
          <div class="preco-card padrao"><div class="preco-label">e-CPF</div><div class="preco-val">Pessoa física</div></div>
          <div class="preco-card licenciado"><div class="preco-label">e-CNPJ</div><div class="preco-val">Pessoa jurídica</div></div>
        </div>
      </div>
    </article>

    <article class="doc-section" id="solicitar" aria-labelledby="h-solicitar">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-solicitar">Solicitar</h2><p>Pedido novo</p></div>
      </header>
      <div class="section-bd">
        <ol class="steps" role="list">
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Escolha o tipo (e-CPF ou e-CNPJ) e a validade.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Envie os documentos listados no formulário.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Aguarde a análise. O status muda para <strong>Emitido</strong> quando concluir.</p></li>
        </ol>
      </div>
    </article>

    <article class="doc-section" id="relatorio" aria-labelledby="h-relatorio">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-relatorio">Relatório mensal</h2><p>Pedidos do período</p></div>
      </header>
      <div class="section-bd">
        <p>Exporte CSV com pedidos, status e data de vencimento. Útil para o financeiro da empresa fictícia.</p>
      </div>
    </article>

    <article class="doc-section" id="alertas" aria-labelledby="h-alertas">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-alertas">Alertas de vencimento</h2><p>30, 15 e 7 dias</p></div>
      </header>
      <div class="section-bd">
        <div class="alert alert-info" role="note">
          <p>Os avisos saem por e-mail nesta narrativa. Nada é disparado nesta demo estática.</p>
        </div>
      </div>
    </article>

  </main>
</div>
<?php nexoDocEnd('Nexo ID'); ?>
