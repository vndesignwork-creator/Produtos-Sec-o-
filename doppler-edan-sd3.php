<?php
/**
 * SPECULUM — Doppler fetal EDAN SD3 (Ref. ED0000SD3) | página PHP com a ficha da loja e conteúdo
 * melhorado. Instalar em https://www.speculum.pt/doppler-edan-sd3.php
 *
 * Como funciona (igual à anuscopio-95x22.php e à cureta-kai-4mm.php):
 *  - Mostra a ficha original da loja (login, carrinho, formulário "Peça mais informações")
 *    numa moldura (iframe) com ?embed=1, para o .htaccess não a redirecionar de volta.
 *  - Troca a descrição curta ("Doppler portátil com ecrã OLED...") e a fotografia principal
 *    (a da loja tem marca de água), e acrescenta por baixo as secções da doppler-edan-sd3.html
 *    (esta ficha da loja não tem secção "Especificações", por isso as secções entram antes do rodapé).
 *  - Plano B se a moldura falhar, saída de molduras aninhadas, a janela acompanha a navegação,
 *    imagens da speculum.pt (pasta images/products ao lado deste ficheiro).
 *
 * Substitui a tentativa anterior doppler_edan_sd3_expandido.php (não é usada por este ficheiro).
 * Compatível com PHP 5.6. Fontes dos textos: data sheet EDAN "SD3 Series" V1.0 (2018-05-24) e brochura
 * SD3 da EDAN USA, folheto EDASD3.02 e PDF da Speculum ED0000SD3, verificadas em 2026-12-03.
 */
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: private, no-store, max-age=0');
header('X-Content-Type-Options: nosniff');

