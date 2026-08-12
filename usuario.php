<?php
$nexoPerfil = 'operador';
require __DIR__ . '/auth.php';
nexoRequireAuth($nexoPerfil);
require __DIR__ . '/inc/doc.php';
header('Content-Type: text/html; charset=UTF-8');

nexoDocStart([
    'title' => 'Ajuda Nexo Log — Operador',
    'desc' => 'Documentação de demonstração do Nexo Log para o perfil operador.',
    'perfil_label' => 'Operador',
    'home' => 'usuario.php',
    'logo_name' => 'Ajuda Nexo Log',
]);
nexoDocHero('Central de Ajuda <em>Operador</em>', 'O essencial para cotar, enviar e acompanhar pacotes no dia a dia.', 'Buscar: cotação, envio, rastreio…');
nexoDocAviso('Você está na central para <strong>&nbsp;Operadores&nbsp;</strong> — sem telas de fechamento financeiro.');
?>
<div class="page-body">
  <div class="sidebar-col">
    <nav class="doc-nav" id="docNav" aria-label="Índice">
      <p class="doc-nav-title">Índice</p>
      <ul role="list">
        <li><a href="#inicio" aria-current="location"><span class="nav-icon" aria-hidden="true">1</span> Início</a></li>
        <li><a href="#cotacao"><span class="nav-icon" aria-hidden="true">2</span> Cotação</a></li>
        <li><a href="#envio"><span class="nav-icon" aria-hidden="true">3</span> Envio</a></li>
        <li><a href="#rastreio"><span class="nav-icon" aria-hidden="true">4</span> Rastreio</a></li>
      </ul>
    </nav>
  </div>
  <main class="doc-content" id="conteudo-principal">

    <article class="doc-section" id="inicio" aria-labelledby="h-inicio">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-inicio">O que o operador faz</h2><p>Escopo do perfil</p></div>
      </header>
      <div class="section-bd">
        <p>O operador cria cotações e envios, imprime etiquetas e consulta o rastreio dos próprios pedidos. Cadastro da empresa e faturas ficam com o administrador.</p>
      </div>
    </article>

    <article class="doc-section" id="cotacao" aria-labelledby="h-cotacao">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-cotacao">Cotação</h2><p>Simular antes de postar</p></div>
      </header>
      <div class="section-bd">
        <ol class="steps" role="list">
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Informe CEPs, peso e medidas.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Compare prazo e valor das opções.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Avance para <strong>Gerar envio</strong> se o cliente confirmar.</p></li>
        </ol>
      </div>
    </article>

    <article class="doc-section" id="envio" aria-labelledby="h-envio">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-envio">Envio</h2><p>Etiqueta e postagem</p></div>
      </header>
      <div class="section-bd">
        <p>Depois de gerar o envio, baixe a etiqueta em PDF. Cole no volume e poste no ponto combinado. O código de rastreio aparece na listagem.</p>
        <div class="alert alert-info" role="note">
          <p>Se a etiqueta falhar, tente de novo. Não crie um segundo envio para o mesmo pedido.</p>
        </div>
      </div>
    </article>

    <article class="doc-section" id="rastreio" aria-labelledby="h-rastreio">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-rastreio">Rastreio</h2><p>Status do pacote</p></div>
      </header>
      <div class="section-bd">
        <div class="tbl-wrap">
          <table class="plac-table">
            <caption>Status de exemplo</caption>
            <thead><tr><th>Status</th><th>Significado</th></tr></thead>
            <tbody>
              <tr><td>Criado</td><td>Etiqueta gerada, ainda não postado</td></tr>
              <tr><td>Em trânsito</td><td>Saiu da unidade de origem</td></tr>
              <tr><td>Entregue</td><td>Baixa confirmada</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </article>

  </main>
</div>
<?php nexoDocEnd('Nexo Log'); ?>
