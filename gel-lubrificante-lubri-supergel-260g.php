<?php
/**
 * SPECULUM — Gel lubrificante Lubri Supergel 260 g n/est. (Ref. CC0016273) | página PHP com a ficha da loja e conteúdo melhorado.
 * Instalar em https://www.speculum.pt/gel-lubrificante-lubri-supergel-260g.php
 *
 * Como funciona (igual à cardiotocografo-edan-f15-air.php, à nervetrack.php e à doppler-edan-sd3.php):
 *  - Mostra a ficha original da loja (login, carrinho, formulário "Peça mais informações")
 *    numa moldura (iframe) com ?embed=1, para o .htaccess não a redirecionar de volta.
 *  - Troca a descrição curta ("- Gel Lubrifcante à base de água. - Não irritante e não gorduroso. -
 *    Composição Química: ..."), escrita num só parágrafo e com uma gralha, e a fotografia principal
 *    (a da loja é pequena e tem marca de água), e acrescenta por baixo as secções da
 *    gel-lubrificante-lubri-supergel-260g.html (esta ficha da loja não tem secção "Especificações",
 *    por isso as secções entram antes do rodapé).
 *  - Plano B se a moldura falhar, saída de molduras aninhadas, a janela acompanha a navegação.
 *
 * Imagens: vêm de https://www.speculum.pt/files/images/products/. As 3 imagens novas
 * (ceracarta-lubri-supergel.jpg, ceracarta-lubri-supergel-260g.jpg, ceracarta-geis-supergel.jpg) têm de
 * ser carregadas nessa pasta do servidor; as dos outros géis (CEXXX0805, GM0029958, GM0029957) já lá estão.
 * Compatível com PHP 5.6. Textos iguais aos da gel-lubrificante-lubri-supergel-260g.html (fontes: catálogos
 * "Gels & Creams" e "Gel e creme" da Ceracarta, rótulo do frasco e ficha técnica da Speculum), revistos em 2026-12-17.
 * Diferença em relação à página HTML: o cartão do rótulo não fica fixo no scroll, porque dentro da moldura
 * quem desloca é a janela de fora.
 */
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: private, no-store, max-age=0');
header('X-Content-Type-Options: nosniff');

