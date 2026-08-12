<?php
$nexoPerfil = 'admin';
require __DIR__ . '/auth.php';
nexoRequireAuth($nexoPerfil);
require __DIR__ . '/inc/doc.php';
header('Content-Type: text/html; charset=UTF-8');

nexoDocStart([
    'title' => 'Ajuda Nexo Energy',
    'desc' => 'Indicação de leads de energia — produto fictício.',
    'perfil_label' => 'Administrador',
    'home' => 'energy.php',
    'logo_name' => 'Ajuda Nexo Energy',
]);
nexoDocHero('Central de Ajuda <em>Nexo Energy</em>', 'Link de indicação, formulário e comissão de exemplo.', 'Buscar: link, lead, comissão…');
nexoDocAviso('Você está na central <strong>&nbsp;Nexo Energy&nbsp;</strong> — disponível no perfil administrador.');
?>
<div class="page-body">
  <div class="sidebar-col">
    <nav class="doc-nav" id="docNav" aria-label="Índice">
      <p class="doc-nav-title">Índice</p>
      <ul role="list">
        <li><a href="#o-que-e" aria-current="location"><span class="nav-icon" aria-hidden="true">1</span> O que é</a></li>
        <li><a href="#link"><span class="nav-icon" aria-hidden="true">2</span> Link</a></li>
        <li><a href="#lead"><span class="nav-icon" aria-hidden="true">3</span> Lead</a></li>
        <li><a href="#comissao"><span class="nav-icon" aria-hidden="true">4</span> Comissão</a></li>
      </ul>
    </nav>
  </div>
  <main class="doc-content" id="conteudo-principal">

    <article class="doc-section" id="o-que-e" aria-labelledby="h-o-que-e">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-o-que-e">O que é o Nexo Energy</h2><p>Indicação de energia limpa (demo)</p></div>
      </header>
      <div class="section-bd">
        <p>O parceiro compartilha um link, o cliente preenche o formulário e o time comercial simula a proposta. Comissão entra quando o contrato fictício é assinado.</p>
      </div>
    </article>

    <article class="doc-section" id="link" aria-labelledby="h-link">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-link">Link de indicação</h2><p>URL única do parceiro</p></div>
      </header>
      <div class="section-bd">
        <ol class="steps" role="list">
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Copie o link no painel.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Envie por WhatsApp, e-mail ou redes.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Leads que usarem o link aparecem na sua lista.</p></li>
        </ol>
      </div>
    </article>

    <article class="doc-section" id="lead" aria-labelledby="h-lead">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-lead">Acompanhar o lead</h2><p>Do formulário à proposta</p></div>
      </header>
      <div class="section-bd">
        <div class="tbl-wrap">
          <table class="plac-table">
            <caption>Pipeline de exemplo</caption>
            <thead><tr><th>Etapa</th><th>Significado</th></tr></thead>
            <tbody>
              <tr><td>Novo</td><td>Formulário recebido</td></tr>
              <tr><td>Análise</td><td>Conta de luz em revisão</td></tr>
              <tr><td>Proposta</td><td>Simulação enviada ao cliente</td></tr>
              <tr><td>Fechado</td><td>Contrato assinado</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </article>

    <article class="doc-section" id="comissao" aria-labelledby="h-comissao">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-comissao">Comissão</h2><p>Quando paga (narrativa)</p></div>
      </header>
      <div class="section-bd">
        <div class="alert alert-success" role="note">
          <p>Valores desta página são ilustrativos. Não há tabela comercial real.</p>
        </div>
      </div>
    </article>

  </main>
</div>
<?php nexoDocEnd('Nexo Energy'); ?>
