# Projeto Integrador — AdaTech

Projeto acadêmico de uma plataforma web com funcionalidades de comércio eletrônico e gerenciamento administrativo.

## Tecnologias
- PHP
- HTML, CSS e JavaScript
- MySQL / MariaDB
- Integração com Mercado Pago

## Funcionalidades presentes no código
- Cadastro, login e gerenciamento de usuários
- Catálogo e carrinho de compras
- Fluxo de geração de pagamento
- Painel administrativo
- Contatos, avaliações e solicitações de orçamento
- Estrutura de banco de dados relacional

## Como executar localmente
1. Instale um ambiente PHP com MySQL/MariaDB (por exemplo, XAMPP).
2. Crie um banco chamado `adatech_db`.
3. Importe `adatech_db.sql` no banco.
4. Configure as variáveis de ambiente indicadas em `.env.example` no seu ambiente PHP.
5. Configure `MERCADOPAGO_ACCESS_TOKEN` somente se for testar a integração de pagamento.
6. Coloque os arquivos na pasta pública do servidor local e acesse `index.php`.

> Observação: o arquivo SQL contém a estrutura das tabelas, sem os registros pessoais que existiam no dump original. A configuração de credenciais depende do ambiente onde o projeto será executado.

## Segurança
Não publique tokens, senhas, arquivos `.env` reais ou dumps com dados pessoais. Se o token de pagamento original já foi compartilhado ou enviado a um repositório, revogue-o no painel do provedor e gere outro.
