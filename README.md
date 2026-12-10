# Estoque Simples

Sistema web de controle de material em estoque para gestão pública. Feito com PHP 8.5, Laravel 13, SQLite e Tailwind CSS.

## Como iniciar neste computador

Dê um duplo clique em **`iniciar.bat`** (ou execute no terminal):

```powershell
C:\developer\php\php-8.5.13\php.exe artisan serve --port=8010
```

Acesse <http://127.0.0.1:8010>.

**Primeiro acesso**

O administrador inicial é criado com o e-mail e a senha provisória definidos em `ADMIN_EMAIL` e `ADMIN_PASSWORD` no arquivo `.env` (os valores genéricos estão no `.env.example`). O sistema pede uma nova senha logo no primeiro acesso. Depois, em **Usuários**, você pode trocar o e-mail e criar as outras contas.

## Primeiros passos

1. Em **Cadastros**, crie as **categorias** e os **setores** (nome e sigla).
2. Se quiser, cadastre **pessoas que retiram** (guarda, servidor ou terceirizado) e **fornecedores**.
3. Cadastre os **produtos**. Informe o **estoque inicial** direto no cadastro, ou deixe em branco e faça um **inventário**.
4. Registre **entradas** e **saídas** no dia a dia.

## Perfis

| Ação | Operador | Administrador |
|---|:---:|:---:|
| Consultar, cadastrar e editar | ✔ | ✔ |
| Entradas, saídas e ajustes | ✔ | ✔ |
| Lançar contagens do inventário | ✔ | ✔ |
| Abrir, finalizar e cancelar inventário | | ✔ |
| Excluir cadastros | | ✔ |
| Gerenciar usuários e ver a auditoria | | ✔ |

## Backup

Todos os dados ficam na pasta `database`. Para fazer backup, **feche o sistema** e copie os arquivos `database/database.sqlite*`.

## Instalar em outro computador

Requisitos: PHP 8.3 ou superior (com `pdo_sqlite`, `zip`, `fileinfo`, `mbstring` e `openssl`), Composer e Node.js.

```bash
composer install
cp .env.example .env      # depois, ajuste ADMIN_EMAIL e ADMIN_PASSWORD
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Para usar em rede com várias pessoas, hospede em um servidor web (Apache ou Nginx) apontando para a pasta `public`, e no `.env` use `APP_ENV=production` e `APP_DEBUG=false`.

## Desenvolvimento

```bash
php artisan test          # testes automatizados
npm run build             # recompilar o visual após mudar telas
php artisan db:seed --class=DemonstracaoSeeder   # dados fictícios para apresentação (não use no banco real)
```

Regra importante do código: o saldo dos produtos só é alterado por `app/Services/EstoqueService.php`, que impede saldo negativo e registra cada movimentação.
