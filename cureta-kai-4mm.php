<?php
/**
 * SPECULUM — Cureta dermatológica KAI 4 mm | página PHP com a ficha da loja e conteúdo melhorado.
 * Instalar em https://www.speculum.pt/cureta-kai-4mm.php
 *
 * Como funciona (igual à endosampler.php):
 *  - Mostra a ficha original da loja (login, carrinho, formulário "Peça mais informações")
 *    numa moldura (iframe) com ?embed=1, para o .htaccess não a redirecionar de volta.
 *  - Troca a descrição curta ("Cureta Dermatologica KAI 4mm") e a fotografia principal, e
 *    acrescenta por baixo as secções da cureta-dermatologica-kai-4mm.html (esta ficha da loja
 *    não tem secção "Especificações", por isso as secções entram antes do rodapé).
 *  - Plano B se a moldura falhar, saída de molduras aninhadas, a janela acompanha a navegação,
 *    imagens da speculum.pt (pasta images/products ao lado deste ficheiro).
 *
 * Compatível com PHP 5.6. Fontes dos textos: kaimedical.jp (página MK404 e catálogo
 * "Biopsy Punch and Dermal Curette"), pfm medical (distribuidor europeu), verificadas em 2026-11-30.
 */
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: private, no-store, max-age=0');
header('X-Content-Type-Options: nosniff');

