<?php
/**
 * SPECULUM — Cardiotocógrafo EDAN F15 Air (Ref. ED8362461024) | página PHP com a ficha da loja e conteúdo melhorado.
 * Instalar em https://www.speculum.pt/cardiotocografo-edan-f15-air.php
 *
 * Como funciona (igual à nervetrack.php e à doppler-edan-sd3.php):
 *  - Mostra a ficha original da loja (login, carrinho, formulário "Peça mais informações")
 *    numa moldura (iframe) com ?embed=1, para o .htaccess não a redirecionar de volta.
 *  - Troca a descrição curta ("Ecrã tátil de 15,6”, formato 16:9. Monitorização US e TOCO...", que
 *    termina em "Peso =8") e a fotografia principal (a da loja é pequena e tem marca de água), e
 *    acrescenta por baixo as secções da cardiotocografo-edan-f15-air.html (esta ficha da loja não tem
 *    secção "Especificações", por isso as secções entram antes do rodapé).
 *  - Plano B se a moldura falhar, saída de molduras aninhadas, a janela acompanha a navegação.
 *
 * Imagens: como na cardiotocografo-edan-f15-air.html, vêm todas de https://www.speculum.pt/files/images/products/.
 * As 12 imagens desta página (edan-f15-*, edan-f9, f15-*, f15air-*) têm de ser carregadas nessa pasta do servidor.
 * Compatível com PHP 5.6. Textos iguais aos da cardiotocografo-edan-f15-air.html (fontes: manual do F15,
 * versão 14.1, página do F15 Series da EDAN e ficha técnica da Speculum), revistos em 2026-12-16.
 */
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: private, no-store, max-age=0');
header('X-Content-Type-Options: nosniff');

$produtoId   = '54391-';
$produtoPath = '/pt/produtos/394-cardiotocografos/54391-cardiotocografo-edan-f15-air';
$produtoUrl  = 'https://www.speculum.pt' . $produtoPath;
$iframeUrl   = $produtoPath . '?embed=1';   // relativo: tem de ser do mesmo domínio que esta página

