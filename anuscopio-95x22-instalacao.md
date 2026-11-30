# Instalar a página melhorada do Anuscópio descartável adulto 95 × 22 mm em speculum.pt

**Resultado:** quem abrir a ficha do anuscópio (produto 52983, Ref. GM0025957) continua a ver o cabeçalho, o login, o carrinho, o formulário "Peça mais informações" e os Downloads da loja, como hoje. Muda o seguinte:

- a descrição curta deixa de ser só "Fabricado em poliestireno…" e passa a ter a lista de características;
- a fotografia passa a ser a oficial da Gima, sem a marca de água;
- por baixo da ficha aparecem as secções Características, Pensado ao pormenor, Especificações (com o desenho das cotas) e Relacionados (anuscópio e retoscópio Unispec, gel lubrificante 5 g).

O botão "Voltar atrás" fica escondido, tal como na Endosampler e na cureta KAI.

## O que enviar para o servidor

| Ficheiro | Para onde (no servidor) |
|---|---|
| `anuscopio-95x22.php` | `public_html/anuscopio-95x22.php` |
| `images/products/anu-anuscopio.webp` | `public_html/images/products/` |
| `images/products/anu-foto.webp` | `public_html/images/products/` |
| `images/products/anu-cotas.webp` | `public_html/images/products/` |

A pasta `images/products` já deve existir no servidor, porque foi criada para a Endosampler.

1. Entre no **cPanel** e abra o **Gestor de Ficheiros** (File Manager).
2. Em `public_html`, clique em **Carregar** (Upload) e envie o `anuscopio-95x22.php`.
3. Entre em `images/products` e carregue as 3 imagens.
4. Abra https://www.speculum.pt/anuscopio-95x22.php no navegador. Deve ver a ficha com as secções novas por baixo. Nesta fase, a ficha antiga continua igual para toda a gente.

## Fazer a ficha antiga abrir a página nova (redirecionamento)

> Tal como na Endosampler, **não use o ecrã "Redirecionamentos" do cPanel**. É precisa uma exceção para o `?embed=1`, e esse ecrã não deixa pô-la.

1. No **Gestor de Ficheiros**, em `public_html`, confirme que os ficheiros ocultos estão visíveis (**Definições** → **Mostrar ficheiros ocultos**).
2. Clique com o botão direito no `.htaccess` e escolha **Transferir** (Download). Assim fica com uma cópia de segurança.
3. Clique com o botão direito no `.htaccess` e escolha **Editar**.
4. Procure as linhas da Endosampler e da cureta KAI que já lá estão. Cole estas **logo a seguir** a elas:

```apache
# Anuscópio 95 x 22 mm: a ficha antiga abre a página melhorada (exceto quando é a própria página nova a pedi-la)
RewriteCond %{QUERY_STRING} !(^|&)embed=1(&|$)
RewriteRule ^pt/produtos/[^/]+/52983-[^/]*/?$ /anuscopio-95x22.php [R=302,L]
```

5. Clique em **Guardar alterações**.
6. Abra https://www.speculum.pt/pt/produtos/1790-outros/52983-anuscopio-descartadulto-95x22mm-fo. O endereço deve mudar para `/anuscopio-95x22.php`.

**Se algo correr mal**, apague as 3 linhas e guarde. O site volta logo a ficar como estava.

## O que verificar depois de instalar

- A ficha mostra a descrição nova, com a lista de pontos, e a fotografia da Gima sem marca de água.
- **Peça mais informações**, o login e **Ir para o carrinho** funcionam como antes. O botão "Voltar atrás" já não aparece. Os Downloads (PDF da Speculum) continuam lá.
- Por baixo aparecem Características, o painel escuro Pensado ao pormenor, Especificações e Relacionados.
- Os cartões dos relacionados abrem as fichas do anuscópio Unispec, do retoscópio Unispec e do gel lubrificante, e o endereço muda na barra.
- Se a ficha da loja não carregar, aparece um aviso com um link para a página original, e as secções novas continuam visíveis.

## Limitações a saber

- **Google:** tal como na Endosampler, o texto novo é acrescentado no navegador do visitante, dentro de uma moldura. O Google pode continuar a indexar sobretudo o texto antigo da ficha.
- **Cotas D e Ø 10,5 mm:** a Gima dá estes valores no desenho técnico, mas não diz por escrito o que medem. Na tabela aparecem como "D" e "Canal lateral", sem mais explicação.
- **Fibra ótica:** a cabeça de iluminação Gima 25953 não está à venda na loja. O texto diz apenas que, segundo a Gima, encaixa nestes anuscópios.
