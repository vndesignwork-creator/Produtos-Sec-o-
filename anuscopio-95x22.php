<?php
/**
 * SPECULUM — Anuscópio descartável adulto 95 × 22 mm (Gima 25957) | página PHP com a ficha da loja
 * e conteúdo melhorado. Instalar em https://www.speculum.pt/anuscopio-95x22.php
 *
 * Como funciona (igual à cureta-kai-4mm.php):
 *  - Mostra a ficha original da loja (login, carrinho, formulário "Peça mais informações")
 *    numa moldura (iframe) com ?embed=1, para o .htaccess não a redirecionar de volta.
 *  - Troca a descrição curta ("Fabricado em poliestireno...") e a fotografia principal, e
 *    acrescenta por baixo as secções da anuscopio-descartavel-adulto-95x22mm.html (esta ficha da
 *    loja não tem secção "Especificações", por isso as secções entram antes do rodapé).
 *  - Plano B se a moldura falhar, saída de molduras aninhadas, a janela acompanha a navegação,
 *    imagens da speculum.pt (pasta images/products ao lado deste ficheiro).
 *
 * Compatível com PHP 5.6. Fontes dos textos: gimaitaly.com (página do produto 25957 e catálogo
 * "Gynaecology & Proctology" 2024, págs. 216 e 218) e PDF da Speculum GM0025957, verificadas em 2026-11-30.
 */
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: private, no-store, max-age=0');
header('X-Content-Type-Options: nosniff');

$produtoId   = '52983-';
$produtoPath = '/pt/produtos/1790-outros/52983-anuscopio-descartadulto-95x22mm-fo';
$produtoUrl  = 'https://www.speculum.pt' . $produtoPath;
$iframeUrl   = $produtoPath . '?embed=1';   // relativo: tem de ser do mesmo domínio que esta página

