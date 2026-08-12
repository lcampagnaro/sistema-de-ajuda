<?php
$nexoPerfil = 'admin';
require __DIR__ . '/auth.php';
nexoRequireAuth($nexoPerfil);
require __DIR__ . '/inc/doc.php';
header('Content-Type: text/html; charset=UTF-8');

nexoDocStart([
    'title' => 'Ajuda Nexo Pay',
    'desc' => 'Guia de demonstração da conta digital fictícia Nexo Pay.',
    'perfil_label' => 'Administrador',
    'home' => 'pay.php',
    'logo_name' => 'Ajuda Nexo Pay',
    'extra_nav' => '<a href="admin.php" class="btn-switch">Nexo Log</a>',
]);
nexoDocHero('Central de Ajuda <em>Nexo Pay</em>', 'Conta, Pix, boletos e extrato — produto financeiro fictício para o portfólio.', 'Buscar: Pix, boleto, senha…');
nexoDocAviso('Você está na central <strong>&nbsp;Nexo Pay&nbsp;</strong> — guia de uso da conta de demonstração.');
?>
<div class="page-body">
  <div class="sidebar-col">
    <nav class="doc-nav" id="docNav" aria-label="Índice">
      <p class="doc-nav-title">Índice</p>
      <ul role="list">
        <li><a href="#o-que-e" aria-current="location"><span class="nav-icon" aria-hidden="true">1</span> O que é</a></li>
        <li><a href="#acesso"><span class="nav-icon" aria-hidden="true">2</span> Login</a></li>
        <li><a href="#senha"><span class="nav-icon" aria-hidden="true">3</span> Esqueci a senha</a></li>
        <li><a href="#pix"><span class="nav-icon" aria-hidden="true">4</span> Pix e TED</a></li>
        <li><a href="#boletos"><span class="nav-icon" aria-hidden="true">5</span> Boletos</a></li>
        <li><a href="#faq"><span class="nav-icon" aria-hidden="true">6</span> FAQ</a></li>
      </ul>
    </nav>
  </div>
  <main class="doc-content" id="conteudo-principal">

    <article class="doc-section" id="o-que-e" aria-labelledby="h-o-que-e">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-o-que-e">O que é o Nexo Pay</h2><p>Conta digital de demonstração</p></div>
      </header>
      <div class="section-bd">
        <p>O Nexo Pay simula uma conta business: saldo, extrato, Pix de entrada/saída e emissão de boletos. Não há instituição real, chaves Pix nem app nas lojas.</p>
        <div class="info-grid">
          <div class="info-card"><div class="card-label">Saldo</div><div class="card-val">Disponível D+0</div></div>
          <div class="info-card"><div class="card-label">Pix</div><div class="card-val">Entrada e saída</div></div>
          <div class="info-card"><div class="card-label">Boleto</div><div class="card-val">Registrado</div></div>
        </div>
      </div>
    </article>

    <article class="doc-section" id="acesso" aria-labelledby="h-acesso">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-acesso">Login</h2><p>Acesso ao painel</p></div>
      </header>
      <div class="section-bd">
        <ol class="steps" role="list">
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Abra o painel (nesta demo, use o hub da central).</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Informe e-mail e senha.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Se o 2FA estiver ativo, confirme o código do autenticador.</p></li>
        </ol>
      </div>
    </article>

    <article class="doc-section" id="senha" aria-labelledby="h-senha">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-senha">Esqueci minha senha</h2><p>Recuperação pela tela de login</p></div>
      </header>
      <div class="section-bd">
        <ol class="steps" role="list">
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Na tela de login, clique em <strong>Esqueci minha senha</strong>.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Informe o e-mail da conta.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Abra o e-mail e siga o link para redefinir.</p></li>
          <li class="step"><span class="step-num" aria-hidden="true"></span><p>Defina uma senha forte e entre de novo (com 2FA, se ativo).</p></li>
        </ol>
        <div class="alert alert-warn" role="note">
          <p>Nesta demo o fluxo de e-mail não está ligado — o texto só ilustra o padrão de documentação.</p>
        </div>
      </div>
    </article>

    <article class="doc-section" id="pix" aria-labelledby="h-pix">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-pix">Pix e TED</h2><p>Movimentar o saldo</p></div>
      </header>
      <div class="section-bd">
        <p>Pix de entrada credita na hora. Pix de saída pede confirmação 2FA. TED segue a janela bancária simulada (úteis, até 16h).</p>
      </div>
    </article>

    <article class="doc-section" id="boletos" aria-labelledby="h-boletos">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-boletos">Boletos</h2><p>Emissão e baixa</p></div>
      </header>
      <div class="section-bd">
        <div class="tbl-wrap">
          <table class="plac-table">
            <caption>Ciclo do boleto</caption>
            <thead><tr><th>Etapa</th><th>O que acontece</th></tr></thead>
            <tbody>
              <tr><td>Emitir</td><td>Valor, vencimento e pagador</td></tr>
              <tr><td>Registrar</td><td>Linha digitável gerada</td></tr>
              <tr><td>Compensar</td><td>Saldo creditado após a baixa</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </article>

    <article class="doc-section" id="faq" aria-labelledby="h-faq">
      <header class="section-hd">
        <span class="section-icon" aria-hidden="true">*</span>
        <div><h2 id="h-faq">Dúvidas frequentes</h2><p>Perguntas da demo</p></div>
      </header>
      <div class="section-bd">
        <div class="tbl-wrap">
          <table class="plac-table">
            <thead><tr><th>Pergunta</th><th>Resposta</th></tr></thead>
            <tbody>
              <tr><td>O login é o mesmo do Nexo Log?</td><td>Nesta central, sim: a sessão é única. No produto fictício, poderiam ser credenciais separadas.</td></tr>
              <tr><td>Posso sacar para qualquer banco?</td><td>Na narrativa do produto, sim, via Pix ou TED.</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </article>

  </main>
</div>
<?php nexoDocEnd('Nexo Pay'); ?>