// Endereço absoluto da pasta das imagens (a ficha da loja tem <base href>, por isso um caminho
// relativo apontaria para outro sítio). É a pasta habitual das imagens de produto do site.
$imgBase = 'https://www.speculum.pt/files/images/products/';

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cardiotocógrafo EDAN F15 Air – Monitorização fetal sem fios | SPECULUM</title>
  <meta name="description" content="Cardiotocógrafo EDAN F15 Air: ecrã tátil de 15,6″, transdutores sem fios à prova de água, frequência cardíaca fetal, contrações e frequência materna no mesmo transdutor, e impressora térmica. Disponível em Portugal pela Speculum.">
  <style>
    * { box-sizing: border-box; }
    html, body { margin: 0; padding: 0; background: #fff; font-family: Arial, Helvetica, sans-serif; }
    #site-original { display: block; border: 0; width: 100%; height: 100vh; background: #fff; }
    #aviso { display: none; max-width: 1100px; margin: 25px auto; padding: 20px; border: 1px solid #cbd7df; background: #f5f9fc; color: #17364c; line-height: 1.6; }
    #aviso a { color: #0876aa; font-weight: 700; }
    .acesso-direto { position: absolute; left: -9999px; }
    .acesso-direto:focus { position: fixed; top: 0; left: 0; z-index: 99; background: #fff; padding: 10px; }
  </style>
</head>
<body>
  <a class="acesso-direto" href="<?php echo e($produtoUrl); ?>">Abrir a página original do produto</a>
  <div id="aviso" role="status">Não foi possível apresentar a ficha da loja nesta página. Para pedir informações ou ver o carrinho, <a href="<?php echo e($produtoUrl); ?>" target="_top">abra a página original do Cardiotocógrafo EDAN F15 Air</a>.</div>
  <iframe id="site-original"
          src="<?php echo e($iframeUrl); ?>"
          title="SPECULUM: ficha do Cardiotocógrafo EDAN F15 Air"
          loading="eager"></iframe>
  <noscript><p style="max-width:1100px;margin:20px auto;padding:0 18px">Esta página precisa de JavaScript. <a href="<?php echo e($produtoUrl); ?>">Abrir a página original do Cardiotocógrafo EDAN F15 Air</a>.</p></noscript>
  <script>
  (function () {
    'use strict';

    // Correção: nunca ficar dentro de outra moldura (evita páginas aninhadas).
    if (window.top !== window.self) {
      try { window.top.location.replace(window.location.href); } catch (_) {}
      return;
    }

    var PRODUTO_ID = <?php echo json_encode($produtoId); ?>;
    var IMG = <?php echo json_encode($imgBase); ?>;
    var frame = document.getElementById('site-original');
    var aviso = document.getElementById('aviso');

    var FONTS = 'https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap';

    // ---------- Estilos (tudo dentro de #es-extra / [data-es], para não mexer no resto da loja) ----------
    var css = [
      '#es-extra{--es-text:#173043;--es-muted:#607481;--es-line:#dfe7eb;--es-shadow:0 10px 28px rgba(0,36,58,.08);',
      '  --nt-i-d:#00527f;--nt-i-l:#008cc2;--nt-i-w:#fff;color:var(--es-text);font-family:"Plus Jakarta Sans",Arial,sans-serif;clear:both;text-align:left}',
      '#es-extra *{box-sizing:border-box}',
      // Sem antecessor: dentro de <use> o Chrome não aplica seletores como "#es-extra .nt-i-d".
      '.nt-i-d{fill:var(--nt-i-d)}.nt-i-l{fill:var(--nt-i-l)}.nt-i-w{fill:var(--nt-i-w)}',
      '.es-i-sd{fill:none;stroke:var(--nt-i-d);stroke-linecap:round;stroke-linejoin:round}',
      '.es-i-sl{fill:none;stroke:var(--nt-i-l);stroke-linecap:round;stroke-linejoin:round}',
      '.es-i-sw{fill:none;stroke:var(--nt-i-w)}',
      // A loja dá fundo branco, margem interior e sombra a img[src*="files/images/"]: anula-se aqui.
      '#es-extra img{max-width:100%;padding:0;border:0;border-radius:0;box-shadow:none;background:transparent}',
      '#es-extra h2,#es-extra h3,#es-extra h4,#es-extra p,#es-extra figure,#es-extra table{margin:0;padding:0;text-transform:none;letter-spacing:normal}',
      '#es-extra a{text-decoration:none}',
      '#es-extra .es-sec{padding:64px 0}',
      '#es-extra .es-soft{background:#fff;border:1px solid var(--es-line);border-radius:24px;padding:56px 40px;margin:0 0 8px}',
      '#es-extra .es-dark{background:radial-gradient(circle at 50% -10%,rgba(0,144,190,.14),transparent 40%),#020817;color:#fff;border-radius:24px;padding:56px 40px;margin:0 0 8px;',
      '  --nt-i-d:#12dcff;--nt-i-l:#fff;--nt-i-w:#101c30}',
      '#es-extra .es-kicker{display:inline-flex;align-items:center;gap:9px;margin-bottom:14px;color:#087fa8;font-family:Montserrat,sans-serif;font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase}',
      '#es-extra .es-kicker:before{content:"";width:24px;height:2px;background:currentColor}',
      '#es-extra .es-title{font-family:Montserrat,sans-serif;font-size:clamp(28px,3.6vw,44px);font-weight:800;line-height:1.08;letter-spacing:-.035em;color:var(--es-text);text-align:left}',
      '#es-extra .es-dark .es-title{color:#fff}',
      '#es-extra .es-lead{max-width:820px;margin-top:18px;color:#586d7a;font-size:17px;line-height:1.72}',
      '#es-extra .es-grid2{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:48px;align-items:start}',
      '#es-extra .es-feats{display:grid;margin-top:26px}',
      '#es-extra .es-feat{display:grid;grid-template-columns:48px 1fr;gap:14px;padding:15px 0;border-bottom:1px solid var(--es-line)}',
      '#es-extra .es-feat:last-child{border-bottom:0}',
      '#es-extra .es-ico svg{width:42px;height:42px;display:block}',
      '#es-extra .es-feat h3{margin-bottom:5px;font-family:Montserrat,sans-serif;font-size:17px;font-weight:700;color:var(--es-text)}',
      '#es-extra .es-feat p{color:#617581;font-size:14px;line-height:1.65}',
      '#es-extra .es-caption{margin-top:10px;color:var(--es-muted);font-size:13px;line-height:1.6}',
      '#es-extra .es-cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:19px;margin-top:34px}',
      '#es-extra .es-card{padding:22px;border:1px solid #23324a;border-radius:17px;background:linear-gradient(145deg,#111d31,#091425);transition:.2s ease}',
      '#es-extra .es-card:hover{transform:translateY(-4px);border-color:rgba(0,207,255,.46)}',
      '#es-extra .es-card .es-ico svg{width:52px;height:52px}',
      '#es-extra .es-card h3{margin:16px 0 8px;font-family:Montserrat,sans-serif;font-size:17px;font-weight:700;line-height:1.45;color:#fff}',
      '#es-extra .es-card p{color:#9eb6ca;font-size:14px;line-height:1.65}',
      // ---- Fundo claro por baixo da ficha (a loja tem fundo escuro) ----
      '.kc-wrap{clear:both;background:#f5f5f7;padding:8px 18px 40px}',
      '.kc-wrap .main-inner{max-width:1175px;margin:0 auto}',
      // ---- F15 Air (ca-*) ----
      // Transdutor TOCO: a foto já vem recortada; o cartão tem o tamanho da foto.
      '#es-extra .ca-photo{max-width:420px;margin:38px auto 0;overflow:hidden;border-radius:23px;box-shadow:var(--es-shadow)}',
      '#es-extra .ca-photo img{display:block;width:100%;height:auto}',
      '#es-extra .ca-photo-wrap .es-caption{max-width:420px;margin-left:auto;margin-right:auto}',
      // Sem fios: texto à esquerda, imagem à direita.
      '#es-extra .ca-wifi{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.2fr);gap:48px;align-items:center}',
      '#es-extra .ca-wifi-txt p{margin-top:12px;color:#a9c0cf;font-size:17px;line-height:1.65}',
      '#es-extra .ca-wifi-txt .es-title{margin-bottom:6px}',
      '#es-extra .ca-wifi-img{overflow:hidden;border-radius:18px;background:#e8e8e8;box-shadow:0 20px 50px rgba(0,0,0,.35)}',
      '#es-extra .ca-wifi-img img{display:block;width:100%;height:auto}',
      '#es-extra .ca-wifi-img figcaption{padding:8px 16px;background:#0b1a2c;color:#8fa8b8;font-size:12px}',
      // Ecrã e registo: imagem à esquerda, características à direita.
      '#es-extra .ca-screen-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:48px;align-items:center;margin-top:32px}',
      '#es-extra .ca-screen img{display:block;width:100%;height:auto;border-radius:18px;box-shadow:var(--es-shadow)}',
      '#es-extra .ca-screen-grid .es-feats{margin-top:0}',
      // Configuração: dois módulos, tabela de acessórios e trolley.
      '#es-extra .ca-models{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:34px}',
      '#es-extra .ca-model{display:flex;flex-direction:column;overflow:hidden;border:1px solid var(--es-line);border-radius:18px;background:#fff;color:inherit;box-shadow:var(--es-shadow);transition:.2s ease}',
      '#es-extra a.ca-model:hover{transform:translateY(-4px);border-color:#9fd7ea}',
      '#es-extra .ca-model-img{display:flex;align-items:center;justify-content:center;height:230px;background:#f4f8fa}',
      '#es-extra .ca-model-img img{display:block;width:100%;height:100%;object-fit:cover}',
      '#es-extra .ca-model-dark{background:linear-gradient(160deg,#433535,#976569)}',
      '#es-extra .ca-model-dark img{object-fit:contain}',
      '#es-extra .ca-model-body{display:flex;flex:1;flex-direction:column;padding:22px 24px 24px}',
      '#es-extra .ca-code{color:#087fa8;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}',
      '#es-extra .ca-model h3{margin:8px 0 8px;font-family:Montserrat,sans-serif;font-size:19px;font-weight:700;color:var(--es-text)}',
      '#es-extra .ca-model p{color:#617581;font-size:14px;line-height:1.65}',
      '#es-extra .ca-tags{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}',
      '#es-extra .ca-tags span{padding:5px 11px;border-radius:999px;background:#e8f6fa;color:#00527f;font-size:12px;font-weight:700}',
      '#es-extra .ca-more{margin-top:auto;padding-top:14px;color:#005a85;font-style:normal;font-size:13px;font-weight:700}',
      '#es-extra .ca-acc-row{display:grid;grid-template-columns:minmax(0,2fr) minmax(0,1fr);gap:20px;margin-top:20px}',
      '#es-extra .ca-box{padding:26px 28px;border:1px solid var(--es-line);border-radius:18px;background:#fff;box-shadow:var(--es-shadow)}',
      '#es-extra .ca-box>h3{margin-bottom:10px;font-family:Montserrat,sans-serif;font-size:19px;font-weight:700;color:var(--es-text)}',
      '#es-extra .ca-trolley{display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center}',
      '#es-extra .ca-trolley img{display:block;width:auto;max-height:250px}',
      '#es-extra .ca-trolley figcaption{margin-top:12px}',
      '#es-extra .ca-trolley span{display:block;color:#087fa8;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}',
      '#es-extra .ca-trolley strong{display:block;margin-top:5px;font-family:Montserrat,sans-serif;font-size:15px;color:var(--es-text)}',
      '#es-extra .ca-trolley em{display:block;margin-top:4px;color:var(--es-muted);font-style:normal;font-size:12px}',
      // Tabelas (acessórios e ficha técnica). A loja estiliza tabelas: tudo explícito aqui.
      '#es-extra table{width:100%;border-collapse:collapse;border:0;background:transparent}',
      '#es-extra th,#es-extra td{padding:12px 0;border:0;border-bottom:1px solid var(--es-line);background:transparent;vertical-align:top;text-align:left;font-size:14px;line-height:1.5}',
      '#es-extra tr:last-child th,#es-extra tr:last-child td{border-bottom:0}',
      '#es-extra th{width:42%;padding-right:16px;color:#4c6371;font-family:Montserrat,sans-serif;font-weight:600}',
      '#es-extra td{color:var(--es-text)}',
      '#es-extra td small{display:block;margin-top:3px;color:var(--es-muted);font-size:12px;line-height:1.5}',
      '#es-extra .ca-spec-cols{display:grid;grid-template-columns:1fr 1fr;gap:0 56px}',
      '#es-extra .ca-spec-ess th{width:46%}',
      '#es-extra .ca-ficha h4{margin:22px 0 4px;color:#087fa8;font-family:Montserrat,sans-serif;font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase}',
      '#es-extra .ca-ficha[hidden]{display:none}',
      '#es-extra .ca-ficha{margin-top:8px}',
      // Botão no fim da ficha. Tudo explícito: a loja dá estilo aos botões.
      '#es-extra .ca-ficha-btn{display:flex;align-items:center;justify-content:center;gap:12px;width:100%;max-width:none;height:auto;min-height:0;margin:18px 0 0;padding:18px 0 2px;border:0;border-top:1px solid var(--es-line);border-radius:0;background:transparent;box-shadow:none;cursor:pointer;color:#005a85;font-family:"Plus Jakarta Sans",Arial,sans-serif;font-size:14px;font-weight:700;text-transform:none;letter-spacing:normal}',
      '#es-extra .ca-ficha-btn:after{content:"";flex:none;width:8px;height:8px;border-right:2px solid currentColor;border-bottom:2px solid currentColor;transform:rotate(45deg) translateY(-3px);transition:transform .2s ease}',
      '#es-extra .ca-ficha-btn[aria-expanded="true"]:after{transform:rotate(-135deg) translateY(-1px)}',
      '#es-extra .ca-ficha-btn:hover,#es-extra .ca-ficha-btn:focus,#es-extra .ca-ficha-btn:active{background:transparent;color:#087fa8;box-shadow:none;outline:0}',
      '#es-extra .ca-ficha-btn:hover span{text-decoration:underline;text-underline-offset:3px}',
      '#es-extra .ca-ficha-btn:focus-visible{outline:2px solid #087fa8;outline-offset:3px;border-radius:4px}',
      '#es-extra .ca-fechar,#es-extra .ca-ficha-btn[aria-expanded="true"] .ca-abrir{display:none}',
      '#es-extra .ca-ficha-btn[aria-expanded="true"] .ca-fechar{display:inline}',
      '#es-extra .ca-docs{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:20px}',
      '#es-extra .ca-docs span{display:block;color:#087fa8;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}',
      '#es-extra .ca-docs strong{display:block;margin-top:6px;font-family:Montserrat,sans-serif;font-size:16px;line-height:1.35;color:var(--es-text)}',
      '#es-extra .ca-docs em{display:block;margin-top:8px;color:#005a85;font-style:normal;font-size:13px;font-weight:700}',
      '#es-extra .ca-docs p{margin-top:8px;color:#617581;font-size:14px;line-height:1.65}',
      '#es-extra a.ca-box{color:inherit;transition:.2s ease}',
      '#es-extra a.ca-box:hover{transform:translateY(-3px);border-color:#9fd7ea}',
      // Relacionados
      '#es-extra .ca-rel{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px;margin-top:34px}',
      '#es-extra .ca-rel .ca-model-img{height:200px;background:#fff;padding:16px}',
      '#es-extra .ca-rel .ca-model-img img{object-fit:contain}',
      '#es-extra .ca-rel h3{font-size:16px;line-height:1.4}',
      // ---- Descrição curta ----
      '[data-es-desc]{font-family:"Plus Jakarta Sans",Arial,sans-serif;color:#173043;font-size:15px;line-height:1.7;margin:14px 0}',
      '[data-es-desc] p,[data-es-desc] li,[data-es-desc] strong{color:#173043}',
      '[data-es-desc] p{margin:0 0 12px;font-size:15px}',
      '[data-es-desc] ul{margin:0 0 12px;padding-left:20px;list-style:disc}',
      '[data-es-desc] li{margin:0 0 4px}',
      // A loja empurra o rodapé para o fundo da janela; dentro da moldura (que já tem a altura certa)
      // isso cria um espaço vazio cada vez maior. Aqui não é preciso.
      '#grid-wrap-footer{margin-top:0!important}',
      // Botão "Voltar atrás" da loja (history.go(-1)): removido, como nas outras fichas; dentro da moldura não funciona bem.
      '.item-collection-detail a.amore-pdetails,.item-collection-detail p:has(> a.amore-pdetails){display:none}',
      '@media (max-width:991px){#es-extra .es-grid2,#es-extra .ca-wifi,#es-extra .ca-screen-grid,#es-extra .ca-acc-row,#es-extra .ca-spec-cols{grid-template-columns:1fr;gap:28px}#es-extra .ca-spec-cols{gap:0}#es-extra .ca-spec-cols table+table tr:first-child th,#es-extra .ca-spec-cols table+table tr:first-child td{border-top:1px solid var(--es-line)}#es-extra .es-cards,#es-extra .ca-rel{grid-template-columns:1fr 1fr}#es-extra .es-soft,#es-extra .es-dark{padding:44px 24px}#es-extra .ca-photo{margin-top:0}}',
      '@media (max-width:820px){#es-extra .es-cards,#es-extra .ca-models,#es-extra .ca-docs,#es-extra .ca-rel{grid-template-columns:1fr}}',
      '@media (max-width:620px){#es-extra .es-sec{padding:44px 0}#es-extra .ca-box{padding:22px 18px}#es-extra th{width:44%}#es-extra .ca-model-img{height:200px}}'
    ].join('\n');

    // ---------- Ícones (os mesmos símbolos da cardiotocografo-edan-f15-air.html) ----------
    var icons = `<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <defs>
    <clipPath id="nt-half-right"><rect x="24" y="0" width="24" height="48"/></clipPath>
    <symbol id="sd-i-fhr" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M24 43 C14 35.5 4 28 4 17.5 C4 10.5 9.3 5.5 15.5 5.5 C19.3 5.5 22.3 7.6 24 10.6 C25.7 7.6 28.7 5.5 32.5 5.5 C38.7 5.5 44 10.5 44 17.5 C44 28 34 35.5 24 43 Z"/>
      <path class="nt-i-l" clip-path="url(#nt-half-right)" d="M24 43 C14 35.5 4 28 4 17.5 C4 10.5 9.3 5.5 15.5 5.5 C19.3 5.5 22.3 7.6 24 10.6 C25.7 7.6 28.7 5.5 32.5 5.5 C38.7 5.5 44 10.5 44 17.5 C44 28 34 35.5 24 43 Z"/>
      <path class="es-i-sw" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round" d="M7 22 H15.5 L19 15 L24 29 L28 19 L30.5 22 H41"/>
    </symbol>
    <symbol id="mi-i-gauge" viewBox="0 0 48 48">
      <circle class="nt-i-d" cx="24" cy="25" r="20"/>
      <path class="nt-i-l" d="M24 25 L24 9 A16 16 0 0 1 39.2 20 Z"/>
      <path class="es-i-sw" stroke-width="2.6" stroke-linecap="round" d="M11 25 H14 M24 12 V15 M37 25 H34 M14.8 15.8 L16.9 17.9"/>
      <path class="es-i-sw" stroke-width="3.6" stroke-linecap="round" d="M24 25 L32.5 15.5"/>
      <circle class="nt-i-w" cx="24" cy="25" r="3.6"/>
      <rect class="nt-i-l" x="16" y="33" width="16" height="5" rx="2.5"/>
    </symbol>
    <symbol id="nt-i-move" viewBox="0 0 48 48">
      <circle class="nt-i-d" cx="12" cy="36" r="8"/>
      <circle class="nt-i-w" cx="12" cy="36" r="3"/>
      <circle class="nt-i-d" cx="20.5" cy="27.5" r="2.3"/>
      <circle class="nt-i-d" cx="27.5" cy="20.5" r="2.3"/>
      <circle class="nt-i-l" cx="36" cy="12" r="8"/>
      <circle class="nt-i-w" cx="36" cy="12" r="3"/>
    </symbol>
    <symbol id="nt-i-target" viewBox="0 0 48 48">
      <rect class="nt-i-d" x="22.25" y="2" width="3.5" height="8" rx="1.75"/>
      <rect class="nt-i-d" x="22.25" y="38" width="3.5" height="8" rx="1.75"/>
      <rect class="nt-i-d" x="2" y="22.25" width="8" height="3.5" rx="1.75"/>
      <rect class="nt-i-d" x="38" y="22.25" width="8" height="3.5" rx="1.75"/>
      <circle class="nt-i-d" cx="24" cy="24" r="15"/>
      <circle class="nt-i-w" cx="24" cy="24" r="10"/>
      <circle class="nt-i-l" cx="24" cy="24" r="6"/>
    </symbol>
    <symbol id="mi-i-wifi" viewBox="0 0 48 48">
      <path class="es-i-sl" stroke-width="3.6" d="M8 14 a23 23 0 0 1 32 0"/>
      <path class="es-i-sd" stroke-width="3.6" d="M14 20 a14.5 14.5 0 0 1 20 0"/>
      <circle class="nt-i-d" cx="24" cy="34" r="12"/>
      <path class="nt-i-l" clip-path="url(#nt-half-right)" d="M24 22 a12 12 0 0 1 0 24 Z"/>
      <circle class="nt-i-w" cx="24" cy="34" r="4"/>
    </symbol>
    <symbol id="mi-i-battery" viewBox="0 0 48 48">
      <rect class="nt-i-d" x="12" y="5" width="24" height="33" rx="4"/>
      <rect class="nt-i-d" x="19" y="2" width="10" height="5" rx="1.5"/>
      <rect class="nt-i-l" x="12" y="24" width="24" height="14" rx="4"/>
      <rect class="nt-i-l" x="12" y="24" width="24" height="5"/>
      <path class="nt-i-w" d="M26.5 9 L17.5 23 H23 L21 34 L30.5 19.5 H25 Z"/>
      <rect class="nt-i-l" x="6" y="41" width="36" height="5" rx="2.5"/>
    </symbol>
    <symbol id="nt-i-chip" viewBox="0 0 48 48">
      <rect class="nt-i-d" x="15.5" y="4" width="3" height="7" rx="1.5"/><rect class="nt-i-d" x="22.5" y="4" width="3" height="7" rx="1.5"/><rect class="nt-i-d" x="29.5" y="4" width="3" height="7" rx="1.5"/>
      <rect class="nt-i-d" x="15.5" y="37" width="3" height="7" rx="1.5"/><rect class="nt-i-d" x="22.5" y="37" width="3" height="7" rx="1.5"/><rect class="nt-i-d" x="29.5" y="37" width="3" height="7" rx="1.5"/>
      <rect class="nt-i-d" x="4" y="15.5" width="7" height="3" rx="1.5"/><rect class="nt-i-d" x="4" y="22.5" width="7" height="3" rx="1.5"/><rect class="nt-i-d" x="4" y="29.5" width="7" height="3" rx="1.5"/>
      <rect class="nt-i-d" x="37" y="15.5" width="7" height="3" rx="1.5"/><rect class="nt-i-d" x="37" y="22.5" width="7" height="3" rx="1.5"/><rect class="nt-i-d" x="37" y="29.5" width="7" height="3" rx="1.5"/>
      <rect class="nt-i-d" x="9" y="9" width="30" height="30" rx="5"/>
      <rect class="nt-i-w" x="15" y="15" width="18" height="18" rx="2.5"/>
      <path class="nt-i-l" d="M26.5 16.5 L18.5 25.5 H23.5 L21.5 31.5 L29.5 22.5 H24.5 Z"/>
    </symbol>
    <symbol id="sd-i-drop" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M24 3 C30 12 37 19.5 37 27.5 a13 13 0 0 1 -26 0 C11 19.5 18 12 24 3 Z"/>
      <path class="nt-i-l" clip-path="url(#nt-half-right)" d="M24 3 C30 12 37 19.5 37 27.5 a13 13 0 0 1 -26 0 C11 19.5 18 12 24 3 Z"/>
      <path class="es-i-sw" stroke-width="3" stroke-linecap="round" d="M17.5 28 a6.5 6.5 0 0 0 6.5 6.5"/>
      <path class="es-i-sl" stroke-width="3" d="M4 45 c3 -2.5 5 -2.5 8 0 s5 2.5 8 0 s5 -2.5 8 0 s5 2.5 8 0 s5 -2.5 8 0"/>
    </symbol>
    <symbol id="nt-i-fragile" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M24 3.5 L40.5 9.5 V23 C40.5 33 33.5 40.8 24 44.5 C14.5 40.8 7.5 33 7.5 23 V9.5 Z"/>
      <path class="nt-i-l" clip-path="url(#nt-half-right)" d="M24 3.5 L40.5 9.5 V23 C40.5 33 33.5 40.8 24 44.5 C14.5 40.8 7.5 33 7.5 23 V9.5 Z"/>
      <rect class="nt-i-w" x="21.5" y="12" width="5" height="15" rx="2.5"/>
      <circle class="nt-i-w" cx="24" cy="33" r="3"/>
    </symbol>
    <symbol id="sd-i-auto" viewBox="0 0 48 48">
      <circle class="nt-i-d" cx="24" cy="24" r="16"/>
      <path class="es-i-sw" stroke-width="3.6" stroke-linecap="round" d="M18.5 18.5 a8 8 0 1 0 11 0 M24 14 V23"/>
      <path class="es-i-sl" stroke-width="3.6" d="M24 3 a21 21 0 1 1 -18.2 10.5"/>
      <path class="nt-i-l" d="M2 11 L10.5 9 L8.5 17.5 Z"/>
    </symbol>
    <symbol id="nt-i-img" viewBox="0 0 48 48">
      <rect class="nt-i-d" x="3" y="6" width="42" height="29" rx="4.5"/>
      <rect class="nt-i-w" x="7.5" y="10.5" width="33" height="20" rx="2"/>
      <path class="nt-i-l" d="M24 12.5 L32.5 26.5 Q24 30.5 15.5 26.5 Z"/>
      <rect class="nt-i-d" x="21" y="35" width="6" height="5"/>
      <rect class="nt-i-d" x="14" y="39" width="20" height="4.5" rx="2.25"/>
    </symbol>
    <symbol id="mi-i-trace" viewBox="0 0 48 48">
      <rect class="nt-i-d" x="5" y="4" width="38" height="40" rx="4"/>
      <rect class="nt-i-l" x="5" y="25" width="38" height="19" rx="4"/>
      <rect class="nt-i-l" x="5" y="25" width="38" height="6"/>
      <path class="es-i-sw" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" d="M10 15 L15 12 L19 17 L23 10 L27 16 L31 13 L38 15"/>
      <path class="es-i-sd" stroke-width="3" d="M10 39 C16 39 17 30 22 30 C27 30 28 39 34 39 H38"/>
    </symbol>
    <symbol id="mi-i-bell" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M24 5 C31.5 5 36 11 36 18.5 V27 L41 34 H7 L12 27 V18.5 C12 11 16.5 5 24 5 Z"/>
      <path class="nt-i-l" clip-path="url(#nt-half-right)" d="M24 5 C31.5 5 36 11 36 18.5 V27 L41 34 H7 L12 27 V18.5 C12 11 16.5 5 24 5 Z"/>
      <circle class="nt-i-l" cx="24" cy="40" r="5"/>
      <path class="es-i-sw" stroke-width="3" stroke-linecap="round" d="M17 18 a7 7 0 0 1 5 -6"/>
      <rect class="nt-i-d" x="21" y="2" width="6" height="5" rx="2"/>
    </symbol>
    <symbol id="nt-i-clinic" viewBox="0 0 48 48">
      <path class="nt-i-l" d="M7 5 H41 a2 2 0 0 1 2 2 V14 a4.75 4.75 0 0 1 -9.5 0 a4.75 4.75 0 0 1 -9.5 0 a4.75 4.75 0 0 1 -9.5 0 a4.75 4.75 0 0 1 -9.5 0 V7 a2 2 0 0 1 2 -2 Z"/>
      <rect class="nt-i-d" x="8" y="21" width="32" height="19"/>
      <rect class="nt-i-w" x="12" y="27" width="8" height="13"/>
      <rect class="nt-i-w" x="27.5" y="24.5" width="4" height="11"/>
      <rect class="nt-i-w" x="24" y="28" width="11" height="4"/>
      <rect class="nt-i-d" x="4" y="40" width="40" height="3.5" rx="1.75"/>
    </symbol>
  </defs>
</svg>`;
    var ico = function (id) { return '<div class="es-ico"><svg aria-hidden="true"><use href="#' + id + '"/></svg></div>'; };

    // ---------- Descrição curta (substitui o texto "Ecrã tátil de 15,6”... Monitorização US e TOCO...") ----------
    var DESC_CHAVE = 'monitorização us e toco';   // texto que identifica o bloco da descrição original
    var descHtml = `
      <p>Cardiotocógrafo da EDAN com <strong>transdutores sem fios</strong> e ecrã tátil de 15,6″, para a monitorização fetal com a mãe livre de cabos.</p>
      <ul>
        <li>Frequência cardíaca fetal por ultrassons (até três, conforme a configuração) e contrações (TOCO)</li>
        <li>Frequência cardíaca materna no próprio transdutor TOCO, com verificação de sinais sobrepostos (SOV)</li>
        <li>Movimentos fetais automáticos e impressora térmica integrada</li>
        <li>Transdutores à prova de água (IP68), com <strong>8 h ou mais</strong> de autonomia e mais de 20 m de alcance</li>
        <li>Opções: monitorização materna (PNI, SpO2 e pulso) e monitorização interna (DECG e IUP)</li>
      </ul>`;

    // ---------- Secções (entram por baixo da ficha da loja, antes do rodapé) ----------
    var LOJA = 'https://www.speculum.pt/pt/produtos/394-cardiotocografos/';
    var html = `
      <div id="es-extra">
        ${icons}
        <section class="es-sec" aria-labelledby="ca-caracteristicas">
          <div class="es-grid2">
            <div>
              <span class="es-kicker">Características</span>
              <h2 class="es-title" id="ca-caracteristicas">O bem-estar do bebé, acompanhado minuto a minuto.</h2>
              <p class="es-lead">O F15 Air faz a cardiotocografia externa: o transdutor de ultrassons capta a frequência cardíaca fetal e o transdutor TOCO as contrações, com a mãe livre de cabos. O monitor tem canais para até três frequências cardíacas fetais (FHR1, FHR2 e FHR3), conforme a configuração.</p>
              <div class="es-feats">
                <div class="es-feat">${ico('sd-i-fhr')}<div><h3>Frequência cardíaca fetal</h3><p>Doppler pulsado de 1 MHz com autocorrelação. Mede de 50 a 240 bpm, com resolução de 1 bpm e exatidão de ±2 bpm, e tem alarme de FCF. O algoritmo de desmodulação IQ da EDAN evita que a FCF apareça a dobrar ou a metade.</p></div></div>
                <div class="es-feat">${ico('mi-i-gauge')}<div><h3>Contrações e frequência materna, no mesmo transdutor</h3><p>O transdutor TOCO mede as contrações numa escala relativa de 0 a 100, com zero automático ou manual. Com uma manga de elétrodo de ECG reutilizável, mede ao mesmo tempo a frequência cardíaca materna (MHR).</p></div></div>
                <div class="es-feat">${ico('nt-i-move')}<div><h3>Movimentos fetais automáticos</h3><p>Deteção por Doppler pulsado (AFM), registada como traçado ou como marca preta. Os movimentos também se podem marcar à mão. Contagem de 0 a 999.</p></div></div>
                <div class="es-feat">${ico('nt-i-target')}<div><h3>Sinais sobrepostos (SOV)</h3><p>Com a frequência materna medida, o monitor verifica se o sinal da mãe e o do bebé se sobrepõem, para não confundir uma frequência com a outra e evitar intervenções desnecessárias. O aviso fica marcado no registo.</p></div></div>
              </div>
            </div>
            <div class="ca-photo-wrap">
              <figure class="ca-photo"><img src="${IMG}f15air-toco-mhr.jpg" alt="Transdutor TOCO sem fios da EDAN, com o pequeno ecrã no topo e a marcação IP68 TOCO&amp;MECG" width="500" height="630" loading="lazy"></figure>
              <p class="es-caption">O transdutor TOCO sem fios, que mede as contrações e a frequência cardíaca materna. O pequeno ecrã mostra o estado da ligação e da bateria. Imagem EDAN.</p>
            </div>
          </div>
        </section>

        <section class="es-dark" aria-labelledby="ca-sem-fios">
          <div class="ca-wifi">
            <div class="ca-wifi-txt">
              <h2 class="es-title" id="ca-sem-fios">Sem fios, do princípio ao fim.</h2>
              <p>Os transdutores enviam os dados ao monitor por Wi-Fi, e a mãe fica livre de cabos durante a monitorização.</p>
              <p>Se a ligação falhar, os transdutores guardam até 15 minutos de dados e entregam-nos ao monitor quando ela volta.</p>
            </div>
            <figure class="ca-wifi-img"><img src="${IMG}f15air-sem-fios.jpg" alt="Monitor EDAN F15 Air com as curvas no ecrã e um transdutor sem fios a enviar o sinal por Wi-Fi" width="1230" height="620" loading="lazy"><figcaption>Imagem EDAN.</figcaption></figure>
          </div>
          <div class="es-cards">
            <article class="es-card">${ico('mi-i-wifi')}<h3>A mãe pode mexer-se</h3><p>Wi-Fi 802.11 b/g/n, a 2,4 GHz, com mais de 20 m de alcance em linha de vista. No interior, o alcance depende das paredes e dos materiais.</p></article>
            <article class="es-card">${ico('mi-i-battery')}<h3>Carregam na doca</h3><p>Carregamento sem fios. Cada transdutor funciona 8 horas ou mais e carrega por completo em 5 horas ou menos (90% em 3,5 horas).</p></article>
            <article class="es-card">${ico('nt-i-chip')}<h3>Reconhecidos sozinhos</h3><p>Ao voltar à doca, o transdutor sem fios é identificado automaticamente. O desenho sem peças metálicas torna-o mais durável e seguro.</p></article>
            <article class="es-card">${ico('sd-i-drop')}<h3>À prova de água</h3><p>Os transdutores de ultrassons e TOCO são IP68: aguentam 24 horas debaixo de água a 1,1 m de profundidade.</p></article>
            <article class="es-card">${ico('nt-i-fragile')}<h3>Resistentes a quedas</h3><p>Cada transdutor pesa até 150 g e aguenta pelo menos três quedas de 1,5 m em betão, só com danos estéticos.</p></article>
            <article class="es-card">${ico('sd-i-auto')}<h3>Também sem corrente</h3><p>O monitor tem bateria de iões de lítio, com 2 horas ou mais de funcionamento. Liga-se à rede de 100 a 240 V.</p></article>
          </div>
        </section>

        <section class="es-sec" aria-labelledby="ca-registo">
          <span class="es-kicker">Ecrã e registo</span>
          <h2 class="es-title" id="ca-registo">Tudo no ecrã, tudo no papel.</h2>
          <p class="es-lead">O ecrã mostra os vários canais lado a lado. A impressora regista as curvas com as marcas e os alarmes, e o monitor liga-se ao sistema de informação do hospital.</p>
          <div class="ca-screen-grid">
            <figure class="ca-screen">
              <img src="${IMG}f15air-ecra.jpg" alt="Monitor EDAN F15 Air visto de frente, com as curvas de três frequências cardíacas fetais, a pressão intrauterina, o ECG e os parâmetros maternos no ecrã" width="960" height="800" loading="lazy">
              <figcaption class="es-caption">Ecrã com três frequências cardíacas fetais, pressão intrauterina e parâmetros maternos (configuração com as opções). Imagem EDAN.</figcaption>
            </figure>
            <div class="es-feats">
              <div class="es-feat">${ico('nt-i-img')}<div><h3>Ecrã tátil de 15,6″</h3><p>LCD a cores, Full HD (1920 × 1080), em formato 16:9, com visualização multicanal. Segundo a EDAN, qualquer tarefa faz-se em dois passos.</p></div></div>
              <div class="es-feat">${ico('mi-i-trace')}<div><h3>Impressora térmica integrada</h3><p>Papel em Z de 150 ou 152 mm, compatível com o papel das impressoras GE e Philips. Regista a 1, 2 ou 3 cm/min e imprime os traçados guardados até 15 mm/s.</p></div></div>
              <div class="es-feat">${ico('mi-i-bell')}<div><h3>Um registo completo</h3><p>Curvas de FHR1/DFHR, FHR2, FHR3 e TOCO/IUP, movimentos fetais, eventos com anotação, alarmes e, quando medidos, os parâmetros maternos.</p></div></div>
              <div class="es-feat">${ico('nt-i-clinic')}<div><h3>Ligado ao hospital</h3><p>HL7 e GDT para o sistema de informação, exportação por Ethernet ou USB e ligação à central MFM-CNS da EDAN. Portas: 2 USB 2.0, RJ45, HDMI e DB15.</p></div></div>
            </div>
          </div>
        </section>

        <section class="es-soft" aria-labelledby="ca-configuracao">
          <span class="es-kicker">Configuração</span>
          <h2 class="es-title" id="ca-configuracao">Comece pelo essencial, junte o que precisar.</h2>
          <p class="es-lead">A versão base faz a monitorização fetal externa. A monitorização materna, a interna e o terceiro canal fetal dependem da configuração e dos módulos instalados.</p>
          <div class="ca-models">
            <a class="ca-model" href="${LOJA}54094-modulo-monit-interna-edan-f15-air" target="_top">
              <div class="ca-model-img"><img src="${IMG}f15-monit-interna-acessorios.jpg" alt="" width="1568" height="552" loading="lazy"></div>
              <div class="ca-model-body">
                <span class="ca-code">ED0204246841 · opção</span>
                <h3>Módulo de monitorização interna</h3>
                <p>ECG fetal direto (DECG), de 30 a 240 bpm com exatidão de ±1 bpm, e pressão intrauterina (IUP), de 0 a 100 mmHg. Usa elétrodos em espiral fetal e cateteres de pressão intrauterina.</p>
                <div class="ca-tags"><span>DECG</span><span>IUP</span></div>
                <em class="ca-more">Ver detalhes →</em>
              </div>
            </a>
            <article class="ca-model">
              <div class="ca-model-img ca-model-dark"><img src="${IMG}f15air-modulo-materno.jpg" alt="" width="524" height="620" loading="lazy"></div>
              <div class="ca-model-body">
                <span class="ca-code">ED0204245670 · opção</span>
                <h3>Módulo de monitorização materna</h3>
                <p>Pressão arterial não invasiva (PNI), SpO2 e pulso. É um aparelho sem fios que a mãe leva com ela, por isso pode andar e mudar de posição durante a monitorização.</p>
                <div class="ca-tags"><span>PNI</span><span>SpO2</span><span>Pulso</span></div>
              </div>
            </article>
          </div>
          <div class="ca-acc-row">
            <div class="ca-box">
              <h3>Transdutores e acessórios do F15 Air</h3>
              <table><tbody>
                <tr><th scope="row">ED0201214594</th><td>Sonda FHR sem fios<small>Ultrassons, para a frequência cardíaca fetal</small></td></tr>
                <tr><th scope="row">ED0201214595</th><td>Sonda TOCO sem fios, com MHR<small>Contrações e, com a manga de elétrodo de ECG, a frequência cardíaca materna</small></td></tr>
                <tr><th scope="row">ED0201216229</th><td>Suporte externo para sondas sem fios</td></tr>
                <tr><th scope="row">ED8362002271</th><td>Trolley para cardiotocógrafo<small>Serve também os EDAN F3, F6, F9 e F12</small></td></tr>
              </tbody></table>
            </div>
            <figure class="ca-box ca-trolley">
              <img src="${IMG}f15air-trolley.jpg" alt="Cardiotocógrafo EDAN F15 Air num trolley com rodas e pega, com os transdutores sem fios na doca" width="655" height="1200" loading="lazy">
              <figcaption><span>Trolley</span><strong>O F15 Air num trolley da EDAN</strong><em>Imagem EDAN.</em></figcaption>
            </figure>
          </div>
        </section>

        <section class="es-sec" aria-labelledby="ca-especificacoes">
          <span class="es-kicker">Especificações</span>
          <h2 class="es-title" id="ca-especificacoes">Cardiotocógrafo EDAN F15 Air.</h2>
          <div class="ca-box" style="margin-top:28px">
            <h3>Ficha do produto</h3>
            <div class="ca-spec-cols ca-spec-ess">
              <table><tbody>
                <tr><th scope="row">Referência Speculum</th><td>ED8362461024</td></tr>
                <tr><th scope="row">Ecrã</th><td>Tátil a cores de 15,6″, 1920 × 1080</td></tr>
                <tr><th scope="row">Dimensões / peso</th><td>389 × 296 × 82,5 mm / ≤ 8,0 kg</td></tr>
                <tr><th scope="row">Alimentação</th><td>100 a 240 V~<small>Bateria do monitor: ≥ 2 h</small></td></tr>
              </tbody></table>
              <table><tbody>
                <tr><th scope="row">FCF por ultrassons</th><td>50 a 240 bpm, ±2 bpm</td></tr>
                <tr><th scope="row">TOCO e MHR</th><td>No mesmo transdutor sem fios</td></tr>
                <tr><th scope="row">Transdutores sem fios</th><td>Wi-Fi, &gt; 20 m; ≥ 8 h; IP68</td></tr>
                <tr><th scope="row">Impressora</th><td>Térmica, papel de 150/152 mm<small>1, 2 ou 3 cm/min</small></td></tr>
              </tbody></table>
            </div>
            <div class="ca-ficha" id="ca-ficha-completa" hidden>
              <div class="ca-spec-cols">
                <div>
                  <h4>Geral</h4>
                  <table><tbody>
                    <tr><th scope="row">Referência Speculum</th><td>ED8362461024</td></tr>
                    <tr><th scope="row">Fabricante</th><td>EDAN Instruments, Inc., Shenzhen, China</td></tr>
                    <tr><th scope="row">Ecrã</th><td>LCD tátil a cores de 15,6″<small>1920 × 1080 píxeis</small></td></tr>
                    <tr><th scope="row">Dimensões</th><td>389 × 296 × 82,5 mm<small>Profundidade × largura × altura</small></td></tr>
                    <tr><th scope="row">Peso</th><td>≤ 8,0 kg</td></tr>
                    <tr><th scope="row">Alimentação</th><td>100 a 240 V~, 50/60 Hz</td></tr>
                    <tr><th scope="row">Bateria do monitor</th><td>Iões de lítio, 10,8 V, 5100 mAh<small>≥ 2 h de funcionamento; carga completa em ≤ 7 h (90% em ≤ 5 h)</small></td></tr>
                    <tr><th scope="row">Ligações</th><td>2 USB 2.0, RJ45, HDMI e DB15<small>HL7/GDT; exportação por Ethernet ou USB; central MFM-CNS</small></td></tr>
                    <tr><th scope="row">Unidades por embalagem</th><td>1</td></tr>
                  </tbody></table>
                  <h4>Monitorização fetal</h4>
                  <table><tbody>
                    <tr><th scope="row">FCF por ultrassons</th><td>50 a 240 bpm<small>Resolução 1 bpm, exatidão ±2 bpm</small></td></tr>
                    <tr><th scope="row">Transdutor de ultrassons</th><td>Doppler pulsado de 1 MHz, com autocorrelação</td></tr>
                    <tr><th scope="row">TOCO externo</th><td>Escala relativa de 0 a 100<small>Resolução 1%; zero automático ou manual</small></td></tr>
                    <tr><th scope="row">Frequência materna (MHR)</th><td>No transdutor TOCO, com a manga de elétrodo de ECG<small>Com verificação de sinais sobrepostos (SOV)</small></td></tr>
                    <tr><th scope="row">Movimentos fetais</th><td>Automáticos (AFM) ou manuais<small>Contagem de 0 a 999</small></td></tr>
                    <tr><th scope="row">DECG e IUP</th><td>Com o módulo de monitorização interna</td></tr>
                  </tbody></table>
                </div>
                <div>
                  <h4>Registo</h4>
                  <table><tbody>
                    <tr><th scope="row">Impressora</th><td>Térmica, matricial</td></tr>
                    <tr><th scope="row">Papel</th><td>Em Z, de 150 ou 152 mm<small>Compatível com o papel GE e Philips</small></td></tr>
                    <tr><th scope="row">Velocidade</th><td>1, 2 ou 3 cm/min<small>Traçados guardados: até 15 mm/s</small></td></tr>
                    <tr><th scope="row">Escala da FCF</th><td>20 bpm/cm (internacional) ou 30 bpm/cm (americana)</td></tr>
                  </tbody></table>
                  <h4>Transdutores sem fios</h4>
                  <table><tbody>
                    <tr><th scope="row">Ligação ao monitor</th><td>Wi-Fi 802.11 b/g/n, 2,4 GHz<small>Alcance &gt; 20 m em linha de vista</small></td></tr>
                    <tr><th scope="row">Autonomia</th><td>≥ 8 h<small>Com a bateria nova e carregada; carga completa em ≤ 5 h</small></td></tr>
                    <tr><th scope="row">Carregamento</th><td>Sem fios, na doca do monitor</td></tr>
                    <tr><th scope="row">Dimensões / peso</th><td>91 × Ø76 × 20 mm / ≤ 150 g</td></tr>
                    <tr><th scope="row">Proteção</th><td>IP68 (ultrassons e TOCO)<small>24 h debaixo de água a 1,1 m; 3 quedas de 1,5 m em betão</small></td></tr>
                  </tbody></table>
                  <h4>Segurança e ambiente</h4>
                  <table><tbody>
                    <tr><th scope="row">Segurança elétrica</th><td>Classe I, com alimentação interna<small>Partes aplicadas tipo CF; SpO2, PNI e temperatura à prova de desfibrilhação</small></td></tr>
                    <tr><th scope="row">Proteção do monitor</th><td>IPX2<small>Com a gaveta da impressora fechada e sem montagem vertical na parede</small></td></tr>
                    <tr><th scope="row">Funcionamento</th><td>0 a +40 °C, humidade de 15% a 95% sem condensação</td></tr>
                    <tr><th scope="row">Normas</th><td>IEC 60601-1, -1-2, -1-8, -2-27, -2-37 e -2-49; IEC 80601-2-30; ISO 80601-2-56 e -2-61</td></tr>
                  </tbody></table>
                </div>
              </div>
            </div>
            <button type="button" class="ca-ficha-btn" aria-expanded="false" aria-controls="ca-ficha-completa"><span class="ca-abrir">Ver a ficha técnica completa</span><span class="ca-fechar">Ocultar a ficha técnica completa</span></button>
          </div>
          <div class="ca-docs">
            <a class="ca-box" href="https://www.speculum.pt/files/files/pdfs/ED8362461024%20%20%20%20%20%20.pdf" target="_blank" rel="noopener"><span>Ficha técnica · PDF</span><strong>Cardiotocógrafo EDAN F15 / F15 Air</strong><em>Abrir a ficha da Speculum →</em></a>
            <div class="ca-box"><span>Antes de encomendar</span><strong>Transdutores, módulos e consumíveis</strong><p>Escolha os transdutores sem fios e os módulos de que precisa. Os acessórios e consumíveis do ECG fetal direto e da pressão intrauterina têm de corresponder à configuração instalada. A Speculum ajuda a montar a sua.</p></div>
          </div>
        </section>

        <section class="es-soft" aria-labelledby="ca-relacionados">
          <span class="es-kicker">Relacionados</span>
          <h2 class="es-title" id="ca-relacionados">Outros cardiotocógrafos EDAN.</h2>
          <p class="es-lead">Na mesma secção da loja: o F15 com sondas com fios e parâmetros maternos, o módulo de monitorização interna do F15 Air e o F9.</p>
          <div class="ca-rel">
            <a class="ca-model" href="${LOJA}54080-cardiotocografo-edan-f15-c-materna" target="_top">
              <div class="ca-model-img"><img src="${IMG}edan-f15-materno.jpg" alt="" width="957" height="811" loading="lazy"></div>
              <div class="ca-model-body"><h3>Cardiotocógrafo EDAN F15 com parâmetros maternos</h3><span class="ca-code">Ref. ED8362461025M</span><em class="ca-more">Ver detalhes →</em></div>
            </a>
            <a class="ca-model" href="${LOJA}54094-modulo-monit-interna-edan-f15-air" target="_top">
              <div class="ca-model-img"><img src="${IMG}f15-iup-cabo-cateter.jpg" alt="" width="1013" height="816" loading="lazy"></div>
              <div class="ca-model-body"><h3>Módulo de monitorização interna EDAN F15 Air</h3><span class="ca-code">Ref. ED0204246841</span><em class="ca-more">Ver detalhes →</em></div>
            </a>
            <a class="ca-model" href="${LOJA}43486-cardiotocografo-edan-f9-cmonitintmat" target="_top">
              <div class="ca-model-img"><img src="${IMG}edan-f9.jpg" alt="" width="975" height="1033" loading="lazy"></div>
              <div class="ca-model-body"><h3>Cardiotocógrafo EDAN F9 com monitorização interna e materna</h3><span class="ca-code">Ref. EDCTGF9EG</span><em class="ca-more">Ver detalhes →</em></div>
            </a>
          </div>
        </section>
      </div>`;

    // ---------- Altura da moldura ----------
    // Se a loja mostrar o cartão "Associado a:" por cima do fim do conteúdo (no computador),
    // reserva espaço por baixo dos Downloads para não tapar as nossas secções.
    function reserveRelated(doc) {
      var rel = doc.querySelector('.related-wrapper');
      var dl = doc.querySelector('.content-download');
      if (!rel || !dl) return;
      var absoluto = doc.defaultView.getComputedStyle(rel).position === 'absolute';
      var espaco = absoluto ? Math.max(rel.offsetHeight, 440) + 30 : 0;
      if (dl.getAttribute('data-es-pad') !== String(espaco)) {
        dl.style.paddingBottom = espaco ? espaco + 'px' : '';
        dl.setAttribute('data-es-pad', String(espaco));
      }
    }

    function adjustHeight() {
      try {
        var doc = frame.contentDocument;
        if (!doc || !doc.body) return;
        reserveRelated(doc);
        // Mede o body e não o documento: o documento nunca fica mais baixo do que a própria moldura,
        // e a moldura não voltaria a encolher depois de se fechar a ficha técnica completa.
        var h = Math.max(doc.body.scrollHeight, 700);
        frame.style.height = h + 'px';
      } catch (_) {}
    }

    function addHead(doc) {
      if (doc.getElementById('es-css')) return;
      var link = doc.createElement('link');
      link.rel = 'stylesheet'; link.href = FONTS; link.id = 'es-fonts';
      doc.head.appendChild(link);
      var style = doc.createElement('style');
      style.id = 'es-css';
      style.textContent = css;
      doc.head.appendChild(style);
    }

    // Botão "Ver a ficha técnica completa": fica no fim da ficha e abre/fecha o bloco que está por cima.
    // Ao fechar, volta ao início da ficha (a página que se desloca é esta janela, não a moldura).
    function bindFicha(extra) {
      var btn = extra.querySelector('.ca-ficha-btn');
      var ficha = extra.querySelector('.ca-ficha');
      if (!btn || !ficha || btn.getAttribute('data-es-ok')) return;
      btn.setAttribute('data-es-ok', '1');
      btn.addEventListener('click', function () {
        var abrir = ficha.hidden;
        ficha.hidden = !abrir;
        btn.setAttribute('aria-expanded', abrir ? 'true' : 'false');
        adjustHeight();
        if (!abrir) {
          var cartao = btn.parentNode.getBoundingClientRect().top;
          if (btn.ownerDocument !== document) cartao += frame.getBoundingClientRect().top;
          var topo = cartao + window.scrollY - 30;
          if (window.scrollY > topo) window.scrollTo(0, topo);
        }
      });
    }

    // Troca a descrição curta: o bloco .description dentro dos detalhes do produto
    // que contém o texto original. Devolve true se conseguiu (ou se já estava trocada).
    function replaceDescription(doc) {
      if (doc.querySelector('[data-es-desc]')) return true;
      var blocks = doc.querySelectorAll('.item-collection-detail .description');
      for (var i = 0; i < blocks.length; i++) {
        var t = (blocks[i].textContent || '').toLowerCase();
        if (t.indexOf(DESC_CHAVE) > -1 && !blocks[i].querySelector('form,.click-to-ask-information')) {
          blocks[i].innerHTML = descHtml;
          blocks[i].setAttribute('data-es-desc', '1');
          return true;
        }
      }
      return false;
    }

    // Troca a fotografia principal (é um fundo CSS; a da loja é pequena e tem marca de água)
    // pela fotografia oficial do F15 Air com os transdutores na doca.
    function replacePhoto(doc) {
      var ph = doc.querySelector('.detail-product-image');
      if (!ph || ph.getAttribute('data-es-photo')) return;
      ph.style.backgroundImage = 'url("' + IMG + 'edan-f15-air.jpg")';
      ph.style.backgroundSize = 'contain';
      ph.style.backgroundRepeat = 'no-repeat';
      ph.style.backgroundPosition = 'center';
      ph.setAttribute('data-es-photo', '1');
      ph.setAttribute('role', 'img');
      ph.setAttribute('aria-label', 'Cardiotocógrafo EDAN F15 Air com o ecrã tátil aberto e três transdutores sem fios encaixados na doca lateral');
    }

    // Substitui o conteúdo da secção "Especificações" da loja pelas nossas secções.
    // Esta ficha não tem essa secção: as nossas entram antes do rodapé.
    function placeInFrame(doc) {
      if (doc.getElementById('es-extra')) return true;
      var wrap = doc.createElement('div');
      wrap.innerHTML = html.trim();
      var extra = wrap.firstElementChild;
      var specs = doc.querySelector('.content-specifications .main-inner');
      if (specs) {
        specs.innerHTML = '';
        specs.appendChild(extra);
      } else {
        // Fica antes do bloco do rodapé (#grid-wrap-footer), e não dentro dele,
        // num fundo claro próprio (a loja tem modo escuro e o fundo da página fica escuro).
        var footer = doc.getElementById('grid-wrap-footer') || doc.querySelector('footer, .footer');
        if (!footer || !footer.parentNode) return false;
        var outer = doc.createElement('div');
        outer.className = 'kc-wrap';
        var inner = doc.createElement('div');
        inner.className = 'main-inner';
        inner.appendChild(extra);
        outer.appendChild(inner);
        footer.parentNode.insertBefore(outer, footer);
      }
      if (extra.getBoundingClientRect().height === 0) { extra.parentNode.removeChild(extra); return false; }
      bindFicha(extra);
      var imgs = extra.querySelectorAll('img');
      for (var i = 0; i < imgs.length; i++) {
        imgs[i].addEventListener('load', adjustHeight);
        imgs[i].addEventListener('error', adjustHeight);
      }
      return true;
    }

    // Plano B: a moldura não deixa mexer (ou foi bloqueada). Mostra o aviso e o conteúdo por baixo.
    function fallback() {
      aviso.style.display = 'block';
      if (document.getElementById('es-extra')) return;
      addHead(document);
      var wrap = document.createElement('div');
      wrap.style.cssText = 'max-width:1240px;margin:0 auto;padding:0 18px';
      wrap.innerHTML = html.trim();
      frame.parentNode.insertBefore(wrap, frame.nextSibling);
      bindFicha(wrap);
    }

    var enhanced = false;
    function enhance() {
      var doc, loc;
      try {
        doc = frame.contentDocument;
        loc = frame.contentWindow.location;
        if (!doc || !doc.body) throw new Error('Página não acessível');
      } catch (err) {
        console.warn('Ficha da loja não acessível; a mostrar o conteúdo por baixo:', err);
        fallback();
        return;
      }

      // Correção: se o visitante foi para outra página dentro da moldura, a janela acompanha-o.
      if (loc.pathname.indexOf(PRODUTO_ID) === -1) {
        var destino = loc.href.replace(/([?&])embed=1(&|$)/, '$1').replace(/[?&]$/, '');
        window.location.href = destino;
        return;
      }

      // Página bloqueada pelo servidor ou vazia (ex.: erro): usa o plano B.
      if (!doc.querySelector('.item-collection-detail')) { fallback(); return; }

      addHead(doc);
      replacePhoto(doc);
      [0, 400, 1200, 2500].forEach(function (ms) {
        setTimeout(function () {
          try { if (replaceDescription(frame.contentDocument)) adjustHeight(); } catch (_) {}
        }, ms);
      });
      if (!placeInFrame(doc)) fallback();
      enhanced = true;
      adjustHeight();
      if (typeof ResizeObserver !== 'undefined' && !doc.body.getAttribute('data-es-ro')) {
        doc.body.setAttribute('data-es-ro', '1');
        new ResizeObserver(adjustHeight).observe(doc.body);
      }
    }

    // Rede de segurança: se ao fim de 6 s a moldura não carregou ou não foi melhorada, plano B.
    setTimeout(function () { if (!enhanced) fallback(); }, 6000);

    frame.addEventListener('load', enhance);
    window.addEventListener('resize', adjustHeight);
  })();
  </script>
</body>
</html>
