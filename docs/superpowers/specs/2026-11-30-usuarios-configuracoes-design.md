# Usuários e Configurações no admin — Design (curto)

**Intenção:** tirar o "em breve" dos dois itens do menu. O admin passa a gerenciar contas sem mexer no banco, e muda ajustes do site sem editar o `.env` no servidor (Hostinger compartilhada).

## Usuários (CRUD)
- Lista com busca (nome/e-mail), filtros por papel (Administrador/Usuário) e por e-mail (confirmado/pendente), e contagem de classificados, empresas e avaliações por pessoa. 20 por página.
- Criar: nome, e-mail, papel, senha inicial (regra padrão do Laravel). O e-mail já entra confirmado.
- Editar: nome, e-mail, papel, "e-mail confirmado" e nova senha opcional.
- Apagar com confirmação. Classificados, avaliações e reivindicações da pessoa saem junto (cascade). As empresas em que ela era a única responsável voltam a "não reivindicada".
- Travas: o admin não apaga a própria conta nem tira o próprio papel de admin, e o sistema nunca fica sem nenhum administrador.

## Configurações
Tabela `settings` (chave/valor, com cache). Os valores da tela valem mais que o `.env`; campo vazio usa o `.env`.
- E-mail que recebe o formulário de contato (sobrepõe `CONTACT_EMAIL`).
- ID do Google Analytics (sobrepõe `GOOGLE_ANALYTICS_ID`; formato `G-…`).
- Instagram, Facebook e WhatsApp do Tem em Jarinu, exibidos no rodapé quando preenchidos.
- Aviso no topo do site: texto (até 160 caracteres) com chave liga/desliga.

**Decisão de escopo (usuário: "faz o que for melhor"):** os textos da home ficam de fora (mudam pouco e complicam a tela).

**Abordagem:** controllers e views no padrão do admin atual. Settings com model simples e helper `Setting::get()`. Descartados: pacote de settings (dependência a mais) e arquivo de configuração editável (não funciona com cache de config).