$produtoId   = '43438-';
$produtoPath = '/pt/produtos/380-dopplers/43438-doppler-edan-sd3';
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
  <title>Doppler fetal EDAN SD3 | SPECULUM</title>
  <meta name="description" content="Doppler fetal de bolso EDAN SD3: ecrã OLED com a frequência cardíaca fetal em tempo real (50–240 bpm, ±2 bpm), altifalante de 2 W, sondas intercambiáveis de 2 ou 3 MHz à prova de água e três pilhas AA.">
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
  <div id="aviso" role="status">Não foi possível apresentar a ficha da loja nesta página. Para ver o preço, o carrinho e o formulário de contacto, <a href="<?php echo e($produtoUrl); ?>" target="_top">abra a página original do Doppler fetal EDAN SD3</a>.</div>
  <iframe id="site-original"
          src="<?php echo e($iframeUrl); ?>"
          title="SPECULUM: ficha do Doppler fetal EDAN SD3"
          loading="eager"></iframe>
  <noscript><p style="max-width:1100px;margin:20px auto;padding:0 18px">Esta página precisa de JavaScript. <a href="<?php echo e($produtoUrl); ?>">Abrir a página original do Doppler fetal EDAN SD3</a>.</p></noscript>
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
      // ---- Doppler SD3 (sd-*) ----
      '#es-extra .sd-photo img{aspect-ratio:1/1;object-fit:contain}',
      '#es-extra .es-spec td small{display:block;margin-top:2px;color:var(--es-muted);font-size:12px}',
      '#es-extra .sd-models{grid-template-columns:repeat(3,minmax(0,1fr))}',
      '#es-extra .sd-models .es-model{grid-template-columns:1fr;align-items:stretch}',
      '#es-extra .sd-models .es-model-img{min-height:210px;border-right:0;border-bottom:1px solid var(--es-line)}',
      '#es-extra a.es-model{color:inherit;text-decoration:none;transition:.2s ease}',
      '#es-extra a.es-model:hover{transform:translateY(-3px);border-color:#9fd7ea}',
      '#es-extra .es-model em{display:block;margin-top:12px;color:#005a85;font-style:normal;font-size:13px;font-weight:700}',
      '#es-extra .sd-nota{max-width:820px;margin-top:20px;color:var(--es-muted);font-size:13px;line-height:1.6}',
      '#es-extra .sd-doc{align-self:start;grid-template-rows:auto auto}',
      '#es-extra .sd-side{display:grid;grid-template-rows:auto minmax(0,1fr);gap:19px}',
      '#es-extra .sd-probe img{min-height:180px;max-height:300px}',
      '#es-extra .sd-doc img{height:auto;min-height:0;object-fit:contain}',
      '#es-extra .sd-photo img{max-width:300px;margin:0 auto}',
      '#es-extra .kc-rel-img{position:relative;overflow:hidden}',
      '#es-extra .kc-rel-img img{position:absolute;inset:16px;width:calc(100% - 32px);height:calc(100% - 32px)}',
      '@media (max-width:991px){#es-extra .sd-models{grid-template-columns:1fr 1fr}}',
      '@media (max-width:620px){#es-extra .sd-models{grid-template-columns:1fr}}',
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

    // ---------- Ícones (os mesmos símbolos sd-i-* da doppler-edan-sd3.html) ----------
    var icons = `<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><defs>
    <clipPath id="nt-half-right"><rect x="24" y="0" width="24" height="48"/></clipPath>
    <!-- ===== Doppler EDAN SD3 (sd-i-*) ===== -->
    <!-- Frequência cardíaca fetal em tempo real: coração em dois tons com o traçado do pulso -->
    <symbol id="sd-i-fhr" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M24 43 C14 35.5 4 28 4 17.5 C4 10.5 9.3 5.5 15.5 5.5 C19.3 5.5 22.3 7.6 24 10.6 C25.7 7.6 28.7 5.5 32.5 5.5 C38.7 5.5 44 10.5 44 17.5 C44 28 34 35.5 24 43 Z"/>
      <path class="nt-i-l" clip-path="url(#nt-half-right)" d="M24 43 C14 35.5 4 28 4 17.5 C4 10.5 9.3 5.5 15.5 5.5 C19.3 5.5 22.3 7.6 24 10.6 C25.7 7.6 28.7 5.5 32.5 5.5 C38.7 5.5 44 10.5 44 17.5 C44 28 34 35.5 24 43 Z"/>
      <path class="es-i-sw" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round" d="M7 22 H15.5 L19 15 L24 29 L28 19 L30.5 22 H41"/>
    </symbol>
    <!-- Ecrã OLED: aparelho de bolso com o ecrã aceso e o altifalante -->
    <symbol id="sd-i-pocket" viewBox="0 0 48 48">
      <rect class="nt-i-d" x="11" y="3" width="26" height="42" rx="5"/>
      <rect class="nt-i-w" x="15" y="8" width="18" height="15" rx="2"/>
      <rect class="nt-i-l" x="18" y="12" width="3" height="7" rx="1"/>
      <rect class="nt-i-l" x="23" y="12" width="7" height="7" rx="1.5"/>
      <circle class="nt-i-l" cx="24" cy="34" r="6.5"/>
      <circle class="nt-i-w" cx="24" cy="34" r="2.2"/>
    </symbol>
    <!-- Altifalante com volume ajustável: altifalante e ondas de som -->
    <symbol id="sd-i-speaker" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M4 17 H12 L23 7 V41 L12 31 H4 Z"/>
      <rect class="nt-i-l" x="4" y="17" width="8" height="14"/>
      <path class="es-i-sl" stroke-width="3.6" d="M29 18.5 a7.5 7.5 0 0 1 0 11"/>
      <path class="es-i-sd" stroke-width="3.6" d="M34 13 a15 15 0 0 1 0 22"/>
      <path class="es-i-sl" stroke-width="3.6" d="M39 8 a22 22 0 0 1 0 32"/>
    </symbol>
    <!-- Sondas intercambiáveis de 2 e 3 MHz: sonda obstétrica com cabo e encaixe -->
    <symbol id="sd-i-probe" viewBox="0 0 48 48">
      <path class="es-i-sl" stroke-width="3.2" d="M39 24 C46 24 46 32 40 34 C34 36 36 44 44 45"/>
      <path class="nt-i-d" d="M8 9 C14 9 17 15 21 18 H40 a3 3 0 0 1 3 3 V27 a3 3 0 0 1 -3 3 H21 C17 33 14 39 8 39 Z"/>
      <rect class="nt-i-l" x="3" y="8" width="7" height="32" rx="3.5"/>
      <rect class="nt-i-l" x="27" y="16" width="6" height="16" rx="1.5"/>
    </symbol>
    <!-- Sondas à prova de água (IPX8): gota em dois tons, com ondas por baixo -->
    <symbol id="sd-i-drop" viewBox="0 0 48 48">
      <path class="nt-i-d" d="M24 3 C30 12 37 19.5 37 27.5 a13 13 0 0 1 -26 0 C11 19.5 18 12 24 3 Z"/>
      <path class="nt-i-l" clip-path="url(#nt-half-right)" d="M24 3 C30 12 37 19.5 37 27.5 a13 13 0 0 1 -26 0 C11 19.5 18 12 24 3 Z"/>
      <path class="es-i-sw" stroke-width="3" stroke-linecap="round" d="M17.5 28 a6.5 6.5 0 0 0 6.5 6.5"/>
      <path class="es-i-sl" stroke-width="3" d="M4 45 c3 -2.5 5 -2.5 8 0 s5 2.5 8 0 s5 -2.5 8 0 s5 2.5 8 0 s5 -2.5 8 0"/>
    </symbol>
    <!-- Desliga-se sozinho: botão de ligar com o arco do temporizador -->
    <symbol id="sd-i-auto" viewBox="0 0 48 48">
      <circle class="nt-i-d" cx="24" cy="24" r="16"/>
      <path class="es-i-sw" stroke-width="3.6" stroke-linecap="round" d="M18.5 18.5 a8 8 0 1 0 11 0 M24 14 V23"/>
      <path class="es-i-sl" stroke-width="3.6" d="M24 3 a21 21 0 1 1 -18.2 10.5"/>
      <path class="nt-i-l" d="M2 11 L10.5 9 L8.5 17.5 Z"/>
    </symbol>
    <!-- Três pilhas AA: três pilhas lado a lado -->
    <symbol id="sd-i-aa" viewBox="0 0 48 48">
      <rect class="nt-i-l" x="8" y="6" width="6" height="5" rx="1.5"/>
      <rect class="nt-i-l" x="21" y="6" width="6" height="5" rx="1.5"/>
      <rect class="nt-i-l" x="34" y="6" width="6" height="5" rx="1.5"/>
      <rect class="nt-i-d" x="4" y="10" width="14" height="34" rx="3"/>
      <rect class="nt-i-d" x="17" y="10" width="14" height="34" rx="3"/>
      <rect class="nt-i-d" x="30" y="10" width="14" height="34" rx="3"/>
      <path class="es-i-sw" stroke-width="1.6" d="M17.5 12 V42 M30.5 12 V42"/>
      <rect class="nt-i-l" x="7.5" y="30" width="7" height="10" rx="1.5"/>
      <rect class="nt-i-l" x="20.5" y="30" width="7" height="10" rx="1.5"/>
      <rect class="nt-i-l" x="33.5" y="30" width="7" height="10" rx="1.5"/>
      <path class="es-i-sw" stroke-width="2.4" stroke-linecap="round" d="M11 16 V22 M8 19 H14 M24 16 V22 M21 19 H27 M37 16 V22 M34 19 H40"/>
    </symbol>
</defs></svg>`;
    var ico = function (id) { return '<div class="es-ico"><svg aria-hidden="true"><use href="#' + id + '"/></svg></div>'; };

    // ---------- Descrição curta (substitui o texto "Doppler portátil com ecrã OLED...") ----------
    var DESC_CHAVE = 'oled';   // texto que identifica o bloco da descrição original
    var descHtml = `
      <p>Doppler ultrassónico de bolso da EDAN para ouvir os batimentos cardíacos fetais e ler a <strong>frequência cardíaca fetal</strong> (FCF) em tempo real.</p>
      <ul>
        <li>Ecrã <strong>OLED</strong> de 0,96 polegadas</li>
        <li>FCF de 50 a 240 bpm, exatidão de ±2 bpm</li>
        <li>Altifalante de 2 W com volume ajustável</li>
        <li>Sondas intercambiáveis de <strong>2 ou 3 MHz</strong>, à prova de água (IPX8)</li>
        <li>Três <strong>pilhas AA</strong>, 10 horas ou mais de uso</li>
      </ul>`;

    // ---------- Secções (entram por baixo da ficha da loja, antes do rodapé) ----------
    var LOJA = 'https://www.speculum.pt/';
    var html = `
      <div id="es-extra">
        ${icons}
        <section class="es-sec" aria-labelledby="sd-caracteristicas">
          <div class="es-grid2">
            <div>
              <span class="es-kicker">Características</span>
              <h2 class="es-title" id="sd-caracteristicas">Ouvir o coração do bebé, e ver o número.</h2>
              <p class="es-lead">O SD3 foi feito para a auscultação intermitente dos batimentos cardíacos fetais e para a deteção de rotina da frequência cardíaca fetal. Enquanto o som sai pelo altifalante, o ecrã mostra a frequência cardíaca fetal.</p>
              <div class="es-feats">
                <div class="es-feat">${ico('sd-i-fhr')}<div><h3>FCF em tempo real</h3><p>Mede de 50 a 240 bpm, com resolução de 1 bpm e exatidão de ±2 bpm, em modo Doppler de onda contínua.</p></div></div>
                <div class="es-feat">${ico('sd-i-pocket')}<div><h3>Ecrã OLED, numa só mão</h3><p>Ecrã OLED de 0,96 polegadas, a duas cores. O aparelho mede 168 × 31 × 67 mm e pesa cerca de 350 g com as pilhas.</p></div></div>
                <div class="es-feat">${ico('sd-i-speaker')}<div><h3>Altifalante integrado</h3><p>Os batimentos ouvem-se no altifalante de 2 W, com volume ajustável.</p></div></div>
                <div class="es-feat">${ico('sd-i-probe')}<div><h3>Sondas de 2 ou 3 MHz</h3><p>Sondas obstétricas plug-and-play, com cabo de 2 m. A de 2 MHz chega mais fundo, para a gravidez mais avançada. A de 3 MHz pode detetar o coração fetal logo às 9 semanas.</p></div></div>
              </div>
            </div>
            <div>
              <figure class="es-photo sd-photo"><img src="${IMG}sd3-ecra.webp" alt="Ecrã OLED do Doppler EDAN SD3 a mostrar 138 bpm" width="300" height="360" loading="lazy"></figure>
              <p class="es-caption">O ecrã OLED do SD3 mostra a FCF enquanto se ouvem os batimentos.</p>
            </div>
          </div>
        </section>

        <section class="es-dark" aria-labelledby="sd-pormenor">
          <h2 class="es-title" id="sd-pormenor">Pensado ao pormenor.</h2>
          <div class="es-cards">
            <article class="es-card">${ico('sd-i-drop')}<h3>Sondas à prova de água</h3><p>As sondas têm proteção IPX8. A unidade principal não tem proteção contra líquidos.</p></article>
            <article class="es-card">${ico('sd-i-auto')}<h3>Desliga-se sozinho</h3><p>Ao fim de 1 minuto sem sinal nem uso, o SD3 desliga-se. Também se desliga quando se troca de sonda.</p></article>
            <article class="es-card">${ico('sd-i-aa')}<h3>Três pilhas AA</h3><p>Pilhas alcalinas AA (LR6), fáceis de trocar, com 10 horas ou mais de funcionamento normal. Também aceita pilhas recarregáveis NiMH.</p></article>
          </div>
        </section>

        <section class="es-sec" aria-labelledby="sd-versoes">
          <span class="es-kicker">Versões</span>
          <h2 class="es-title" id="sd-versoes">A mesma família, três versões.</h2>
          <p class="es-lead">Todas têm o ecrã OLED e as sondas intercambiáveis. Mudam a alimentação e a gravação. Esta ficha é a do SD3, com pilhas AA.</p>
          <div class="es-models sd-models">
            <article class="es-model"><div class="es-model-img"><img src="${IMG}sd3-doppler.webp" alt="" width="600" height="600" loading="lazy"></div><div class="es-model-body"><span class="es-code">ED0000SD3 · esta ficha</span><h3>SD3</h3><p>Três pilhas AA. Sem gravação.</p><div class="es-chips"><span>Pilhas AA</span><span>≥ 10 h</span></div></div></article>
            <a class="es-model" href="${LOJA}pt/produtos/380-dopplers/50301-doppler-edan-sd3-plus" target="_top"><div class="es-model-img"><img src="${IMG}sd3-plus-pro.webp" alt="" width="407" height="513" loading="lazy"></div><div class="es-model-body"><span class="es-code">ED2560027</span><h3>SD3 Plus</h3><p>Bateria de iões de lítio recarregável. Desliga-se ao pousar a sonda no suporte. Sem gravação.</p><div class="es-chips"><span>Bateria de lítio</span><span>≥ 16 h</span></div><em>Ver detalhes →</em></div></a>
            <article class="es-model"><div class="es-model-img"><img src="${IMG}sd3-plus-pro.webp" alt="" width="407" height="513" loading="lazy"></div><div class="es-model-body"><span class="es-code">ED8362560027</span><h3>SD3 Pro</h3><p>Como o Plus, e ainda grava e reproduz o som dos batimentos.</p><div class="es-chips"><span>Bateria de lítio</span><span>Gravação</span></div></div></article>
          </div>
          <p class="sd-nota">A base de carregamento é opcional no SD3 Plus e no SD3 Pro. A sonda que vem com o aparelho depende da configuração encomendada. A gama tem ainda sondas vasculares de 4, 5 e 8 MHz, para o fluxo sanguíneo.</p>
        </section>

        <section class="es-soft" aria-labelledby="sd-especificacoes">
          <span class="es-kicker">Especificações</span>
          <h2 class="es-title" id="sd-especificacoes">Doppler EDAN SD3.</h2>
          <div class="es-specwrap">
            <div class="es-spec">
              <h3>Ficha do produto</h3>
              <table><tbody>
                <tr><th scope="row">Referência Speculum</th><td>ED0000SD3</td></tr>
                <tr><th scope="row">Fabricante</th><td>EDAN Instruments, Inc., Shenzhen, China</td></tr>
                <tr><th scope="row">Ecrã</th><td>OLED de 0,96 polegadas, duas cores</td></tr>
                <tr><th scope="row">Modo Doppler</th><td>Onda contínua (CW)</td></tr>
                <tr><th scope="row">Frequência das sondas</th><td>2 MHz ou 3 MHz (±10%)</td></tr>
                <tr><th scope="row">Intervalo de FCF</th><td>50 a 240 bpm</td></tr>
                <tr><th scope="row">Resolução / exatidão</th><td>1 bpm / ±2 bpm</td></tr>
                <tr><th scope="row">Sensibilidade</th><td>9 semanas de gestação<small>Com a sonda de 3 MHz</small></td></tr>
                <tr><th scope="row">Saída de áudio</th><td>2 W</td></tr>
                <tr><th scope="row">Alimentação</th><td>3 pilhas AA alcalinas (LR6) ou recarregáveis NiMH<small>≥ 10 horas de funcionamento normal</small></td></tr>
                <tr><th scope="row">Desligar automático</th><td>1 minuto sem sinal nem uso, ou ao trocar de sonda</td></tr>
                <tr><th scope="row">Dimensões</th><td>168 × 31 × 67 mm<small>Profundidade × largura × altura</small></td></tr>
                <tr><th scope="row">Peso</th><td>Cerca de 350 g, com as pilhas</td></tr>
                <tr><th scope="row">Sonda obstétrica</th><td>39 × 140 mm, menos de 100 g, cabo de 2 m</td></tr>
                <tr><th scope="row">Proteção contra a água</th><td>Sondas IPX8<small>Unidade principal sem proteção contra líquidos</small></td></tr>
                <tr><th scope="row">Segurança elétrica</th><td>Alimentação interna, tipo B</td></tr>
                <tr><th scope="row">Normas</th><td>IEC 60601-1, IEC 60601-1-2, IEC 60601-2-37, IEC 61266</td></tr>
                <tr><th scope="row">Funcionamento</th><td>+5 a +40 °C, humidade de 25% a 80%</td></tr>
              </tbody></table>
            </div>
            <div class="sd-side">
              <a class="es-doc sd-doc" href="${LOJA}files/files/pdfs/ED0000SD3%20%20%20%20%20%20%20%20%20.pdf" target="_blank" rel="noopener">
              <img src="${IMG}sd3-ficha.webp" alt="" width="900" height="636" loading="lazy">
              <div><span>Ficha técnica · PDF</span><strong>Doppler EDAN SD3, SD3 Plus e SD3 Pro</strong><em>Abrir a ficha da Speculum →</em></div>
            </a>
              <figure class="es-spec kc-pack sd-probe"><img src="${IMG}sd3-sonda.webp" alt="Sonda obstétrica do Doppler EDAN SD3, arrumada no topo do aparelho" width="470" height="300" loading="lazy"><figcaption><span>Sonda obstétrica</span><strong>2 ou 3 MHz, à prova de água (IPX8)</strong><em>39 × 140 mm, menos de 100 g, cabo de 2 m.</em></figcaption></figure>
            </div>
          </div>
        </section>

        <section class="es-sec" aria-labelledby="sd-relacionados">
          <span class="es-kicker">Relacionados</span>
          <h2 class="es-title" id="sd-relacionados">Outros dopplers EDAN.</h2>
          <p class="es-lead">Na mesma secção da loja: o SD1, o SD5 e o Sonotrax II.</p>
          <div class="kc-rel">
            <a class="kc-rel-card" href="${LOJA}pt/produtos/380-dopplers/50135-doppler-edan-sd1" target="_top"><span class="kc-rel-img"><img src="${LOJA}files/images/products/ED8362460628.jpg" alt="" width="425" height="425" loading="lazy"></span><strong>Doppler EDAN SD1</strong><small>Ref. ED8362460628</small><em>Ver detalhes →</em></a>
            <a class="kc-rel-card" href="${LOJA}pt/produtos/380-dopplers/43439-doppler-edan-sd5-sonda-2mhz" target="_top"><span class="kc-rel-img"><img src="${LOJA}files/images/products/ED0000SD5.jpg" alt="" width="913" height="709" loading="lazy"></span><strong>Doppler EDAN SD5, sonda de 2 MHz</strong><small>Ref. ED0000SD5</small><em>Ver detalhes →</em></a>
            <a class="kc-rel-card" href="${LOJA}pt/produtos/380-dopplers/45411-doppler-edan-sonotrax-ii" target="_top"><span class="kc-rel-img"><img src="${LOJA}files/images/products/EDSTRAXII.jpg" alt="" width="418" height="425" loading="lazy"></span><strong>Doppler EDAN Sonotrax II</strong><small>Ref. EDSTRAXII</small><em>Ver detalhes →</em></a>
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

    // Troca a fotografia principal (é um fundo CSS, com marca de água) pela imagem oficial da EDAN.
    function replacePhoto(doc) {
      var ph = doc.querySelector('.detail-product-image');
      if (!ph || ph.getAttribute('data-es-photo')) return;
      ph.style.backgroundImage = 'url("' + IMG + 'sd3-doppler.webp")';
      ph.style.backgroundSize = 'contain';
      ph.style.backgroundRepeat = 'no-repeat';
      ph.style.backgroundPosition = 'center';
      ph.setAttribute('data-es-photo', '1');
      ph.setAttribute('role', 'img');
      ph.setAttribute('aria-label', 'Doppler EDAN SD3 com a sonda encaixada no topo e o ecrã a mostrar 138 bpm');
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