$produtoId   = '51820-';
$produtoPath = '/pt/produtos/827-curetas/51820-cureta-dermatologica-kai-4mm';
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
  <title>Cureta dermatológica KAI 4 mm – Lâmina em anel | SPECULUM</title>
  <meta name="description" content="Cureta dermatológica descartável KAI de 4 mm: lâmina em anel de aço inoxidável, afiada e sem costura, cabo canelado, estéril por raios gama, caixa de 20 unidades.">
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
  <div id="aviso" role="status">Não foi possível apresentar a ficha da loja nesta página. Para ver o preço, o carrinho e o formulário de contacto, <a href="<?php echo e($produtoUrl); ?>" target="_top">abra a página original da Cureta dermatológica KAI 4 mm</a>.</div>
  <iframe id="site-original"
          src="<?php echo e($iframeUrl); ?>"
          title="SPECULUM: ficha da Cureta dermatológica KAI 4 mm"
          loading="eager"></iframe>
  <noscript><p style="max-width:1100px;margin:20px auto;padding:0 18px">Esta página precisa de JavaScript. <a href="<?php echo e($produtoUrl); ?>">Abrir a página original da Cureta dermatológica KAI 4 mm</a>.</p></noscript>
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
      // ---- Cureta KAI (kc-*) ----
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

    // ---------- Ícones (mesmos símbolos kc-i-* da cureta-dermatologica-kai-4mm.html) ----------
    var icons = `<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><defs>
    <!-- Lâmina em anel: ponta da cureta com o anel cortante, visto em perspetiva -->
    <symbol id="kc-i-ring" viewBox="0 0 48 48">
      <g transform="rotate(-38 24 24)">
        <path class="nt-i-d" d="M21 22.4 L43.5 19.8 a4.2 4.2 0 0 1 0 8.4 L21 25.6 Z"/>
        <path class="es-i-sd" stroke-width="2.6" d="M14.5 24 H22"/>
        <ellipse class="nt-i-l" cx="9" cy="24" rx="7.6" ry="11"/>
        <ellipse class="nt-i-d" cx="10.6" cy="24" rx="6.2" ry="10.4"/>
        <ellipse class="nt-i-w" cx="11.2" cy="24" rx="3.6" ry="7.2"/>
      </g>
    </symbol>
    <!-- Cabo canelado: estrias retas para firmeza -->
    <symbol id="kc-i-grip" viewBox="0 0 48 48">
      <g transform="rotate(-35 24 24)">
        <rect class="nt-i-d" x="3" y="16" width="42" height="16" rx="8"/>
        <rect class="nt-i-l" x="35" y="16" width="10" height="16" rx="5"/>
        <rect class="nt-i-l" x="35" y="16" width="5" height="16"/>
        <rect class="nt-i-w" x="11" y="19.5" width="1.8" height="9" rx=".9"/>
        <rect class="nt-i-w" x="15.5" y="19.5" width="1.8" height="9" rx=".9"/>
        <rect class="nt-i-w" x="20" y="19.5" width="1.8" height="9" rx=".9"/>
        <rect class="nt-i-w" x="24.5" y="19.5" width="1.8" height="9" rx=".9"/>
        <rect class="nt-i-w" x="29" y="19.5" width="1.8" height="9" rx=".9"/>
      </g>
    </symbol>
    <!-- Tamanho gravado no cabo: etiqueta "4" -->
    <symbol id="kc-i-size" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M2 21.5 L10 15 H41 a5 5 0 0 1 5 5 V28 a5 5 0 0 1 -5 5 H10 L2 26.5 Z"/>
      <rect class="nt-i-l" x="16" y="13" width="18" height="22" rx="4"/>
      <path class="es-i-sw" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" d="M27.5 18 L20.5 27 H30 M27 18 V31"/>
    </symbol>
    <!-- Estéril e de uso único: saqueta selada com a cureta -->
    <symbol id="kc-i-sterile" viewBox="0 0 48 48">
      <rect class="nt-i-d" x="9" y="3" width="30" height="42" rx="4"/>
      <rect class="nt-i-l" x="9" y="3" width="30" height="8" rx="4"/>
      <rect class="nt-i-l" x="9" y="7" width="30" height="4"/>
      <rect class="nt-i-w" x="13.5" y="15" width="21" height="26" rx="2.5"/>
      <path class="es-i-sl" stroke-width="3.4" d="M18.5 36 L28 22.5"/>
      <circle class="es-i-sd" stroke-width="2.2" cx="29.6" cy="20.2" r="2.6"/>
    </symbol>
    <!-- Lâmina virada para baixo e marca de orientação no cabo -->
    <symbol id="kc-i-orient" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M9 19.5 L44 16 a3 3 0 0 1 3 3 V25 a3 3 0 0 1 -3 3 L9 24.5 a2.5 2.5 0 0 1 0 -5 Z"/>
      <path class="nt-i-l" d="M18 22 L33 18.6 V25.4 Z"/>
      <path class="es-i-sd" stroke-width="2.6" d="M7 22 V30"/>
      <circle class="es-i-sd" stroke-width="3.2" cx="7" cy="37" r="6"/>
      <path class="es-i-sl" stroke-width="2.8" d="M20 41 V33 M16.5 36.5 L20 33 L23.5 36.5" transform="rotate(180 20 37)"/>
    </symbol>
    <!-- Esterilizada por raios gama: ondas a atravessar a saqueta -->
    <symbol id="kc-i-gamma" viewBox="0 0 48 48">
      <rect class="nt-i-d" x="19" y="13" width="26" height="32" rx="4"/>
      <rect class="nt-i-l" x="19" y="13" width="26" height="7" rx="4"/>
      <rect class="nt-i-l" x="19" y="16" width="26" height="4"/>
      <rect class="nt-i-w" x="23" y="24" width="18" height="17" rx="2.2"/>
      <path class="es-i-sd" stroke-width="2.8" d="M27.5 37 L36.5 28"/>
      <g transform="rotate(45 11 11)">
        <path class="es-i-sl" stroke-width="2.8" d="M1 4.5 q2.2 -3 4.4 0 t4.4 0 t4.4 0 t4.4 0"/>
        <path class="es-i-sl" stroke-width="2.8" d="M1 11 q2.2 -3 4.4 0 t4.4 0 t4.4 0 t4.4 0"/>
        <path class="es-i-sl" stroke-width="2.8" d="M1 17.5 q2.2 -3 4.4 0 t4.4 0 t4.4 0 t4.4 0"/>
      </g>
    </symbol>
    <!-- Caixa dispensadora de 20 unidades -->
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
    var DESC_CHAVE = 'cureta';   // texto que identifica o bloco da descrição original
    var descHtml = `
      <p>Cureta dermatológica descartável da KAI Medical, com lâmina em anel de <strong>4 mm</strong>, para remover tecido mole de lesões cutâneas superficiais com o mínimo de dano no tecido à volta.</p>
      <ul>
        <li>Lâmina de aço inoxidável, afiada e sem costura, com corte de um só lado</li>
        <li>Cabo canelado, com marca de orientação e o tamanho gravado</li>
        <li>Estéril (raios gama) e de <strong>uso único</strong>, em embalagem individual</li>
        <li>Caixa dispensadora com <strong>20 unidades</strong></li>
      </ul>
      <p>Também disponível em 3, 5 e 7 mm.</p>`;

    // ---------- Secções (entram por baixo da ficha da loja, antes do rodapé) ----------
    var LOJA = 'https://www.speculum.pt/';
    var html = `
      <div id="es-extra">
        ${icons}
        <section class="es-sec" aria-labelledby="kc-caracteristicas">
          <div class="es-grid2">
            <div>
              <span class="es-kicker">Características</span>
              <h2 class="es-title" id="kc-caracteristicas">Curetagem precisa, sem danificar o tecido à volta.</h2>
              <p class="es-lead">A cureta remove alterações superficiais da pele com o mínimo de dano no tecido circundante. A KAI desenhou-a para tornar a remoção de tecido mole mais simples.</p>
              <div class="es-feats">
                <div class="es-feat">${ico('kc-i-ring')}<div><h3>Lâmina afiada e sem costura</h3><p>Anel de aço inoxidável com um só lado cortante, muito afiado, para uma curetagem eficaz em tecido mole ou frágil.</p></div></div>
                <div class="es-feat">${ico('kc-i-grip')}<div><h3>Cabo canelado</h3><p>As estrias retas ao longo do cabo dão uma pega firme e controlo durante a raspagem.</p></div></div>
                <div class="es-feat">${ico('kc-i-size')}<div><h3>Tamanho gravado no cabo</h3><p>O diâmetro está gravado em relevo em cada cureta, para identificar o tamanho de imediato.</p></div></div>
                <div class="es-feat">${ico('kc-i-sterile')}<div><h3>Estéril e de uso único</h3><p>Cada cureta vem numa embalagem individual estéril, pronta a usar e para deitar fora depois.</p></div></div>
              </div>
            </div>
            <div>
              <figure class="es-photo"><img src="${IMG}kai-cureta-anel.webp" alt="Pormenor da lâmina em anel de aço inoxidável na ponta do cabo verde" width="1200" height="1200" loading="lazy"></figure>
              <p class="es-caption">A lâmina em anel, de aço inoxidável, é contínua e sem costura. Está virada para baixo quando a marca de orientação do cabo fica para cima.</p>
            </div>
          </div>
        </section>

        <section class="es-dark" aria-labelledby="kc-desenho">
          <h2 class="es-title" id="kc-desenho">Pensada ao pormenor.</h2>
          <div class="es-cards">
            <article class="es-card">${ico('kc-i-orient')}<h3>Marca de orientação</h3><p>Um índice em relevo no cabo marca o lado de cima. Com a marca para cima, a lâmina fica virada para baixo, na posição certa para raspar.</p></article>
            <article class="es-card">${ico('kc-i-gamma')}<h3>Esterilizada por raios gama</h3><p>Esterilização por radiação gama e prazo de validade de 5 anos. É um dispositivo de classe IIa, com marcação CE.</p></article>
            <article class="es-card">${ico('kc-i-box')}<h3>Caixa dispensadora</h3><p>20 curetas por caixa, cada uma na sua saqueta, com código de barras GS1-128 para a rastreabilidade.</p></article>
          </div>
        </section>

        <section class="es-sec" aria-labelledby="kc-utilizacao">
          <span class="es-kicker">Utilização</span>
          <h2 class="es-title" id="kc-utilizacao">Tratamento de lesões cutâneas e biópsia de pele.</h2>
          <p class="es-lead">A cureta serve para retirar tecido mole da zona afetada. Segundo a KAI Medical e o distribuidor europeu pfm medical, as indicações incluem:</p>
          <div class="kc-use">
            <ul class="kc-use-list">
              <li>Queratose seborreica</li>
              <li>Calos e calosidades (clavus e tiloma)</li>
              <li>Verrugas, incluindo verrugas plantares</li>
              <li>Onicomicose (tinea unguium)</li>
              <li>Carcinoma basocelular</li>
              <li>Outras neoplasias cutâneas benignas</li>
              <li>Biópsia de pele</li>
            </ul>
            <figure class="kc-use-photo"><img src="${IMG}kai-cureta-uso-02.webp" alt="Exemplo de curetagem num dedo do pé com a cureta KAI" width="900" height="759" loading="lazy"></figure>
            <figure class="kc-use-photo"><img src="${IMG}kai-cureta-uso-05.webp" alt="Exemplo de curetagem no pé com a cureta KAI" width="900" height="759" loading="lazy"></figure>
          </div>
          <p class="es-caption">Exemplos de utilização: fotografias da KAI Medical.</p>
        </section>

        <section class="es-soft" aria-labelledby="kc-especificacoes">
          <span class="es-kicker">Especificações</span>
          <h2 class="es-title" id="kc-especificacoes">Cureta KAI de 4 mm.</h2>
          <div class="es-specwrap">
            <div class="es-spec">
              <h3>Ficha do produto</h3>
              <table><tbody>
                <tr><th scope="row">Referência Speculum</th><td>GM0022604</td></tr>
                <tr><th scope="row">Referência KAI</th><td>MK404 (50104)</td></tr>
                <tr><th scope="row">Fabricante</th><td>KAI Industries, Japão (mandatário europeu: Kai Europe GmbH)</td></tr>
                <tr><th scope="row">Diâmetro da lâmina</th><td>4 mm</td></tr>
                <tr><th scope="row">Lâmina</th><td>Em anel, aço inoxidável, sem costura, corte de um só lado</td></tr>
                <tr><th scope="row">Cabo</th><td>Canelado, com marca de orientação e tamanho gravado</td></tr>
                <tr><th scope="row">Esterilização</th><td>Raios gama · validade de 5 anos</td></tr>
                <tr><th scope="row">Utilização</th><td>Uso único</td></tr>
                <tr><th scope="row">Classe</th><td>IIa (Europa), marcação CE</td></tr>
                <tr><th scope="row">Embalagem</th><td>20 unidades por caixa dispensadora</td></tr>
              </tbody></table>
            </div>
            <figure class="es-spec kc-pack">
              <img src="${IMG}kai-cureta-saquetas.webp" alt="Curetas KAI nas saquetas individuais estéreis, frente e verso" width="1200" height="1200" loading="lazy">
              <figcaption><span>Embalagem</span><strong>Saqueta individual estéril</strong><em>Caixa dispensadora com 20 unidades</em></figcaption>
            </figure>
          </div>
        </section>

        <section class="es-sec" aria-labelledby="kc-tamanhos">
          <span class="es-kicker">Outros tamanhos</span>
          <h2 class="es-title" id="kc-tamanhos">A mesma cureta, noutros diâmetros.</h2>
          <p class="es-lead">Escolha o diâmetro pelo tamanho da lesão. A Speculum tem a cureta KAI em 3, 4, 5 e 7 mm.</p>
          <div class="kc-rel">
            <a class="kc-rel-card" href="${LOJA}pt/produtos/827-curetas/49619-cureta-dermatologica-kai-3mm" target="_top"><span class="kc-rel-img"><img src="${LOJA}files/images/products/GM0022603.jpg" alt="" width="566" height="425" loading="lazy"></span><strong>Cureta KAI 3 mm</strong><small>Ref. GM0022603 · 20 unidades</small><em>Ver detalhes →</em></a>
            <a class="kc-rel-card" href="${LOJA}pt/produtos/827-curetas/51728-cureta-dermatologica-kai-5mm" target="_top"><span class="kc-rel-img"><img src="${LOJA}files/images/products/GM0022605.jpg" alt="" width="566" height="425" loading="lazy"></span><strong>Cureta KAI 5 mm</strong><small>Ref. GM0022605 · 20 unidades</small><em>Ver detalhes →</em></a>
            <a class="kc-rel-card" href="${LOJA}pt/produtos/827-curetas/51775-cureta-dermatologica-kai-7mm" target="_top"><span class="kc-rel-img"><img src="${LOJA}files/images/products/GM0022606.jpg" alt="" width="566" height="425" loading="lazy"></span><strong>Cureta KAI 7 mm</strong><small>Ref. GM0022606 · 20 unidades</small><em>Ver detalhes →</em></a>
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

    // Troca a fotografia principal (é um fundo CSS) pela imagem oficial da KAI Medical.
    function replacePhoto(doc) {
      var ph = doc.querySelector('.detail-product-image');
      if (!ph || ph.getAttribute('data-es-photo')) return;
      ph.style.backgroundImage = 'url("' + IMG + 'kai-cureta-anel.webp")';
      ph.style.backgroundSize = 'contain';
      ph.style.backgroundRepeat = 'no-repeat';
      ph.style.backgroundPosition = 'center';
      ph.setAttribute('data-es-photo', '1');
      ph.setAttribute('role', 'img');
      ph.setAttribute('aria-label', 'Cureta dermatológica KAI de 4 mm: pormenor da lâmina em anel na ponta do cabo verde');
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
