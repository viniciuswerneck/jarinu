<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class InstitutionalPagesSeeder extends Seeder
{
    public const TERMS_UPDATED_AT = '30 de novembro de 2026';

    public function run(): void
    {
        $pages = [
            ['sobre', 'Sobre o portal', 'O que é o Tem em Jarinu e como ele funciona.', 1, $this->about()],
            ['termos-de-uso', 'Termos de uso', 'Regras para usar o portal, publicar anúncios e gerenciar perfis de empresas.', 2, $this->terms()],
            ['privacidade', 'Política de privacidade', 'Quais dados coletamos e como eles são usados.', 3, $this->privacy()],
        ];

        foreach ($pages as [$slug, $title, $summary, $position, $body]) {
            if (Page::query()->where('slug', $slug)->whereNotNull('updated_by')->exists()) {
                continue;
            }

            Page::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'section' => Page::SECTION_INSTITUTIONAL,
                    'title' => $title,
                    'summary' => $summary,
                    'body' => $body,
                    'position' => $position,
                    'is_published' => true,
                ],
            );
        }
    }

    private function about(): string
    {
        return <<<'MD'
O **Tem em Jarinu** reúne em um só lugar o guia de comércios e serviços, a agenda de eventos, os classificados da comunidade e a história da cidade.

## Quem faz

O Tem em Jarinu é um **projeto independente**, criado por um morador de Jarinu que gosta da cidade e quer ajudar quem mora aqui e quem vem visitar.

O portal **não tem ligação** com a Prefeitura de Jarinu, com outros órgãos públicos nem com empresas da cidade. Para serviços oficiais, veja a página [Serviços da Prefeitura](/pagina/servicos).

## Como funciona

- **Guia:** os perfis iniciais vêm de dados públicos encontrados na internet. Cada empresa pode reivindicar o próprio perfil para mantê-lo atualizado e publicar novidades.
- **Classificados:** qualquer pessoa cadastrada pode anunciar gratuitamente. Todo anúncio passa por análise antes de ser publicado.
- **Agenda:** os eventos são conferidos e publicados pela equipe do Tem em Jarinu.
- **História:** textos sobre a cidade.

O contato entre as pessoas é sempre direto, por WhatsApp ou telefone. O portal não intermedeia negociações nem recebe pagamentos.
MD;
    }

    private function terms(): string
    {
        $updatedAt = self::TERMS_UPDATED_AT;

        return <<<MD
*Última atualização: {$updatedAt}.*

Estes Termos de uso explicam as regras para usar o **Tem em Jarinu** — o guia de comércios e serviços, a agenda, os classificados e as demais páginas do site. Ao criar uma conta ou publicar qualquer conteúdo, você declara que leu e concorda com estes termos e com a [Política de privacidade](/pagina/privacidade).

## 1. Sobre o portal

O Tem em Jarinu é um **projeto independente**, feito por um morador de Jarinu. Ele **não é o site oficial da Prefeitura de Jarinu**, não representa nenhum órgão público e não tem ligação com empresas da cidade. Informações oficiais devem ser confirmadas nos canais da Prefeitura, reunidos em [Serviços da Prefeitura](/pagina/servicos).

O portal apenas **divulga** informações e anúncios. Ele não vende produtos, não presta os serviços anunciados, não intermedeia negociações e não recebe pagamentos.

## 2. Conta de usuário

- Navegar pelo portal é livre. Para **publicar classificados ou gerenciar o perfil de uma empresa**, é preciso criar uma conta.
- Informe dados verdadeiros e mantenha-os atualizados. Cada conta é pessoal; não crie contas em nome de outras pessoas.
- Para publicar anúncios você deve ter **18 anos ou mais**, ou estar autorizado pelo seu responsável legal.
- Você é responsável por manter sua senha em segurança e por tudo o que for feito com a sua conta.
- Você pode alterar seus dados ou **excluir sua conta** a qualquer momento em *Meu perfil*. A exclusão remove seus anúncios e vínculos com empresas.

## 3. Guia de comércios e perfis de empresas

- Os perfis iniciais do guia são criados a partir de **dados públicos encontrados na internet** e aparecem como *não reivindicados*. Essas informações podem estar desatualizadas.
- O responsável por uma empresa pode **reivindicar o perfil** enviando uma comprovação. A equipe do Tem em Jarinu analisa o pedido e pode aprová-lo ou recusá-lo. Enviar comprovação falsa ou reivindicar empresa de terceiros leva à recusa e pode levar à suspensão da conta.
- Após a aprovação, o responsável pode editar os dados do perfil e publicar novidades, promoções e avisos, e passa a responder pela veracidade dessas informações.
- Se você é dono de um negócio listado e quer **corrigir ou remover** o perfil, reivindique-o ou [fale com a equipe do Tem em Jarinu](/contato).

## 4. Classificados

- Os classificados são para **anúncios de produtos que você está vendendo**. Anuncie apenas o que é seu ou que você tem autorização para vender.
- **Todo anúncio novo ou editado passa por análise** antes de aparecer no portal. Se for recusado, o motivo será informado no seu painel.
- Cada anúncio pode ter até **5 fotos**, que devem mostrar o próprio produto anunciado. Preço e descrição devem ser verdadeiros.
- Depois de publicado, o anúncio fica no ar por **30 dias** e pode ser renovado nos últimos dias. Marque o anúncio como vendido assim que a venda for concluída.
- O telefone ou WhatsApp que você informar ficará **visível para qualquer visitante**.

**É proibido anunciar:**

- produtos ilegais, roubados, contrabandeados ou de origem duvidosa;
- armas, munições, explosivos e seus acessórios;
- drogas, medicamentos controlados ou sem registro e produtos que exijam receita;
- animais silvestres ou da fauna nativa, e venda de animais em desacordo com a lei;
- produtos falsificados, réplicas e cópias não autorizadas;
- conteúdo adulto, ofensivo ou discriminatório;
- documentos, dados pessoais de terceiros, contas ou cadastros;
- empréstimos, investimentos, "renda fácil", correntes e esquemas de pirâmide;
- qualquer item ou serviço cuja venda seja proibida pela legislação brasileira.

## 5. Agenda e conteúdos do portal

Eventos e páginas informativas são publicados pela equipe do Tem em Jarinu com base em informações dos organizadores e de fontes públicas. Datas, horários e valores podem mudar: **confirme com os organizadores** antes de ir.

## 6. Negociações e contato

O contato entre anunciantes, empresas e interessados acontece **diretamente**, fora do portal, por WhatsApp ou telefone. O portal não participa das conversas e **não garante** produtos, serviços, entregas ou pagamentos. Para negociar com segurança:

- combine a entrega em local público e movimentado;
- confira o produto antes de pagar;
- nunca pague adiantado para quem você não conhece;
- desconfie de preços muito abaixo do mercado.

## 7. Condutas proibidas

Não é permitido:

- publicar informações falsas ou se passar por outra pessoa ou empresa;
- enviar spam, publicar o mesmo anúncio várias vezes ou tentar burlar a moderação;
- usar robôs ou ferramentas automáticas para criar contas, publicar conteúdo ou copiar dados do portal em massa;
- tentar acessar áreas restritas, contas de outras pessoas ou prejudicar o funcionamento do site;
- assediar, ameaçar ou enganar outros usuários.

## 8. Seu conteúdo

Você continua dono dos textos e fotos que publica e declara ter o direito de usá-los. Ao publicar, você autoriza o Tem em Jarinu, de forma gratuita e não exclusiva, a exibir esse conteúdo no site enquanto ele estiver publicado, inclusive adaptando o tamanho das imagens.

## 9. Moderação, remoção e suspensão

A equipe do Tem em Jarinu pode, a qualquer momento e sem aviso prévio, **recusar, editar, retirar do ar ou excluir** conteúdos que descumpram estes termos ou a lei, e **suspender ou excluir contas** envolvidas em abusos. Também podemos atender a pedidos de autoridades e a ordens judiciais.

## 10. Limitação de responsabilidade

O portal é oferecido "como está". Fazemos o possível para mantê-lo disponível e com informações corretas, mas não garantimos que ele funcione sem interrupções nem que todas as informações estejam sempre atualizadas. O Tem em Jarinu não se responsabiliza pelo conteúdo publicado por usuários e empresas nem pelas negociações feitas entre eles, ressalvados os direitos garantidos por lei.

## 11. Privacidade

O tratamento dos seus dados pessoais segue a [Política de privacidade](/pagina/privacidade) e a Lei Geral de Proteção de Dados (Lei nº 13.709/2018).

## 12. Alterações destes termos

Estes termos podem ser atualizados para acompanhar mudanças no portal ou na legislação. A data da última atualização fica sempre no topo desta página. Mudanças importantes serão avisadas no portal.

## 13. Lei aplicável

Estes termos são regidos pelas leis brasileiras, incluindo o Código de Defesa do Consumidor e o Marco Civil da Internet (Lei nº 12.965/2014). Eventuais conflitos serão resolvidos no foro do domicílio do usuário, quando aplicável a legislação de defesa do consumidor.
MD;
    }

    private function privacy(): string
    {
        return <<<'MD'
Esta política explica quais dados o **Tem em Jarinu** trata, por que, por quanto tempo e como você exerce seus direitos, conforme a Lei Geral de Proteção de Dados (**LGPD**, Lei 13.709/2018). Última atualização: novembro de 2026.

## Quem cuida dos seus dados

O Tem em Jarinu é um projeto independente, feito por um morador de Jarinu, sem vínculo com a Prefeitura, com outros órgãos públicos ou com empresas da cidade. Para qualquer assunto sobre dados pessoais, [fale com a equipe do Tem em Jarinu](/contato) escolhendo o assunto "Outro".

## Dados que tratamos

**Quando você cria uma conta**
- Nome, e-mail e senha (guardada de forma criptografada; ninguém da equipe consegue vê-la).
- A confirmação do seu e-mail e a data de cadastro.

**Quando você publica**
- **Classificados:** título, descrição, preço, fotos, bairro e os contatos (telefone/WhatsApp) que você decide exibir. Esses dados ficam públicos enquanto o anúncio estiver no ar.
- **Avaliações de comércios:** a nota, o comentário e o seu **primeiro nome**, que aparecem publicamente no perfil do comércio depois da moderação.
- **Perfil de empresa e reivindicações:** os dados do negócio que você edita (públicos) e as informações de comprovação enviadas na reivindicação (vistas só pela administração).

**Quando você fala com a gente**
- **Formulário de contato:** nome, e-mail, assunto e mensagem.
- **"Estes dados estão corretos?":** a mensagem e, se você quiser, nome e contato.
- Nesses dois formulários registramos também o **endereço IP** de envio, para evitar spam e abuso.

**Dados técnicos**
- Cookies essenciais de sessão e de segurança, necessários para o login e os formulários funcionarem.
- Registros técnicos de acesso e de erros mantidos pelo servidor.

## Dados de comércios vindos de fontes públicas

Parte dos perfis do guia foi criada automaticamente a partir de **dados públicos encontrados na internet**, como bases abertas de estabelecimentos e sites públicos. São dados como nome, endereço, telefone, site e redes sociais do estabelecimento, que podem incluir o nome de profissionais autônomos.

Usamos esses dados com base no **legítimo interesse** de oferecer um guia útil da cidade, sempre avisando no perfil que os dados vieram de fontes públicas. Se o perfil é seu, você pode **reivindicá-lo** para corrigir as informações, ou pedir a **remoção** pelo [formulário de contato](/contato) ou pelo botão "Estes dados estão corretos?" da página do comércio.

## Para que usamos

- Operar o site: contas, login, publicação e exibição de conteúdo.
- Moderar o que é publicado e prevenir spam, fraude e abuso.
- Permitir que interessados falem diretamente com anunciantes e comércios.
- Responder suas mensagens e pedidos.
- Enviar e-mails necessários ao serviço, como confirmação de cadastro e redefinição de senha. Não enviamos propaganda.

**Não vendemos nem alugamos dados pessoais.**

## Cookies e medição de acesso

Usamos cookies essenciais para manter você conectado e proteger os formulários. Com a sua permissão, usamos também o **Google Analytics** para contar visitas e entender quais páginas são mais úteis, com o IP anonimizado e sem anúncios. Você pode aceitar ou recusar no aviso de cookies e mudar de ideia quando quiser em **Preferências de cookies**, no rodapé.

## Com quem compartilhamos

- **Hostinger**, que hospeda o site e envia nossos e-mails.
- **Google**, apenas se você aceitar os cookies de medição.
- Autoridades, quando houver obrigação legal ou ordem judicial.

## Por quanto tempo guardamos

- **Conta:** enquanto ela existir. Ao excluir a conta, seus classificados e avaliações são apagados.
- **Classificados encerrados ou expirados:** saem do ar, mas continuam no seu painel até você apagá-los ou excluir a conta.
- **Mensagens de contato e correções:** pelo tempo necessário para tratá-las.
- **Registros técnicos:** pelo prazo exigido pela lei, como os 6 meses do Marco Civil da Internet.

## Seus direitos

Pela LGPD, você pode pedir a qualquer momento:
- confirmação de que tratamos seus dados e acesso a eles;
- correção de dados incompletos ou errados;
- anonimização, bloqueio ou **remoção** de dados desnecessários;
- portabilidade e informação sobre com quem compartilhamos;
- revogação do consentimento (por exemplo, dos cookies de medição).

Você mesmo pode editar ou excluir sua conta em **Meu perfil**. Para os demais pedidos, [fale com a equipe do Tem em Jarinu](/contato). Respondemos em até 15 dias.

## Segurança

Usamos conexão protegida (HTTPS), senhas criptografadas, moderação do conteúdo publicado e limites contra envios automáticos. Nenhum sistema é 100% seguro; se acontecer um incidente relevante, avisaremos as pessoas afetadas.

## Mudanças nesta política

Podemos atualizar este texto quando o site mudar. A data da última atualização fica no topo da página.
MD;
    }
}
