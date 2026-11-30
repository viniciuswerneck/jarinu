# Avaliações e correções de comércios — Design

## Intenção

A maioria dos 689 perfis do guia foi criada automaticamente a partir de dados públicos (Overture Maps, OpenStreetMap, Prefeitura). O visitante precisa saber disso, poder dizer o que está errado e poder avaliar o comércio. Tudo o que o público envia passa pelo admin antes de aparecer.

## Objetivos

1. **Aviso de origem** visível perto do topo da página do comércio enquanto o perfil não for reivindicado: "Perfil criado automaticamente a partir de dados públicos da internet (fonte). Pode haver informações desatualizadas."
2. **Avaliações**: nota de 1 a 5 estrelas e comentário. Ficam pendentes até o admin aprovar. Sem avaliações aprovadas, a página mostra "Seja o primeiro a avaliar".
3. **"Estes dados estão corretos?"**: o "Sim" só agradece e não grava nada. O "Não" abre um formulário ("O que está errado?", texto obrigatório; nome e contato opcionais), e o envio vai para uma lista no admin.
4. **Admin**: dois itens novos no menu, "Avaliações" (aprovar/recusar) e "Correções" (marcar como resolvida), com contadores de pendentes no painel.
5. **E-mail**: aviso ao admin (`ADMIN_EMAIL`) a cada avaliação nova e a cada correção reportada, enviado pela conta da Hostinger (`send@werneck.dev.br`) em segundo plano, pela fila.

## Não objetivos (por enquanto)

- Dono da empresa responder avaliações.
- Fotos nas avaliações.
- Verificação de e-mail (`MustVerifyEmail`), que continua para o fim do roadmap.

## Antiobjetivos

- Avaliação aparecer ou contar na média antes da aprovação.
- Falha de SMTP quebrar o envio de uma avaliação ou correção.
- Uma pessoa inflar a nota com várias avaliações do mesmo comércio.

## Decisões tomadas com o usuário

- **Avaliar exige login**; **reportar erro não exige** (limite de envios por hora por IP/usuário).
- Uma avaliação por usuário por comércio. Avaliar de novo atualiza a avaliação existente e ela volta a ficar pendente.
- A média e a contagem consideram só as avaliações aprovadas.
- E-mail via Hostinger, configurado no `.env` (senha posta pelo usuário).

## Abordagens

1. **Seguir o padrão de moderação existente** (status em enum, fila no admin, limites de envio por hora, como em classificados e reivindicações). **Escolhida**: é consistente com o que o admin já usa e não traz dependências novas.
2. Pacote pronto de avaliações (ex.: um pacote de reviews do Laravel): descartado, porque traz modelo próprio e não encaixa na moderação nem no visual atual.
3. Avaliações publicadas na hora, com denúncia posterior: descartado, porque contradiz o pedido de moderação prévia.

## Decisões deixadas para quem implementar

- Nomes de tabelas e rotas, seguindo as convenções do projeto (`business_reviews`, `business_corrections`).
- Comentário obrigatório ou não na avaliação. **Minha escolha:** opcional, com até 1000 caracteres; a nota é obrigatória.
- Limites por hora (sugestão: 10 avaliações por usuário; 5 correções por IP).
- Onde exatamente ficam os blocos na página, mantendo o visual atual.
