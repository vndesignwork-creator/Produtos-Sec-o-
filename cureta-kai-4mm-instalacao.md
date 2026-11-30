# Instalar a página melhorada da Cureta dermatológica KAI 4 mm em speculum.pt

**Resultado:** quem abrir a ficha da cureta KAI 4 mm continua a ver o cabeçalho, o login, o carrinho e o formulário "Peça mais informações" da loja, como hoje. Muda o seguinte:

- a descrição curta deixa de ser só "Cureta Dermatologica KAI 4mm" e passa a ter a lista de características;
- a fotografia passa a ser a oficial da KAI Medical;
- por baixo da ficha aparecem as secções Características, Pensada ao pormenor, Utilização, Especificações e Outros tamanhos (3, 5 e 7 mm).

O botão "Voltar atrás" fica escondido, tal como na Endosampler.

## O que enviar para o servidor

| Ficheiro | Para onde (no servidor) |
|---|---|
| `cureta-kai-4mm.php` | `public_html/cureta-kai-4mm.php` |
| `images/products/kai-cureta-anel.webp` | `public_html/images/products/` |
| `images/products/kai-cureta-saquetas.webp` | `public_html/images/products/` |
| `images/products/kai-cureta-uso-02.webp` | `public_html/images/products/` |
| `images/products/kai-cureta-uso-05.webp` | `public_html/images/products/` |

A pasta `images/products` já deve existir no servidor, porque foi criada para a Endosampler.

1. Entre no **cPanel** e abra o **Gestor de Ficheiros** (File Manager).
2. Em `public_html`, clique em **Carregar** (Upload) e envie o `cureta-kai-4mm.php`.
3. Entre em `images/products` e carregue as 4 imagens.
4. Abra https://www.speculum.pt/cureta-kai-4mm.php no navegador. Deve ver a ficha com as secções novas por baixo. Nesta fase, a ficha antiga continua igual para toda a gente.

## Fazer a ficha antiga abrir a página nova (redirecionamento)

> Tal como na Endosampler, **não use o ecrã "Redirecionamentos" do cPanel**. É precisa uma exceção para o `?embed=1`, e esse ecrã não deixa pô-la.

1. No **Gestor de Ficheiros**, em `public_html`, confirme que os ficheiros ocultos estão visíveis (**Definições** → **Mostrar ficheiros ocultos**).
2. Clique com o botão direito no `.htaccess` e escolha **Transferir** (Download). Assim fica com uma cópia de segurança.
3. Clique com o botão direito no `.htaccess` e escolha **Editar**.
4. Procure as linhas da Endosampler que já lá estão. Cole estas **logo a seguir** a elas:

```apache
# Cureta KAI 4 mm: a ficha antiga abre a página melhorada (exceto quando é a própria página nova a pedi-la)
RewriteCond %{QUERY_STRING} !(^|&)embed=1(&|$)
RewriteRule ^pt/produtos/[^/]+/51820-[^/]*/?$ /cureta-kai-4mm.php [R=302,L]
```

5. Clique em **Guardar alterações**.
6. Abra https://www.speculum.pt/pt/produtos/827-curetas/51820-cureta-dermatologica-kai-4mm. O endereço deve mudar para `/cureta-kai-4mm.php`.

**Se algo correr mal**, apague as 3 linhas e guarde. O site volta logo a ficar como estava.

## O que verificar depois de instalar

- A ficha mostra a descrição nova, com a lista de pontos, e a foto da lâmina em anel.
- **Peça mais informações**, o login e **Ir para o carrinho** funcionam como antes. O botão "Voltar atrás" já não aparece.
- Por baixo aparecem Características, o painel escuro Pensada ao pormenor, Utilização, Especificações e Outros tamanhos.
- Os cartões dos outros tamanhos abrem as fichas de 3, 5 e 7 mm, e o endereço muda na barra.
- Se a ficha da loja não carregar, aparece um aviso com um link para a página original, e as secções novas continuam visíveis.

## Limitações a saber

- **Google:** tal como na Endosampler, o texto novo é acrescentado no navegador do visitante, dentro de uma moldura. O Google pode continuar a indexar sobretudo o texto antigo da ficha.
- **Fotografias de utilização:** são da KAI Medical e mostram lesões nos pés. Se preferir não as ter, apague o bloco `kc-use-photo` no `cureta-kai-4mm.php`.
- **Outros tamanhos:** os textos estão no `cureta-kai-4mm.php`. Para fazer o mesmo nas fichas de 3, 5 e 7 mm, basta copiar o ficheiro e mudar o número do produto, o endereço, o diâmetro e a referência.