// Endereço absoluto da pasta das imagens (a ficha da loja tem <base href>, por isso um caminho
// relativo apontaria para outro sítio). Por omissão: images/products ao lado desta página.
$https   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
$host    = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'www.speculum.pt';
$pasta   = rtrim(str_replace('\\', '/', dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/')), '/');
$imgBase = ($https ? 'https://' : 'http://') . $host . $pasta . '/images/products/';

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Anuscópio descartável adulto 95 × 22 mm – Gima | SPECULUM</title>
  <meta name="description" content="Anuscópio (proctoscópio) descartável de adulto Gima, 95 × 22 mm: poliestireno, bolsa estéril individual, uso único, classe IIa com marcação CE, caixa de 50 unidades.">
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
  <div id="aviso" role="status">Não foi possível apresentar a ficha da loja nesta página. Para ver o preço, o carrinho e o formulário de contacto, <a href="<?php echo e($produtoUrl); ?>" target="_top">abra a página original do Anuscópio descartável adulto 95 × 22 mm</a>.</div>
  <iframe id="site-original"
          src="<?php echo e($iframeUrl); ?>"
          title="SPECULUM: ficha do Anuscópio descartável adulto 95 × 22 mm"
          loading="eager"></iframe>
  <noscript><p style="max-width:1100px;margin:20px auto;padding:0 18px">Esta página precisa de JavaScript. <a href="<?php echo e($produtoUrl); ?>">Abrir a página original do Anuscópio descartável adulto 95 × 22 mm</a>.</p></noscript>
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

    var FONTS = 'https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap';

    // ---------- Estilos (tudo dentro de #es-extra / [data-es], para não mexer no resto da loja) ----------
    var css = [
      '#es-extra{--es-text:#173043;--es-muted:#607481;--es-line:#dfe7eb;--es-soft:#f4f7f9;--es-shadow:0 10px 28px rgba(0,36,58,.08);',
      '  --nt-i-d:#00527f;--nt-i-l:#008cc2;--nt-i-w:#fff;color:var(--es-text);font-family:"Plus Jakarta Sans",Arial,sans-serif;clear:both;text-align:left}',
      '#es-extra *{box-sizing:border-box}',
      // Sem antecessor: dentro de <use> o Chrome não aplica seletores como "#es-extra .nt-i-d".
      '.nt-i-d{fill:var(--nt-i-d)}.nt-i-l{fill:var(--nt-i-l)}.nt-i-w{fill:var(--nt-i-w)}',
      '.es-i-sd{fill:none;stroke:var(--nt-i-d);stroke-linecap:round;stroke-linejoin:round}',
      '.es-i-sl{fill:none;stroke:var(--nt-i-l);stroke-linecap:round;stroke-linejoin:round}',
      '.es-i-sw{fill:none;stroke:var(--nt-i-w)}',
      '#es-extra img{max-width:100%;padding:0;border:0;border-radius:0;box-shadow:none;background:transparent}',
      '#es-extra h2,#es-extra h3,#es-extra h4,#es-extra p,#es-extra figure{margin:0;padding:0;text-transform:none;letter-spacing:normal}',
      '#es-extra .es-sec{padding:64px 0}',
      '#es-extra .es-sec+.es-sec{border-top:0}',
      '#es-extra .es-soft{background:#fff;border:1px solid var(--es-line);border-radius:24px;padding:56px 40px;margin:0 0 8px}',
      '#es-extra .es-dark{background:radial-gradient(circle at 50% -10%,rgba(0,144,190,.14),transparent 40%),#020817;color:#fff;border-radius:24px;padding:56px 40px;',
      '  --nt-i-d:#12dcff;--nt-i-l:#fff;--nt-i-w:#101c30}',
      '#es-extra .es-kicker{display:inline-flex;align-items:center;gap:9px;margin-bottom:14px;color:#087fa8;font-family:Montserrat,sans-serif;font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase}',
      '#es-extra .es-kicker:before{content:"";width:24px;height:2px;background:currentColor}',
      '#es-extra .es-title{font-family:Montserrat,sans-serif;font-size:clamp(28px,3.6vw,44px);font-weight:800;line-height:1.08;letter-spacing:-.035em;color:inherit;text-align:left}',
      '#es-extra .es-dark .es-title{text-align:center}',
      '#es-extra .es-lead{max-width:820px;margin-top:18px;color:#586d7a;font-size:17px;line-height:1.72}',
      '#es-extra .es-grid2{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center}',
      '#es-extra .es-feats{display:grid;margin-top:26px}',
      '#es-extra .es-feat{display:grid;grid-template-columns:48px 1fr;gap:14px;padding:15px 0;border-bottom:1px solid var(--es-line)}',
      '#es-extra .es-feat:last-child{border-bottom:0}',
      '#es-extra .es-ico svg{width:42px;height:42px;display:block}',
      '#es-extra .es-feat h3{margin-bottom:5px;font-family:Montserrat,sans-serif;font-size:17px;font-weight:700;color:var(--es-text)}',
      '#es-extra .es-feat p{color:#617581;font-size:14px;line-height:1.65}',
      '#es-extra .es-photo{padding:24px;border:1px solid var(--es-line);border-radius:23px;background:#fff;box-shadow:var(--es-shadow)}',
      '#es-extra .es-photo img{display:block;width:100%;height:auto}',
      '#es-extra .es-caption{margin-top:12px;color:var(--es-muted);font-size:13px;line-height:1.6}',
      '#es-extra .es-cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:19px;margin-top:34px}',
      '#es-extra .es-card{padding:22px;border:1px solid #23324a;border-radius:17px;background:linear-gradient(145deg,#111d31,#091425)}',
      '#es-extra .es-card .es-ico svg{width:52px;height:52px}',
      '#es-extra .es-card h3{margin:16px 0 8px;font-family:Montserrat,sans-serif;font-size:17px;font-weight:700;color:#fff}',
      '#es-extra .es-card p{color:#9eb6ca;font-size:14px;line-height:1.65}',
      '#es-extra .es-models,#es-extra .es-specwrap{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:19px}',
      '#es-extra .es-models{margin-top:34px}',
      '#es-extra .es-specwrap{margin-top:19px;align-items:stretch}',
      '#es-extra .es-model{display:grid;grid-template-columns:170px 1fr;align-items:center;overflow:hidden;border:1px solid var(--es-line);border-radius:18px;background:#fff;box-shadow:var(--es-shadow)}',
      '#es-extra .es-model-img{position:relative;align-self:stretch;min-height:180px;border-right:1px solid var(--es-line)}',
      '#es-extra .es-model-img img{position:absolute;inset:14px;width:calc(100% - 28px);height:calc(100% - 28px);object-fit:contain}',
      '#es-extra .es-model-body{padding:20px 22px}',
      '#es-extra .es-code{color:#087fa8;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}',
      '#es-extra .es-model h3{margin:6px 0 8px;font-family:Montserrat,sans-serif;font-size:20px;font-weight:700;color:var(--es-text)}',
      '#es-extra .es-model p{color:#617581;font-size:14px;line-height:1.6}',
      '#es-extra .es-chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:12px}',
      '#es-extra .es-chips span{padding:4px 9px;border-radius:8px;color:#00527f;background:#e8f6fa;font-size:12px;font-weight:800}',
      '#es-extra .es-spec,#es-extra .es-doc{padding:24px 26px;border:1px solid var(--es-line);border-radius:18px;background:#fff;box-shadow:var(--es-shadow)}',
      '#es-extra .es-spec h3{margin-bottom:10px;font-family:Montserrat,sans-serif;font-size:18px;font-weight:700;color:var(--es-text)}',
      '#es-extra .es-spec table{width:100%;margin:0;border-collapse:collapse;font-size:14px}',
      '#es-extra .es-spec th,#es-extra .es-spec td{padding:10px 0;border:0;border-top:1px solid var(--es-line);text-align:left;vertical-align:top;background:transparent;line-height:1.5}',
      '#es-extra .es-spec tr:first-child th,#es-extra .es-spec tr:first-child td{border-top:0}',
      '#es-extra .es-spec th{width:38%;padding-right:16px;color:var(--es-muted);font-weight:700}',
      '#es-extra .es-doc{display:grid;grid-template-rows:minmax(0,1fr) auto;gap:16px;color:inherit;text-decoration:none;transition:.2s ease}',
      '#es-extra .es-doc:hover{transform:translateY(-3px);border-color:#9fd7ea}',
      '#es-extra .es-doc img{width:100%;height:100%;min-height:160px;object-fit:cover;object-position:top center;border:1px solid var(--es-line);border-radius:10px;background:#fff}',
      '#es-extra .es-doc span{display:block;color:#087fa8;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}',
      '#es-extra .es-doc strong{display:block;margin-top:6px;font-family:Montserrat,sans-serif;font-size:16px;color:var(--es-text)}',
      '#es-extra .es-doc em{display:block;margin-top:8px;color:#005a85;font-style:normal;font-size:13px;font-weight:700}',
      // ---- Classes kc-* (as mesmas da cureta KAI: fundo claro, embalagem, relacionados) ----
      '.kc-wrap{clear:both;background:#f5f5f7;padding:8px 18px 40px}',
      '.kc-wrap .main-inner{max-width:1175px;margin:0 auto}',
      '#es-extra .es-soft .es-title,#es-extra .es-sec .es-title{color:var(--es-text)}',
      '#es-extra .kc-use{display:grid;grid-template-columns:1.1fr 1fr 1fr;gap:19px;margin-top:30px;align-items:stretch}',
      '#es-extra .kc-use-list{margin:0;padding:22px 26px;list-style:none;border:1px solid var(--es-line);border-radius:18px;background:#fff;box-shadow:var(--es-shadow)}',
      '#es-extra .kc-use-list li{position:relative;margin:0;padding:9px 0 9px 22px;border-top:1px solid var(--es-line);color:var(--es-text);font-size:15px;line-height:1.5;list-style:none;background:none}',
      '#es-extra .kc-use-list li:first-child{border-top:0}',
      '#es-extra .kc-use-list li:before{content:"";position:absolute;left:0;top:16px;width:9px;height:9px;border-radius:50%;background:#008cc2}',
      '#es-extra .kc-use-photo{margin:0;overflow:hidden;border-radius:18px;box-shadow:var(--es-shadow)}',
      '#es-extra .kc-use-photo img{display:block;width:100%;height:100%;object-fit:cover}',
      '#es-extra .kc-pack{display:grid;grid-template-rows:minmax(0,1fr) auto;gap:16px;margin:0}',
      '#es-extra .kc-pack img{width:100%;height:100%;min-height:200px;object-fit:contain}',
      '#es-extra .kc-pack span{display:block;color:#087fa8;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}',
      '#es-extra .kc-pack strong{display:block;margin-top:6px;font-family:Montserrat,sans-serif;font-size:16px;color:var(--es-text)}',
      '#es-extra .kc-pack em{display:block;margin-top:6px;color:var(--es-muted);font-style:normal;font-size:13px}',
      '#es-extra .kc-rel{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:19px;margin-top:30px}',
      '#es-extra .kc-rel-card{display:flex;flex-direction:column;gap:4px;padding:0 0 20px;overflow:hidden;border:1px solid var(--es-line);border-radius:18px;background:#fff;box-shadow:var(--es-shadow);color:inherit;text-decoration:none;transition:.2s ease}',
      '#es-extra .kc-rel-card:hover{transform:translateY(-3px);border-color:#9fd7ea}',
      '#es-extra .kc-rel-img{display:block;aspect-ratio:4/3;margin-bottom:12px;padding:16px;border-bottom:1px solid var(--es-line);background:#fff}',
      '#es-extra .kc-rel-img img{display:block;width:100%;height:100%;object-fit:contain}',
      '#es-extra .kc-rel-card strong{padding:0 20px;font-family:Montserrat,sans-serif;font-size:17px;color:var(--es-text)}',
      '#es-extra .kc-rel-card small{padding:0 20px;color:var(--es-muted);font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase}',
      '#es-extra .kc-rel-card em{padding:8px 20px 0;color:#005a85;font-style:normal;font-size:13px;font-weight:700}',
      '@media (max-width:991px){#es-extra .kc-use{grid-template-columns:1fr 1fr}#es-extra .kc-use-list{grid-column:1/-1}#es-extra .kc-rel{grid-template-columns:1fr 1fr}}',
      '@media (max-width:620px){#es-extra .kc-use,#es-extra .kc-rel{grid-template-columns:1fr}}',
      // ---- Anuscópio (an-*) ----
      '#es-extra .an-photo img{aspect-ratio:940/853;object-fit:cover}',
      '#es-extra .an-cotas img{min-height:220px;background:#fff;border-radius:12px}',
      '#es-extra .an-cotas em a{color:#087fa8;font-weight:700;text-decoration:underline}',
      '#es-extra .es-spec td small{display:block;margin-top:2px;color:var(--es-muted);font-size:12px}',
      // os tubos Unispec têm imagens altas e estreitas: a imagem fica presa à caixa 4:3 e não a estica
      '#es-extra .kc-rel-img{position:relative;overflow:hidden}',
      '#es-extra .kc-rel-img img{position:absolute;inset:16px;width:calc(100% - 32px);height:calc(100% - 32px)}',
      '[data-es-desc]{font-family:"Plus Jakarta Sans",Arial,sans-serif;color:#173043;font-size:15px;line-height:1.7;margin:14px 0}',
      '[data-es-desc] p,[data-es-desc] li,[data-es-desc] strong{color:#173043}',
      '[data-es-desc] p{margin:0 0 12px;font-size:15px}',
      // A loja empurra o rodapé para o fundo da janela; dentro da moldura (que já tem a altura certa)
      // isso cria um espaço vazio cada vez maior. Aqui não é preciso.
      '#grid-wrap-footer{margin-top:0!important}',
      // Botão "Voltar atrás" da loja (history.go(-1)): removido a pedido; dentro da moldura também não funciona bem.
      '.item-collection-detail a.amore-pdetails,.item-collection-detail p:has(> a.amore-pdetails){display:none}',
      '[data-es-desc] ul{margin:0 0 12px;padding-left:20px;list-style:disc}',
      '[data-es-desc] li{margin:0 0 4px}',
      '@media (max-width:991px){#es-extra .es-grid2,#es-extra .es-models,#es-extra .es-specwrap{grid-template-columns:1fr}#es-extra .es-cards{grid-template-columns:1fr 1fr}#es-extra .es-soft,#es-extra .es-dark{padding:44px 24px}}',
      '@media (max-width:620px){#es-extra .es-cards{grid-template-columns:1fr}#es-extra .es-model{grid-template-columns:1fr}#es-extra .es-model-img{min-height:160px;border-right:0;border-bottom:1px solid var(--es-line)}#es-extra .es-spec th{display:block;width:auto;padding-bottom:2px}#es-extra .es-spec td{display:block;padding-top:0;border-top:0}#es-extra .es-sec{padding:44px 0}}'
    ].join('\n');

    // ---------- Ícones (mesmos símbolos an-i-* e kc-i-box da anuscopio-descartavel-adulto-95x22mm.html) ----------
    var icons = `<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><defs>
  <!-- Poliestireno transparente: tubo transparente com o interior à vista -->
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
  <!-- Bolsa estéril individual: saqueta selada com o anuscópio -->
  <symbol id="an-i-pouch" viewBox="0 0 48 48">
    <rect class="nt-i-d" x="9" y="3" width="30" height="42" rx="4"/>
    <rect class="nt-i-l" x="9" y="3" width="30" height="8" rx="4"/>
    <rect class="nt-i-l" x="9" y="7" width="30" height="4"/>
    <rect class="nt-i-w" x="13.5" y="15" width="21" height="26" rx="2.5"/>
    <path class="es-i-sl" stroke-width="2.8" d="M19.5 29.5 L23.5 37.5"/>
    <path class="es-i-sd" stroke-width="5" d="M16.5 28.5 L27.5 19.5"/>
    <path class="es-i-sd" stroke-width="2.6" d="M17.5 24.5 L21 29"/>
    <circle class="nt-i-l" cx="29" cy="18.3" r="2.8"/>
  </symbol>
  <!-- Descartável, uso único: símbolo "não reutilizar" (2 riscado) -->
  <symbol id="an-i-single" viewBox="0 0 48 48">
    <circle class="nt-i-d" cx="24" cy="24" r="20"/>
    <path class="es-i-sw" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round" d="M17.5 18.5 a6.5 6.5 0 0 1 13 .5 c0 4.2 -5 7.2 -13 13.5 h13.5"/>
    <rect class="nt-i-w" x="19.5" y="-1" width="9" height="50" rx="4.5" transform="rotate(45 24 24)"/>
    <rect class="nt-i-l" x="21.5" y="1" width="5" height="46" rx="2.5" transform="rotate(45 24 24)"/>
  </symbol>
  <!-- Tamanho adulto 95 × 22 mm: tubo com cotas de comprimento e diâmetro -->
  <symbol id="an-i-size" viewBox="0 0 48 48">
    <rect class="nt-i-d" x="9" y="22" width="30" height="15" rx="2.5"/>
    <path class="nt-i-l" d="M39 23.5 H40 a6.5 6 0 0 1 0 12 H39 Z"/>
    <rect class="nt-i-w" x="14" y="27.5" width="20" height="4" rx="2"/>
    <path class="es-i-sl" stroke-width="2.8" d="M9 13 H46 M9 9.5 V16.5 M46 9.5 V16.5"/>
    <path class="es-i-sl" stroke-width="2.8" d="M3.5 22 V37 M1 22 H6 M1 37 H6"/>
  </symbol>
  <!-- Iluminação por fibra ótica: cabo de luz ligado ao tubo, luz a sair pela ponta -->
  <symbol id="an-i-fo" viewBox="0 0 48 48">
    <path class="es-i-sl" stroke-width="3.6" d="M4 45 C4 36 9 33 15 31"/>
    <g transform="rotate(-35 24 24)">
      <rect class="nt-i-d" x="8" y="18" width="27" height="13" rx="2.5"/>
      <rect class="nt-i-d" x="10" y="31" width="5" height="9" rx="2"/>
      <rect class="nt-i-w" x="17" y="22.5" width="15" height="4" rx="2"/>
      <path class="es-i-sl" stroke-width="2.8" d="M39 24.5 H46 M38.5 18.5 L44 15 M38.5 30.5 L44 34"/>
    </g>
  </symbol>
  <!-- Classe IIa e marcação CE: documento com o símbolo CE -->
  <symbol id="an-i-ce" viewBox="0 0 48 48">
    <rect class="nt-i-d" x="7" y="3" width="34" height="42" rx="4"/>
    <path class="es-i-sw" stroke-width="3.6" stroke-linecap="round" d="M22 14.5 a7.5 7.5 0 1 0 0 13 M34.5 14.5 a7.5 7.5 0 1 0 0 13 M26.5 21 H33"/>
    <rect class="nt-i-l" x="13" y="34" width="22" height="4.5" rx="2.25"/>
  </symbol>
    <!-- Caixa com 50 unidades (o mesmo kc-i-box da cureta KAI) -->
    <symbol id="kc-i-box" viewBox="0 0 48 48">
      <path class="nt-i-l" d="M4 18 L13 9 H45 L36 18 Z"/>
      <path class="nt-i-d" d="M36 18 L45 9 V31 L36 40 Z"/>
      <rect class="nt-i-d" x="4" y="18" width="32" height="22"/>
      <path class="es-i-sw" stroke-width="1.6" d="M36 18 V40 M4 18 H36 L45 9"/>
      <rect class="nt-i-w" x="8.5" y="23" width="17" height="6.5" rx="1.6"/>
      <rect class="nt-i-l" x="8.5" y="32.5" width="10" height="3" rx="1.5"/>
    </symbol>
</defs></svg>`;
    var ico = function (id) { return '<div class="es-ico"><svg aria-hidden="true"><use href="#' + id + '"/></svg></div>'; };

    // ---------- Descrição curta (substitui o texto "Cureta Dermatologica KAI 4mm") ----------
    var DESC_CHAVE = 'poliestireno';   // texto que identifica o bloco da descrição original
    var descHtml = `
      <p>Anuscópio (proctoscópio) descartável de adulto da Gima, com tubo de <strong>95 mm</strong> e <strong>22 mm</strong> de diâmetro, em poliestireno transparente.</p>
      <ul>
        <li>Embalado individualmente em <strong>bolsa estéril</strong></li>
        <li>Descartável, para <strong>uso único</strong></li>
        <li>Comprimento total de 155 mm</li>
        <li>Classe IIa, marcação CE 0476</li>
        <li>Caixa com <strong>50 unidades</strong></li>
      </ul>`;

    // ---------- Secções (entram por baixo da ficha da loja, antes do rodapé) ----------
    var LOJA = 'https://www.speculum.pt/';
    var html = `
      <div id="es-extra">
        ${icons}
        <section class="es-sec" aria-labelledby="an-caracteristicas">
          <div class="es-grid2">
            <div>
              <span class="es-kicker">Características</span>
              <h2 class="es-title" id="an-caracteristicas">Um anuscópio novo e estéril para cada exame.</h2>
              <p class="es-lead">Feito pela Gima em poliestireno e embalado um a um numa bolsa estéril. É descartável: usa-se uma vez e deita-se fora, sem limpeza nem reesterilização.</p>
              <div class="es-feats">
                <div class="es-feat">${ico('an-i-tube')}<div><h3>Poliestireno transparente</h3><p>Corpo em poliestireno (PS), um plástico rígido e transparente, como se vê nas fotografias da Gima.</p></div></div>
                <div class="es-feat">${ico('an-i-pouch')}<div><h3>Bolsa estéril individual</h3><p>Cada anuscópio vem selado na sua própria bolsa estéril, para abrir só no momento do exame.</p></div></div>
                <div class="es-feat">${ico('an-i-single')}<div><h3>Uso único</h3><p>Produto descartável, para um só doente. Depois do exame vai para o lixo, sem passar pela esterilização.</p></div></div>
                <div class="es-feat">${ico('an-i-size')}<div><h3>Tamanho de adulto</h3><p>Tubo com 95 mm de comprimento e 22 mm de diâmetro, e 155 mm de comprimento total.</p></div></div>
              </div>
            </div>
            <div>
              <figure class="es-photo an-photo"><img src="${IMG}anu-foto.webp" alt="Anuscópio descartável Gima 25957, transparente, com o tubo, a aba e o cabo lateral, sobre fundo azul" width="940" height="853" loading="lazy"></figure>
              <p class="es-caption">O anuscópio 25957 no catálogo Gima de ginecologia e proctologia de 2024.</p>
            </div>
          </div>
        </section>

        <section class="es-dark" aria-labelledby="an-pormenor">
          <h2 class="es-title" id="an-pormenor">Pensado ao pormenor.</h2>
          <div class="es-cards">
            <article class="es-card">${ico('an-i-fo')}<h3>Pronto para fibra ótica</h3><p>Segundo a Gima, a cabeça de iluminação de fibra ótica Gima 25953 encaixa e ilumina os seus anuscópios e proctoscópios descartáveis. Liga-se a uma fonte de luz por cabo de fibra ótica ou a um sistema LED.</p></article>
            <article class="es-card">${ico('an-i-ce')}<h3>Classe IIa, marcação CE</h3><p>Dispositivo médico de classe IIa, com a marcação CE 0476 indicada no catálogo da Gima.</p></article>
            <article class="es-card">${ico('kc-i-box')}<h3>Caixa de 50</h3><p>50 anuscópios por caixa, cada um na sua bolsa estéril.</p></article>
          </div>
        </section>

        <section class="es-soft" aria-labelledby="an-especificacoes">
          <span class="es-kicker">Especificações</span>
          <h2 class="es-title" id="an-especificacoes">Anuscópio Gima 25957.</h2>
          <div class="es-specwrap">
            <div class="es-spec">
              <h3>Ficha do produto</h3>
              <table><tbody>
                <tr><th scope="row">Referência Speculum</th><td>GM0025957</td></tr>
                <tr><th scope="row">Referência Gima</th><td>25957 (Proctoscope, adult)</td></tr>
                <tr><th scope="row">Fabricante</th><td>Gima S.p.A., Itália</td></tr>
                <tr><th scope="row">GTIN</th><td>08023279259575</td></tr>
                <tr><th scope="row">CND</th><td>Z12020603</td></tr>
                <tr><th scope="row">Material</th><td>Poliestireno (PS)</td></tr>
                <tr><th scope="row">A · cabo</th><td>110,5 mm</td></tr>
                <tr><th scope="row">B · comprimento total</th><td>155 mm</td></tr>
                <tr><th scope="row">C · tubo</th><td>95 mm</td></tr>
                <tr><th scope="row">D</th><td>17,8 mm<small>Cota D do desenho da Gima</small></td></tr>
                <tr><th scope="row">E · diâmetro</th><td>22 mm</td></tr>
                <tr><th scope="row">Canal lateral</th><td>Ø 10,5 mm</td></tr>
                <tr><th scope="row">Esterilidade</th><td>Estéril, em bolsa individual</td></tr>
                <tr><th scope="row">Utilização</th><td>Uso único</td></tr>
                <tr><th scope="row">Classe</th><td>IIa, marcação CE 0476</td></tr>
                <tr><th scope="row">Embalagem</th><td>50 unidades por caixa</td></tr>
              </tbody></table>
            </div>
            <figure class="es-spec kc-pack an-cotas">
              <img src="${IMG}anu-cotas.webp" alt="Desenho técnico da Gima com as cotas A a E do anuscópio: 110,5, 155, 95, 17,8 e 22 mm" width="853" height="640" loading="lazy">
              <figcaption><span>Desenho técnico</span><strong>Cotas A a E, em milímetros</strong><em>Desenho da Gima · <a href="${LOJA}files/files/pdfs/GM0025957.pdf" target="_blank" rel="noopener">ficha em PDF</a></em></figcaption>
            </figure>
          </div>
        </section>

        <section class="es-sec" aria-labelledby="an-relacionados">
          <span class="es-kicker">Relacionados</span>
          <h2 class="es-title" id="an-relacionados">Na mesma secção da loja.</h2>
          <p class="es-lead">Os tubos descartáveis Heine Unispec, de anuscopia e retoscopia, e o gel lubrificante em saqueta.</p>
          <div class="kc-rel">
            <a class="kc-rel-card" href="${LOJA}pt/produtos/1790-outros/52982-anuscopio-descartadulto-85x20mmunispec" target="_top"><span class="kc-rel-img"><img src="${LOJA}files/images/products/FT0319925.jpg" alt="" width="122" height="340" loading="lazy"></span><strong>Anuscópio Unispec 85 × 20 mm</strong><small>Ref. FT0319925 · 25 unidades</small><em>Ver detalhes →</em></a>
            <a class="kc-rel-card" href="${LOJA}pt/produtos/1790-outros/52981-retoscopio-unispec-250x20mm-desc" target="_top"><span class="kc-rel-img"><img src="${LOJA}files/images/products/FT0318825.jpg" alt="" width="122" height="340" loading="lazy"></span><strong>Retoscópio Unispec 250 × 20 mm</strong><small>Ref. FT0318825 · 25 unidades</small><em>Ver detalhes →</em></a>
            <a class="kc-rel-card" href="${LOJA}pt/produtos/742-gel/45436-gel-lubrificante-5g-saqueta" target="_top"><span class="kc-rel-img"><img src="${LOJA}files/images/products/GM0029957.jpg" alt="" width="566" height="425" loading="lazy"></span><strong>Gel lubrificante 5 g (saqueta)</strong><small>Ref. GM0029957 · 100 unidades</small><em>Ver detalhes →</em></a>
          </div>
        </section>
      </div>`;

    // ---------- Altura da moldura ----------
    // O cartão "Associado a:" da loja fica por cima do fim do conteúdo (no computador).
    // Reserva espaço por baixo dos Downloads para não tapar as nossas secções.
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
        var h = Math.max(doc.body.scrollHeight, doc.documentElement.scrollHeight, 700);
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

    // Troca a fotografia principal (é um fundo CSS) pela imagem oficial da Gima.
    function replacePhoto(doc) {
      var ph = doc.querySelector('.detail-product-image');
      if (!ph || ph.getAttribute('data-es-photo')) return;
      ph.style.backgroundImage = 'url("' + IMG + 'anu-anuscopio.webp")';
      ph.style.backgroundSize = 'contain';
      ph.style.backgroundRepeat = 'no-repeat';
      ph.style.backgroundPosition = 'center';
      ph.setAttribute('data-es-photo', '1');
      ph.setAttribute('role', 'img');
      ph.setAttribute('aria-label', 'Anuscópio descartável Gima 25957, transparente, com o tubo, a aba e o cabo lateral');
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