$produtoId   = '44895-';
$produtoPath = '/pt/produtos/658-gel/44895-gel-lubrificante-260g-nest';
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
  <title>Gel lubrificante Lubri Supergel 260 g – à base de água, não estéril | SPECULUM</title>
  <meta name="description" content="Gel lubrificante Lubri Supergel (Ceracarta) em frasco de 260 g: à base de água, hidrossolúvel, hipoalergénico, não irritante, inodoro, pH 6,8. Para endoscopia, gastroscopia, colonoscopia e proctoscopia. Não estéril. Disponível em Portugal pela Speculum.">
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
  <div id="aviso" role="status">Não foi possível apresentar a ficha da loja nesta página. Para pedir informações ou ver o carrinho, <a href="<?php echo e($produtoUrl); ?>" target="_top">abra a página original do Gel lubrificante 260 g</a>.</div>
  <iframe id="site-original"
          src="<?php echo e($iframeUrl); ?>"
          title="SPECULUM: ficha do Gel lubrificante Lubri Supergel 260 g"
          loading="eager"></iframe>
  <noscript><p style="max-width:1100px;margin:20px auto;padding:0 18px">Esta página precisa de JavaScript. <a href="<?php echo e($produtoUrl); ?>">Abrir a página original do Gel lubrificante 260 g</a>.</p></noscript>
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
      '.nt-i-check{fill:none;stroke:var(--nt-i-w);stroke-linecap:round;stroke-linejoin:round}',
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
      // ---- Gel Lubri Supergel (gl-*) ----
      // Na moldura a página que desloca é a janela de fora: o cartão do rótulo não pode ficar fixo (sticky); fica alinhado ao topo.
      '#es-extra .gl-rotulo{display:grid;grid-template-columns:176px 1fr;overflow:hidden;border:1px solid var(--es-line);border-radius:23px;background:#fff;box-shadow:var(--es-shadow)}',
      '#es-extra .gl-rotulo-foto{margin:0;background:#0f4c78}',
      '#es-extra .gl-rotulo-foto img{display:block;width:100%;height:100%;object-fit:cover}',
      '#es-extra .gl-rotulo-txt{padding:24px 26px}',
      '#es-extra .gl-rotulo-txt h3{margin:0 0 4px;color:var(--es-muted);font-family:Montserrat,sans-serif;font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}',
      '#es-extra .gl-rotulo-txt ul{display:grid;gap:10px;margin:12px 0 0;padding:0;list-style:none}',
      '#es-extra .gl-rotulo-txt li{margin:0;padding:10px 0 0;border-top:1px solid var(--es-line);list-style:none}',
      '#es-extra .gl-rotulo-txt li:first-child{padding-top:0;border-top:0}',
      '#es-extra .gl-rotulo-txt strong{display:block;color:#b0242b;font-family:Montserrat,sans-serif;font-size:14px;font-weight:700;line-height:1.4}',
      '#es-extra .gl-rotulo-txt q{display:block;margin-top:2px;color:#617581;font-size:13px;font-style:italic;line-height:1.5}',
      '#es-extra .gl-rotulo-txt q:before,#es-extra .gl-rotulo-txt q:after{content:none}',
      '#es-extra .gl-dark-lead{max-width:820px;margin-top:18px;color:#a9c0cf;font-size:17px;line-height:1.72}',
      '#es-extra .gl-ph{margin:34px 0 0;padding:28px 28px 20px;border:1px solid rgba(255,255,255,.08);border-radius:22px;background:#0d1b30}',
      '#es-extra .gl-ph svg{display:block;width:100%;height:auto}',
      '#es-extra .gl-ph figcaption{margin-top:14px;color:#9eb6ca;font-size:12px;line-height:1.6;text-align:center}',
      '#es-extra .gl-svg-txt{fill:#cfe0ea;font-family:"Plus Jakarta Sans",Arial,sans-serif;font-size:13px;font-weight:600}',
      '#es-extra .gl-svg-num{fill:#12dcff;font-family:Montserrat,Arial,sans-serif;font-size:15px;font-weight:800}',
      '#es-extra .gl-comp{grid-template-columns:repeat(4,minmax(0,1fr))}',
      '#es-extra .gl-uso{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px;margin-top:34px}',
      '#es-extra .gl-uso-item{display:grid;grid-template-columns:48px 1fr;gap:14px;align-items:start}',
      '#es-extra .gl-uso-item h3{margin-bottom:6px;font-family:Montserrat,sans-serif;font-size:17px;font-weight:700;color:var(--es-text)}',
      '#es-extra .gl-uso-item p{color:#617581;font-size:14px;line-height:1.6}',
      '#es-extra .gl-fab-foto{overflow:hidden;border-radius:23px;box-shadow:var(--es-shadow)}',
      '#es-extra .gl-fab-foto img{display:block;width:100%;height:auto}',
      '#es-extra .gl-iso{display:flex;flex-wrap:wrap;gap:8px;margin:22px 0 0;padding:0;list-style:none}',
      '#es-extra .gl-iso li{margin:0;padding:7px 12px;border:1px solid var(--es-line);border-radius:999px;background:#fff;color:var(--es-text);font-size:13px;font-weight:600;list-style:none}',
      '#es-extra .gl-iso li span{color:var(--es-muted);font-weight:500}',
      '@media (max-width:991px){#es-extra .gl-comp{grid-template-columns:1fr 1fr}#es-extra .gl-uso{grid-template-columns:1fr}#es-extra .gl-ph{padding:18px 12px 14px;overflow-x:auto}#es-extra .gl-ph svg{min-width:640px}}',
      '@media (max-width:620px){#es-extra .gl-comp{grid-template-columns:1fr}#es-extra .gl-rotulo{grid-template-columns:120px 1fr}#es-extra .gl-rotulo-txt{padding:18px 16px}}',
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

    // ---------- Ícones (os mesmos símbolos da gel-lubrificante-lubri-supergel-260g.html) ----------
    var icons = `<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <defs>
    <clipPath id="nt-half-right"><rect x="24" y="0" width="24" height="48"/></clipPath>
    <symbol id="gl-i-bottle" viewBox="0 0 48 48">
      <rect class="nt-i-l" x="16" y="2.5" width="16" height="8" rx="2.5"/>
      <rect class="nt-i-d" x="14.5" y="9.5" width="19" height="5" rx="1.5"/>
      <rect class="nt-i-d" x="10" y="13" width="28" height="32.5" rx="6"/>
      <rect class="nt-i-w" x="14" y="20" width="20" height="17" rx="2"/>
      <rect class="nt-i-l" x="14" y="20" width="20" height="6.5" rx="2"/>
      <rect class="nt-i-d" x="17.5" y="30" width="13" height="3" rx="1.5"/>
    </symbol>
    <symbol id="gl-i-water" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M24 3 C30 12 37 19.5 37 27.5 a13 13 0 0 1 -26 0 C11 19.5 18 12 24 3 Z"/>
      <path class="nt-i-l" clip-path="url(#nt-half-right)" d="M24 3 C30 12 37 19.5 37 27.5 a13 13 0 0 1 -26 0 C11 19.5 18 12 24 3 Z"/>
      <path class="es-i-sw" stroke-width="3" stroke-linecap="round" d="M17.5 28 a6.5 6.5 0 0 0 6.5 6.5"/>
      <path class="es-i-sl" stroke-width="3" d="M4 45 c3 -2.5 5 -2.5 8 0 s5 2.5 8 0 s5 -2.5 8 0 s5 2.5 8 0 s5 -2.5 8 0"/>
    </symbol>
    <symbol id="gl-i-derm" viewBox="0 0 48 48">
      <path class="nt-i-l" d="M4 14 q5 -4.5 10 0 t10 0 t10 0 t10 0 V24 H4 Z"/>
      <rect class="nt-i-d" x="4" y="21" width="40" height="23" rx="3.5"/>
      <path class="nt-i-check" stroke-width="4.6" d="M15 32.5 L21 38 L33 26"/>
    </symbol>
    <symbol id="gl-i-nosalt" viewBox="0 0 48 48">
      <path class="nt-i-l" d="M15 10 Q24 2 33 10 V17 H15 Z"/>
      <circle class="nt-i-w" cx="20" cy="11" r="1.6"/><circle class="nt-i-w" cx="24" cy="8.5" r="1.6"/><circle class="nt-i-w" cx="28" cy="11" r="1.6"/>
      <path class="nt-i-d" d="M14 16 H34 L37 41 a3 3 0 0 1 -3 3.5 H14 a3 3 0 0 1 -3 -3.5 Z"/>
      <path class="es-i-sw" stroke-width="9" d="M8 6 L40 42"/>
      <path class="es-i-sd" stroke-width="4" d="M8 6 L40 42"/>
    </symbol>
    <symbol id="gl-i-clean" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M20 9 C26 17.5 32 24 32 31 a12 12 0 0 1 -24 0 C8 24 14 17.5 20 9 Z"/>
      <path class="es-i-sw" stroke-width="3" stroke-linecap="round" d="M14 31.5 a6 6 0 0 0 6 6"/>
      <path class="nt-i-l" d="M36 3 Q37 10 44 11 Q37 12 36 19 Q35 12 28 11 Q35 10 36 3 Z"/>
      <path class="nt-i-l" d="M41 24 Q41.6 27.4 45 28 Q41.6 28.6 41 32 Q40.4 28.6 37 28 Q40.4 27.4 41 24 Z"/>
    </symbol>
    <symbol id="gl-i-scope" viewBox="0 0 48 48">
      <path class="es-i-sl" stroke-width="4.5" d="M13 27 C12 9 31 4 36.5 13 S35.5 32 42 33"/>
      <rect class="nt-i-d" x="6" y="25" width="14" height="20" rx="3.5"/>
      <circle class="nt-i-w" cx="13" cy="32" r="3.2"/>
      <rect class="nt-i-w" x="10" y="38" width="6" height="2.6" rx="1.3"/>
      <circle class="nt-i-d" cx="42" cy="33" r="4"/>
      <circle class="nt-i-w" cx="42" cy="33" r="1.5"/>
    </symbol>
    <symbol id="gl-i-colon" viewBox="0 0 48 48">
      <path class="es-i-sd" stroke-width="7.5" d="M11 44 V14 Q11 8 17 8 H31 Q37 8 37 14 V25"/>
      <path class="es-i-sl" stroke-width="7.5" d="M37 25 V35 Q37 41 31 41 H26"/>
      <path class="es-i-sw" stroke-width="2" d="M7 22 H15 M7 32 H15 M20 4 V12 M28 4 V12 M33 18 H41"/>
    </symbol>
    <symbol id="an-i-tube" viewBox="0 0 48 48">
      <g transform="rotate(-35 24 24)">
        <rect class="nt-i-l" x="9.5" y="30" width="5" height="16" rx="2.5" transform="rotate(20 12 30)"/>
        <rect class="nt-i-d" x="3" y="13" width="36" height="16" rx="3"/>
        <rect class="nt-i-d" x="9" y="7" width="5" height="28" rx="2.5"/>
        <rect class="nt-i-w" x="17" y="16.5" width="19" height="9" rx="2"/>
        <rect class="nt-i-l" x="17" y="19" width="22" height="4"/>
        <path class="nt-i-l" d="M39 15 H40.5 a6.5 6 0 0 1 0 12 H39 Z"/>
      </g>
    </symbol>
    <symbol id="gl-i-polymer" viewBox="0 0 48 48">
      <path class="es-i-sd" stroke-width="3.5" d="M10 14 L24 24 L38 14 M24 24 V38"/>
      <circle class="nt-i-d" cx="10" cy="14" r="7"/>
      <circle class="nt-i-l" cx="24" cy="24" r="7"/>
      <circle class="nt-i-d" cx="38" cy="14" r="7"/>
      <circle class="nt-i-d" cx="24" cy="39" r="6"/>
    </symbol>
    <symbol id="gl-i-hydra" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M6 42 C6 20 20 6 42 6 C42 28 28 42 6 42 Z"/>
      <path class="nt-i-l" d="M24 15 C28 21 31.5 24.5 31.5 28.5 a7.5 7.5 0 0 1 -15 0 C16.5 24.5 20 21 24 15 Z"/>
      <path class="es-i-sw" stroke-width="2.5" d="M8 40 L17 31"/>
    </symbol>
    <symbol id="gl-i-preserve" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M24 3.5 L40.5 9.5 V23 C40.5 33 33.5 40.8 24 44.5 C14.5 40.8 7.5 33 7.5 23 V9.5 Z"/>
      <path class="nt-i-l" clip-path="url(#nt-half-right)" d="M24 3.5 L40.5 9.5 V23 C40.5 33 33.5 40.8 24 44.5 C14.5 40.8 7.5 33 7.5 23 V9.5 Z"/>
      <rect class="nt-i-w" x="21" y="12" width="6" height="22" rx="2"/>
      <rect class="nt-i-w" x="13" y="20" width="22" height="6" rx="2"/>
    </symbol>
    <symbol id="nt-i-shield" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M24 3.5 L40.5 9.5 V23 C40.5 33 33.5 40.8 24 44.5 C14.5 40.8 7.5 33 7.5 23 V9.5 Z"/>
      <path class="nt-i-l" clip-path="url(#nt-half-right)" d="M24 3.5 L40.5 9.5 V23 C40.5 33 33.5 40.8 24 44.5 C14.5 40.8 7.5 33 7.5 23 V9.5 Z"/>
      <path class="nt-i-check" stroke-width="4.6" d="M16 24 L21.5 29.5 L32.5 17.5"/>
    </symbol>
    <symbol id="kc-i-sterile" viewBox="0 0 48 48">
      <rect class="nt-i-d" x="9" y="3" width="30" height="42" rx="4"/>
      <rect class="nt-i-l" x="9" y="3" width="30" height="8" rx="4"/>
      <rect class="nt-i-l" x="9" y="7" width="30" height="4"/>
      <rect class="nt-i-w" x="13.5" y="15" width="21" height="26" rx="2.5"/>
      <path class="es-i-sl" stroke-width="3.4" d="M18.5 36 L28 22.5"/>
      <circle class="es-i-sd" stroke-width="2.2" cx="29.6" cy="20.2" r="2.6"/>
    </symbol>
  </defs>
</svg>`;
    var ico = function (id) { return '<div class="es-ico"><svg aria-hidden="true"><use href="#' + id + '"/></svg></div>'; };

    // ---------- Descrição curta (substitui o parágrafo "- Gel Lubrifcante à base de água. - Não irritante... - Composição Química: ...") ----------
    var DESC_CHAVE = 'composição química';   // texto que identifica o bloco da descrição original
    var descHtml = `
      <p>Gel lubrificante <strong>Lubri Supergel</strong> da Ceracarta (Itália), à base de água, para uso profissional em exames internos que não exigem um produto estéril.</p>
      <ul>
        <li>Completamente hidrossolúvel: sai com água</li>
        <li>Hipoalergénico, não irritante, inodoro e não gorduroso; testado dermatologicamente</li>
        <li>Composição: água, polímero, hidratante e conservantes</li>
        <li>pH 6,8 ± 0,4; densidade 1,02 g/cm³</li>
        <li>Endoscopia, gastroscopia, colonoscopia e proctoscopia</li>
        <li>Frasco de <strong>260 g</strong>, não estéril</li>
      </ul>`;

    // ---------- Secções (entram por baixo da ficha da loja, antes do rodapé) ----------
    var LOJA = 'https://www.speculum.pt/pt/produtos/658-gel/';
    var html = `
      <div id="es-extra">
        ${icons}
        <section class="es-sec" aria-labelledby="gl-caracteristicas">
          <div class="es-grid2">
            <div>
              <span class="es-kicker">Características</span>
              <h2 class="es-title" id="gl-caracteristicas">Desliza bem, sai com água.</h2>
              <p class="es-lead">O Lubri Supergel é um gel aquoso e sem odor, formulado pela Ceracarta para lubrificação em exames internos. Por ser hidrossolúvel e não gorduroso, limpa-se com água no fim do exame.</p>
              <div class="es-feats">
                <div class="es-feat">${ico('gl-i-water')}<div><h3>À base de água</h3><p>Fórmula aquosa e completamente hidrossolúvel: remove-se facilmente com água, sem esfregar.</p></div></div>
                <div class="es-feat">${ico('gl-i-derm')}<div><h3>Não irritante e hipoalergénico</h3><p>Testado dermatologicamente. O fabricante declara-o hipoalergénico, não irritante e não tóxico.</p></div></div>
                <div class="es-feat">${ico('gl-i-nosalt')}<div><h3>Sem sal, não corrosivo nem abrasivo</h3><p>Segundo o rótulo, a fórmula não contém sal e não é corrosiva nem abrasiva.</p></div></div>
                <div class="es-feat">${ico('gl-i-clean')}<div><h3>Não gorduroso e inodoro</h3><p>Não tem cheiro e não deixa sensação gordurosa depois de aplicado.</p></div></div>
                <div class="es-feat">${ico('gl-i-bottle')}<div><h3>Frasco de 260 g</h3><p>Frasco para uso profissional, vendido à unidade. O fabricante expede-o em caixas de 25 frascos.</p></div></div>
              </div>
            </div>
            <div class="gl-rotulo-wrap">
              <div class="gl-rotulo">
                <figure class="gl-rotulo-foto"><img src="${IMG}ceracarta-lubri-supergel-260g.jpg" alt="Frasco de 260 g do Lubri Supergel com o rótulo em inglês" width="176" height="439" loading="lazy"></figure>
                <div class="gl-rotulo-txt">
                  <h3>O que diz o rótulo</h3>
                  <ul>
                    <li><strong>Completamente hidrossolúvel</strong><q lang="en">Completely water soluble</q></li>
                    <li><strong>Para uso profissional</strong><q lang="en">For professional use</q></li>
                    <li><strong>Não irritante, não corrosivo, não abrasivo, sem sal</strong><q lang="en">Non irritating, non corrosive, non abrasive, salt free</q></li>
                    <li><strong>Testado dermatologicamente</strong><q lang="en">Dermatologically tested</q></li>
                  </ul>
                </div>
              </div>
              <p class="es-caption">Frasco de 260 g, fotografia oficial da Ceracarta. Este rótulo é em inglês; há frascos com o rótulo em italiano, com as mesmas indicações. A tradução é da Speculum.</p>
            </div>
          </div>
        </section>

        <section class="es-dark" aria-labelledby="gl-formula">
          <h2 class="es-title" id="gl-formula">Uma fórmula simples, perto do neutro.</h2>
          <p class="gl-dark-lead">Água, um polímero que dá a viscosidade, um hidratante e conservantes. O pH de 6,8 fica muito perto do neutro e a densidade é praticamente a da água.</p>
          <figure class="gl-ph">
            <svg viewBox="0 0 1000 200" role="img" aria-labelledby="glPhTit">
              <title id="glPhTit">Escala de pH de 0 a 14: o Lubri Supergel tem pH 6,8 ± 0,4, entre 6,4 e 7,2, junto do neutro (7)</title>
              <defs>
                <linearGradient id="glPhGrad" x1="0" x2="1" y1="0" y2="0">
                  <stop offset="0" stop-color="#5f7d92"/>
                  <stop offset="0.5" stop-color="#cfe0ea"/>
                  <stop offset="1" stop-color="#5f7d92"/>
                </linearGradient>
              </defs>
              <rect x="462" y="58" width="51" height="56" rx="6" fill="rgba(18,220,255,0.16)" stroke="#12dcff" stroke-width="1.5"/>
              <rect x="60" y="76" width="880" height="20" rx="10" fill="url(#glPhGrad)" opacity="0.55"/>
              <path d="M60 104 V114 M123 104 V110 M186 104 V110 M249 104 V110 M311 104 V110 M374 104 V110 M437 104 V110 M500 104 V114 M563 104 V110 M626 104 V110 M689 104 V110 M751 104 V110 M814 104 V110 M877 104 V110 M940 104 V114" stroke="#5f7d92" stroke-width="1.5"/>
              <text x="60" y="134" text-anchor="middle" class="gl-svg-txt">0</text>
              <text x="500" y="134" text-anchor="middle" class="gl-svg-txt">7</text>
              <text x="940" y="134" text-anchor="middle" class="gl-svg-txt">14</text>
              <text x="60" y="160" text-anchor="start" class="gl-svg-txt" opacity="0.7">ácido</text>
              <text x="500" y="160" text-anchor="middle" class="gl-svg-txt" opacity="0.7">neutro</text>
              <text x="940" y="160" text-anchor="end" class="gl-svg-txt" opacity="0.7">alcalino</text>
              <path d="M487 58 V40" stroke="#12dcff" stroke-width="1.5"/>
              <text x="487" y="32" text-anchor="middle" class="gl-svg-num">pH 6,8 ± 0,4</text>
              <circle cx="487" cy="86" r="7" fill="#12dcff"/>
            </svg>
            <figcaption>Esquema ilustrativo. pH 6,8 ± 0,4 e densidade 1,02 g/cm³, segundo a descrição do artigo na Speculum (a Ceracarta não publica estes valores).</figcaption>
          </figure>
          <div class="es-cards gl-comp">
            <article class="es-card">${ico('gl-i-water')}<h3>Água</h3><p>É a base do gel e a razão por que se remove só com água.</p></article>
            <article class="es-card">${ico('gl-i-polymer')}<h3>Polímero</h3><p>Dá a consistência de gel, para que fique onde é aplicado e lubrifique durante o exame.</p></article>
            <article class="es-card">${ico('gl-i-hydra')}<h3>Hidratante</h3><p>Ajuda a manter o gel húmido e escorregadio enquanto se trabalha.</p></article>
            <article class="es-card">${ico('gl-i-preserve')}<h3>Conservantes</h3><p>Ajudam a conservar o gel. Atenção: o produto não é estéril.</p></article>
          </div>
        </section>

        <section class="es-sec" aria-labelledby="gl-utilizacoes">
          <span class="es-kicker">Utilizações</span>
          <h2 class="es-title" id="gl-utilizacoes">Para exames internos sem exigência de esterilidade.</h2>
          <p class="es-lead">Aplicações indicadas pela Ceracarta. Respeite a rotulagem e as instruções de utilização do produto.</p>
          <div class="gl-uso">
            <div class="ca-box gl-uso-item">${ico('gl-i-scope')}<div><h3>Endoscopia e gastroscopia</h3><p>Lubrificação do endoscópio antes da introdução.</p></div></div>
            <div class="ca-box gl-uso-item">${ico('gl-i-colon')}<div><h3>Colonoscopia</h3><p>Lubrificação do colonoscópio antes da introdução.</p></div></div>
            <div class="ca-box gl-uso-item">${ico('an-i-tube')}<div><h3>Proctoscopia e retoscopia</h3><p>Lubrificação do proctoscópio ou do retoscópio antes da introdução.</p></div></div>
          </div>
        </section>

        <section class="es-sec" aria-labelledby="gl-especificacoes">
          <span class="es-kicker">Especificações</span>
          <h2 class="es-title" id="gl-especificacoes">Gel lubrificante Lubri Supergel 260 g.</h2>
          <div class="ca-box" style="margin-top:28px">
            <h3>Ficha do produto</h3>
            <div class="ca-spec-cols">
              <table><tbody>
                <tr><th scope="row">Designação</th><td>Lubri Supergel, gel lubrificante de 260 g, não estéril</td></tr>
                <tr><th scope="row">Fabricante</th><td>Ceracarta S.p.A., Forlì (Itália)<small>Fabricado em Itália</small></td></tr>
                <tr><th scope="row">Referência Speculum</th><td>CC0016273</td></tr>
                <tr><th scope="row">Base</th><td>Aquosa, completamente hidrossolúvel</td></tr>
                <tr><th scope="row">Composição</th><td>Água, polímero, hidratante e conservantes</td></tr>
                <tr><th scope="row">pH</th><td>6,8 ± 0,4</td></tr>
                <tr><th scope="row">Densidade</th><td>1,02 g/cm³</td></tr>
                <tr><th scope="row">Propriedades</th><td>Hipoalergénico, não irritante, não tóxico, inodoro, não gorduroso<small>Sem sal, não corrosivo e não abrasivo; testado dermatologicamente</small></td></tr>
              </tbody></table>
              <table><tbody>
                <tr><th scope="row">Esterilidade</th><td>Não estéril</td></tr>
                <tr><th scope="row">Conteúdo</th><td>260 g por frasco</td></tr>
                <tr><th scope="row">Embalagem</th><td>Vendido à unidade (1 frasco)<small>Caixa de transporte do fabricante com 25 frascos</small></td></tr>
                <tr><th scope="row">Indicações</th><td>Endoscopia, gastroscopia, colonoscopia e proctoscopia (retoscopia)</td></tr>
                <tr><th scope="row">Seleção</th><td>Para aplicações que não necessitem de um produto estéril</td></tr>
                <tr><th scope="row">Utilizador</th><td>Uso profissional<small>O fabricante indica também uso doméstico</small></td></tr>
                <tr><th scope="row">Versão estéril</th><td>Existe no fabricante, em saquetas de 5 g e de 15 g</td></tr>
              </tbody></table>
            </div>
          </div>
          <div class="ca-docs">
            <a class="ca-box" href="https://www.speculum.pt/files/files/pdfs/CC0016273%20%20%20%20%20%20%20%20%20.pdf" target="_blank" rel="noopener"><span>Ficha técnica · PDF</span><strong>Gel lubrificante 260 g n/est.</strong><em>Abrir a ficha da Speculum →</em></a>
            <a class="ca-box" href="https://ceracarta.it/wp-content/uploads/2024/10/Gel_EN.pdf" target="_blank" rel="noopener"><span>Catálogo · PDF</span><strong>Géis e cremes Ceracarta</strong><em>Abrir o catálogo do fabricante (inglês) →</em></a>
          </div>
        </section>

        <section class="es-soft" aria-labelledby="gl-fabricante">
          <div class="es-grid2">
            <div>
              <span class="es-kicker">Fabricante</span>
              <h2 class="es-title" id="gl-fabricante">Ceracarta, géis médicos feitos em Itália.</h2>
              <p class="es-lead">A Ceracarta fabrica em Forlì, Itália, a linha de géis Supergel: o ECO Supergel para ecografia, os géis e cremes para ECG e EEG e o Lubri Supergel. Segundo o fabricante, as fórmulas resultam de várias décadas de experiência e de testes contínuos em laboratório e em hospitais.</p>
              <div class="es-feats">
                <div class="es-feat">${ico('nt-i-shield')}<div><h3>Sistema de qualidade para dispositivos médicos</h3><p>A Ceracarta é certificada pela ISO 13485:2016, a norma de gestão da qualidade para o fabrico de dispositivos médicos.</p></div></div>
                <div class="es-feat">${ico('kc-i-sterile')}<div><h3>Também existe em versão estéril</h3><p>O fabricante tem também o Lubri Supergel estéril, em saquetas de 5 g e de 15 g. Consulte a Speculum sobre a disponibilidade.</p></div></div>
              </div>
              <ul class="gl-iso" aria-label="Certificações da Ceracarta">
                <li>ISO 13485:2016 <span>· dispositivos médicos</span></li>
                <li>ISO 9001:2015 <span>· qualidade</span></li>
                <li>ISO 14001:2015 <span>· ambiente</span></li>
                <li>ISO 45001:2018 <span>· segurança</span></li>
              </ul>
            </div>
            <div>
              <figure class="gl-fab-foto"><img src="${IMG}ceracarta-geis-supergel.jpg" alt="Frascos da linha Supergel da Ceracarta: Lubri Supergel com rótulo vermelho, ECO Supergel verde para ECG e ECO Supergel azul para ecografia" width="960" height="1200" loading="lazy"></figure>
              <p class="es-caption">A linha Supergel da Ceracarta: o Lubri Supergel à esquerda, ao lado dos géis ECO Supergel para ECG e para ecografia (fotografia oficial da Ceracarta).</p>
            </div>
          </div>
        </section>

        <section class="es-sec" aria-labelledby="gl-relacionados">
          <span class="es-kicker">Relacionados</span>
          <h2 class="es-title" id="gl-relacionados">Precisa de um gel estéril ou de doses individuais?</h2>
          <p class="es-lead">O Lubri Supergel 260 g não é estéril. Para procedimentos que exijam um produto estéril, a Speculum tem gel lubrificante estéril de 5 g, em saqueta, e de 42 g. Para dose individual sem esterilidade, há a saqueta de 5 g.</p>
          <div class="ca-rel">
            <a class="ca-model" href="${LOJA}52751-gel-lubrificante-5g-est-saqueta" target="_top">
              <div class="ca-model-img"><img src="${IMG}CEXXX0805.jpg" alt="" loading="lazy"></div>
              <div class="ca-model-body"><h3>Gel lubrificante 5 g estéril (saqueta)</h3><span class="ca-code">Ref. CEXXX0805</span><em class="ca-more">Ver detalhes →</em></div>
            </a>
            <a class="ca-model" href="${LOJA}50272-gel-lubrificante-42g-est" target="_top">
              <div class="ca-model-img"><img src="${IMG}GM0029958.jpg" alt="" loading="lazy"></div>
              <div class="ca-model-body"><h3>Gel lubrificante 42 g estéril</h3><span class="ca-code">Ref. GM0029958</span><em class="ca-more">Ver detalhes →</em></div>
            </a>
            <a class="ca-model" href="${LOJA}49710-gel-lubrificante-5g-saqueta" target="_top">
              <div class="ca-model-img"><img src="${IMG}GM0029957.jpg" alt="" loading="lazy"></div>
              <div class="ca-model-body"><h3>Gel lubrificante 5 g (saqueta)</h3><span class="ca-code">Ref. GM0029957</span><em class="ca-more">Ver detalhes →</em></div>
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
    // pela fotografia oficial da Ceracarta do frasco de 260 g.
    function replacePhoto(doc) {
      var ph = doc.querySelector('.detail-product-image');
      if (!ph || ph.getAttribute('data-es-photo')) return;
      ph.style.backgroundImage = 'url("' + IMG + 'ceracarta-lubri-supergel-260g.jpg")';
      ph.style.backgroundSize = 'contain';
      ph.style.backgroundRepeat = 'no-repeat';
      ph.style.backgroundPosition = 'center';
      ph.setAttribute('data-es-photo', '1');
      ph.setAttribute('role', 'img');
      ph.setAttribute('aria-label', 'Frasco de 260 g do gel lubrificante Lubri Supergel da Ceracarta, branco com rótulo vermelho');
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
