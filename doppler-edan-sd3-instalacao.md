# Instalar a página melhorada do Doppler EDAN SD3 em speculum.pt

**Resultado:** quem abrir a ficha do Doppler EDAN SD3 (produto 43438, Ref. ED0000SD3) continua a ver o cabeçalho, o login, o carrinho, o formulário "Peça mais informações" e os Downloads da loja, como hoje. Muda o seguinte:

- a descrição curta deixa de ser só "Doppler portátil com ecrã OLED…" e passa a ter a lista de características;
- a fotografia passa a ser a oficial da EDAN, sem a marca de água;
- por baixo da ficha aparecem as secções Características, Pensado ao pormenor, Versões (SD3, SD3 Plus e SD3 Pro), Especificações (com a ficha em PDF e a fotografia da sonda) e Relacionados (SD1, SD5 e Sonotrax II).

O botão "Voltar atrás" fica escondido, tal como no anuscópio e na cureta KAI.

> No servidor já existe um ficheiro antigo, `doppler_edan_sd3_expandido.php`, de uma tentativa anterior. A página nova **não o usa** e tem outro nome. Pode deixá-lo ficar ou apagá-lo depois de confirmar que a nova funciona.

## O que enviar para o servidor

| Ficheiro | Para onde (no servidor) |
|---|---|
| `doppler-edan-sd3.php` | `public_html/doppler-edan-sd3.php` |
| `images/products/sd3-doppler.webp` | `public_html/images/products/` |
| `images/products/sd3-ecra.webp` | `public_html/images/products/` |
| `images/products/sd3-plus-pro.webp` | `public_html/images/products/` |
| `images/products/sd3-ficha.webp` | `public_html/images/products/` |
| `images/products/sd3-sonda.webp` | `public_html/images/products/` |

A pasta `images/products` já existe no servidor, porque foi criada para a Endosampler.

1. Entre no **cPanel** e abra o **Gestor de Ficheiros** (File Manager).
2. Em `public_html`, clique em **Carregar** (Upload) e envie o `doppler-edan-sd3.php`.
3. Entre em `images/products` e carregue as 5 imagens.
4. Abra https://www.speculum.pt/doppler-edan-sd3.php no navegador. Deve ver a ficha com as secções novas por baixo. Nesta fase, a ficha antiga continua igual para toda a gente.

## Fazer a ficha antiga abrir a página nova (redirecionamento)

> Tal como na Endosampler, **não use o ecrã "Redirecionamentos" do cPanel**. É precisa uma exceção para o `?embed=1`, e esse ecrã não deixa pô-la.

1. No **Gestor de Ficheiros**, em `public_html`, confirme que os ficheiros ocultos estão visíveis (**Definições** → **Mostrar ficheiros ocultos**).
2. Clique com o botão direito no `.htaccess` e escolha **Transferir** (Download). Assim fica com uma cópia de segurança.
3. Clique com o botão direito no `.htaccess` e escolha **Editar**.
4. Procure as linhas da Endosampler, da cureta KAI e do anuscópio que já lá estão. Cole estas **logo a seguir** a elas:

```apache
# Doppler EDAN SD3: a ficha antiga abre a página melhorada (exceto quando é a própria página nova a pedi-la)
RewriteCond %{QUERY_STRING} !(^|&)embed=1(&|$)
RewriteRule ^pt/produtos/[^/]+/43438-[^/]*/?$ /doppler-edan-sd3.php [R=302,L]
```

5. Clique em **Guardar alterações**.
6. Abra https://www.speculum.pt/pt/produtos/380-dopplers/43438-doppler-edan-sd3. O endereço deve mudar para `/doppler-edan-sd3.php`.

**Se algo correr mal**, apague as 3 linhas e guarde. O site volta logo a ficar como estava.

## O que verificar depois de instalar

- A ficha mostra a descrição nova, com a lista de pontos, e a fotografia da EDAN sem marca de água.
- **Peça mais informações**, o login e **Ir para o carrinho** funcionam como antes. O botão "Voltar atrás" já não aparece. Os Downloads (PDF da Speculum) continuam lá.
- Por baixo aparecem Características, o painel escuro Pensado ao pormenor, Versões, Especificações e Relacionados.
- O cartão do SD3 Plus abre a ficha do SD3 Plus. Os cartões dos relacionados abrem as fichas do SD1, do SD5 e do Sonotrax II, e o endereço muda na barra.
- O cartão da ficha técnica abre o PDF da Speculum.
- Se a ficha da loja não carregar, aparece um aviso com um link para a página original, e as secções novas continuam visíveis.

## Limitações a saber

- **Google:** tal como na Endosampler, o texto novo é acrescentado no navegador do visitante, dentro de uma moldura. O Google pode continuar a indexar sobretudo o texto antigo da ficha.
- **SD3 Pro:** não tem ficha na loja, por isso o cartão do Pro não tem link. A EDAN não publica uma fotografia própria do Pro: os cartões do Plus e do Pro usam a mesma fotografia oficial, com o carregador.
- **Fonte da EDAN:** o SD3 já não aparece no site global edan.com. Os dados vêm do data sheet oficial da EDAN (versão 1.0, 2018) e da brochura publicados pela EDAN USA. Valores em que as fontes não concordam (capacidade da bateria do Pro, duração da gravação) ficaram de fora.
