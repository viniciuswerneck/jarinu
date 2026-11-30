# Formulário de contato — Design (curto)

**Intenção:** dar ao público um canal para falar com a equipe. Os Termos e a Privacidade dizem "fale com a equipe" sem indicar como.

**Abordagem:** página própria (`/contato`) que guarda cada mensagem no banco (lista no admin) e avisa os admins por e-mail pela fila, com `Reply-To` para quem escreveu. Alternativas descartadas: só e-mail (perde mensagens quando o SMTP falha) e serviço externo de formulários (dados fora do site, sem necessidade).

**Decisões (aprovadas):**
- `/contato`, sem login. Link no rodapé (coluna "Tem em Jarinu") e nos textos dos Termos e da Privacidade.
- Campos: nome (obrigatório, até 100), e-mail (obrigatório, válido), assunto (Dúvida, Sugestão, Problema no site, Minha empresa no guia, Imprensa/parcerias, Outro) e mensagem (obrigatória, 10 a 3000). Logado: nome e e-mail já preenchidos.
- Anti-spam: 5 envios por hora por IP e um campo escondido (honeypot). Quando o honeypot vem preenchido, a página finge sucesso e não grava nada.
- Admin: item "Contatos" com abas Novas/Respondidas, botão "Marcar como respondida", link `mailto:` e contador no painel.
- E-mail aos admins pela fila (`ShouldQueue`, 3 tentativas), com `Reply-To` para quem escreveu.
- Depois de enviar: "Recebemos sua mensagem! Respondemos no e-mail informado."

**Fora do escopo:** responder pelo próprio admin, anexos e captcha.
