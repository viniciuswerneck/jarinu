# Ícones Font Awesome nas categorias

Data: 2026-11-30 · Tamanho: mudança pequena · Aprovado na conversa ("Sim, comece")

## Intenção

Hoje cada categoria tem um ícone desenhado à mão, escolhido no código (`CategoryStyle`). Os ícones disponíveis são poucos e alguns se repetem: Saúde e Pet Shop usam o mesmo coração, e Imobiliárias e Hospedagem usam a mesma casa. O usuário quer ícones do **Font Awesome** com um desenho que combine com cada categoria.

## Desenho

- **Ícones:** usamos ~80 ícones *solid* do Font Awesome Free 6.7.2, escolhidos a dedo e copiados como SVG para `resources/svg/fa/`. Cada arquivo mantém o comentário de licença (ícones CC BY 4.0). O site não carrega fonte nem CSS do Font Awesome: o SVG vai direto no HTML, pelo componente `<x-fa name="paw" />`.
- **Padrão por categoria:** cada slug conhecido ganha um ícone próprio, por exemplo `pet-shop` → `paw`, `hospedagem` → `bed`, `padarias` → `bread-slice`. Os slugs desconhecidos usam `tag`.
- **Escolha no admin:** coluna nova `categories.icon`, que pode ficar vazia (vazio = padrão do slug). No formulário de categoria há um seletor com busca em português ("pet", "cama", "pão"…) sobre a lista de ícones. É uma grade de botões de rádio com o ícone e o nome, e a opção "Padrão".
- **Vale para todos os tipos de categoria** (guia, classificados e agenda), porque todos passam pelo mesmo `CategoryStyle`. A lista de categorias do admin também mostra o ícone. *(escolha minha)*
- As cores das categorias não mudam.

## Fora do escopo

- O pacote completo do Font Awesome (~1400 ícones).
- Ícones fora das categorias, como os do menu do admin e os do site em geral.

## Abordagens

1. **SVGs copiados + componente Blade (escolhida):** a página fica leve, não depende de pacote novo e funciona sem build.
2. **CSS e fonte do Font Awesome:** carrega 100 KB ou mais em toda página para usar 20 ícones.
3. **Pacote `blade-fontawesome`:** é mais uma dependência no Composer e coloca os 1400 ícones no seletor.
