# Verificação de e-mail no cadastro — Design (curto)

**Intenção:** contas novas precisam confirmar o e-mail antes de publicar qualquer coisa, para reduzir spam e contas falsas. Pedido do usuário em 2026-11-30 ("cadastro novos precisam validar o email"), antecipando o que estava adiado para o fim.

**Abordagem:** usar o fluxo nativo do Laravel (`MustVerifyEmail` + middleware `verified`), que o Breeze já trouxe (rotas, tela, reenvio). As alternativas, código de 6 dígitos ou um pacote, foram descartadas: mais trabalho, nenhum ganho para o caso.

**Decisões (aprovadas):**
- `User` implementa `MustVerifyEmail`.
- **Exigem e-mail verificado:** cadastrar ou reivindicar empresa, avaliar, área de classificados (`dashboard/classifieds/*`), painel da empresa e novidades (`dashboard/businesses/*`) e `/dashboard`.
- **Continuam livres:** navegar, entrar, reportar dados errados (sem login) e **perfil** (`/profile`), para que quem digitou o e-mail errado consiga corrigi-lo e receber um novo link. Esta última é uma decisão de quem implementou.
- **Tela "Confirme seu e-mail"** no visual do site: mostra o e-mail, a dica de olhar o spam, "Reenviar e-mail" e "Sair".
- **E-mail de verificação** em português, com o nome do site, enviado na hora (não pela fila). Se o SMTP falhar, o cadastro não quebra: a conta é criada, o erro vai para o log e a tela avisa para usar "Reenviar e-mail".
- **Usuários existentes:** uma migration marca todos como verificados.
- **Página do comércio:** um usuário logado sem verificação vê "Confirme seu e-mail para avaliar" em vez do formulário.

**Fora do escopo:** bloquear o login de quem não verificou, e apagar automaticamente contas que nunca verificaram.
