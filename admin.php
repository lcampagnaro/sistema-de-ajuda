<?php
$nexoPerfil = 'admin';
require __DIR__ . '/auth.php';
nexoRequireAuth($nexoPerfil);
require __DIR__ . '/inc/doc.php';
header('Content-Type: text/html; charset=UTF-8');

nexoDocStart([
    'title' => 'Ajuda Nexo Log — Administrador',
    'desc' => 'Documentação de demonstração do Nexo Log para o perfil administrador.',
    'perfil_label' => 'Administrador',
    'home' => 'admin.php',
    'logo_name' => 'Ajuda Nexo Log',
    'extra_nav' => '<a href="usuario.php" class="btn-switch">Versão operador</a>',
]);
nexoDocHero('Central de Ajuda <em>Administrador</em>', 'Fluxo completo de operação logística — cotação, envio, rastreio e faturas. Conteúdo fictício.', 'Buscar: cotação, rastreio, fatura…');
nexoDocAviso('Você está na central para <strong>&nbsp;Administradores&nbsp;</strong> — seções avançadas visíveis.');
?>
<div class="page-body">
  <div class="sidebar-col">
    <nav class="doc-nav" id="docNav" aria-label="Índice">
      <p class="doc-nav-title">Índice</p>
      <ul role="list">
        <li><a href="#primeiros-passos" aria-current="location"><span class="nav-icon" aria-hidden="true">1</span> Primeiros passos</a></li>
        <li><a href="#acesso"><span class="nav-icon" aria-hidden="true">2</span> Acesso</a></li>
        <li><a href="#cotacao"><span class="nav-icon" aria-hidden="true">3</span> Cotação</a></li>
        <li><a href="#envio"><span class="nav-icon" aria-hidden="true">4</span> Envio</a></li>
        <li><a href="#rastreio"><span class="nav-icon" aria-hidden="true">5</span> Rastreio</a></li>
        <li><a href="#faturas"><span class="nav-icon" aria-hidden="true">6</span> Faturas</a></li>
        <li><a href="#equipe"><span class="nav-icon" aria-hidden="true">7</span> Equipe</a></li>
      </ul>
    </nav>
  </div>
  <main class="doc-content" id="conteudo-principal">

    <article class="doc-section" id="primeiros-passos" aria-labelledby="h-primeiros">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-primeiros">Primeiros passos</h2><p>Como a operação começa no Nexo Log</p></div>
      </header>
      <div class="section-bd">
        <p>O Nexo Log é um painel fictício de operação: você cadastra remetentes, gera cotações, cria envios e acompanha o status até a entrega.</p>
        <ol class="steps" role="list">
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Entre no hub e abra <strong>Nexo Log</strong>.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Confira se a empresa e o endereço padrão estão preenchidos em <strong>Cadastros</strong>.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Faça uma cotação de teste com CEP de origem e destino.</p></li>
        </ol>
      </div>
    </article>

    <article class="doc-section" id="acesso" aria-labelledby="h-acesso">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-acesso">Acesso e 2FA</h2><p>Login com segundo fator</p></div>
      </header>
      <div class="section-bd">
        <p>Nesta demo o login da central usa usuário e senha. No produto de exemplo, o painel operacional exigiria 2FA após o primeiro acesso.</p>
        <div class="alert alert-info" role="note">
          <p>Contas da demo: <strong>admin / demo</strong> (este perfil) e <strong>operador / demo</strong> (visão reduzida).</p>
        </div>
      </div>
    </article>

    <article class="doc-section" id="cotacao" aria-labelledby="h-cotacao">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-cotacao">Cotação de frete</h2><p>Simular prazo e valor antes de gerar o envio</p></div>
      </header>
      <div class="section-bd">
        <h3 class="doc-subhead">Campos mínimos</h3>
        <div class="tbl-wrap">
          <table class="plac-table">
            <caption>Entrada da cotação</caption>
            <thead><tr><th>Campo</th><th>Exemplo</th></tr></thead>
            <tbody>
              <tr><td>CEP origem</td><td>80010-000</td></tr>
              <tr><td>CEP destino</td><td>01310-100</td></tr>
              <tr><td>Peso</td><td>1,2 kg</td></tr>
              <tr><td>Dimensões</td><td>20 × 15 × 10 cm</td></tr>
            </tbody>
          </table>
        </div>
        <div class="chip-list">
          <span class="chip">Econômico</span>
          <span class="chip">Expresso</span>
          <span class="chip">Retirada em agência</span>
        </div>
      </div>
    </article>

    <article class="doc-section" id="envio" aria-labelledby="h-envio">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-envio">Criar envio</h2><p>Do orçamento ao código de rastreio</p></div>
      </header>
      <div class="section-bd">
        <ol class="steps" role="list">
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Escolha a cotação e clique em <strong>Gerar envio</strong>.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Confira destinatário e declaração de conteúdo.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Imprima a etiqueta e poste o volume.</p></li>
        </ol>
        <div class="alert alert-warn" role="note">
          <p>Envios em rascunho expiram em 24 horas nesta simulação — gere a etiqueta enquanto o prazo estiver aberto.</p>
        </div>
      </div>
    </article>

    <article class="doc-section" id="rastreio" aria-labelledby="h-rastreio">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-rastreio">Acompanhar</h2><p>Linha do tempo do pacote</p></div>
      </header>
      <div class="section-bd">
        <div class="info-grid">
          <div class="info-card"><div class="card-label">Coletado</div><div class="card-val">Postado</div></div>
          <div class="info-card"><div class="card-label">Trânsito</div><div class="card-val">Em rota</div></div>
          <div class="info-card"><div class="card-label">Entrega</div><div class="card-val">Baixado</div></div>
        </div>
        <p style="margin-top:16px">O administrador vê todos os envios da empresa. O operador vê só os que ele criou.</p>
      </div>
    </article>

    <article class="doc-section" id="faturas" aria-labelledby="h-faturas">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-faturas">Faturas</h2><p>Fechamento mensal (somente admin)</p></div>
      </header>
      <div class="section-bd">
        <div class="lic-banner">Seção exclusiva do perfil administrador</div>
        <p>No fechamento, o Nexo Log agrupa envios faturáveis, impostos simulados e créditos de devolução.</p>
        <div class="preco-grid">
          <div class="preco-card padrao"><div class="preco-label">Operador</div><div class="preco-val">Consulta o próprio consumo</div></div>
          <div class="preco-card licenciado"><div class="preco-label">Admin</div><div class="preco-val">Fecha e exporta a fatura</div></div>
        </div>
      </div>
    </article>

    <article class="doc-section" id="equipe" aria-labelledby="h-equipe">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-equipe">Equipe</h2><p>Convites e papéis</p></div>
      </header>
      <div class="section-bd">
        <p>Convide operadores por e-mail. Cada pessoa herda o papel da conta: admin gerencia cadastros; operador opera envios.</p>
        <div class="alert alert-success" role="note">
          <p>Este texto é genérico de produto SaaS. Não descreve processos, preços ou integrações de nenhuma empresa real.</p>
        </div>
      </div>
    </article>

  </main>
</div>
<?php nexoDocEnd('Nexo Log'); ?>
