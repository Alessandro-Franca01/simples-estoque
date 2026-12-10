# Planejamento — Estoque Simples

## Contexto

Sistema web simples de controle de material para gestão pública (sem vendas). Os requisitos estão em `ESPECIFICACOES.md`, hoje o único arquivo de `C:\Projetos\Php\estoque-simples`. A implementação é dividida em etapas porque pode não caber em uma sessão: cada etapa termina com o sistema funcionando e testado.

**Situação:** todas as etapas concluídas. Instruções de uso no `README.md`.

## Decisões técnicas

- PHP 8.5.13 pelo caminho completo (`C:\developer\php\php-8.5.13\php.exe`); o PATH (8.3.32) não muda.
- Laravel 13, SQLite, Blade + Tailwind (Vite; Node 24 já instalado).
- Login próprio e simples (sem cadastro público); perfil `admin` ou `operador` na tabela `users`, controlado por Gates.
- Auditoria própria: um trait `Auditavel` nos models grava em `audit_logs`, sem pacote externo.
- Todo saldo muda por um único serviço, `app/Services/EstoqueService.php` (transação, bloqueia saldo negativo, grava a movimentação). Estoque inicial, entrada, saída, ajuste e inventário passam por ele.
- Interface e mensagens em português (`APP_LOCALE=pt_BR`, fuso configurado em `.env`, padrão `America/Sao_Paulo`).

## Banco de dados

| Tabela | Campos principais |
|---|---|
| `users` | nome, e-mail, senha, perfil, ativo |
| `categories` | nome |
| `suppliers` (**opcional**) | nome, documento, telefone, e-mail |
| `departments` (setores) | nome, sigla |
| `recipients` (quem retira) | nome, setor (opcional), tipo: `GUARDA`, `SERVIDOR` ou `TERCEIRIZADO` |
| `products` | código (único), nome, categoria, fornecedor (opcional), unidade, valor unitário, estoque mínimo, saldo |
| `stock_movements` | produto, tipo (entrada/saída/ajuste), quantidade, saldo antes/depois, origem, setor de destino, quem retirou (opcional, ligado a `recipients`), motivo, usuário que registrou, inventário (opcional) |
| `inventories` | descrição, status (aberto/finalizado/cancelado), quem abriu e finalizou, datas |
| `inventory_items` | inventário, produto, saldo do sistema, quantidade contada |
| `audit_logs` | usuário, ação, registro afetado, valores antes/depois, IP, data |

O fornecedor é opcional: dá para usar o sistema sem cadastrar nenhum.

Na saída, há duas pessoas distintas: o **usuário** do sistema que registra (automático, pelo login) e **quem retira** o material, que é um cadastro simples à parte, sem conta no sistema. Informar quem retira é opcional. Se a pessoa tiver setor, ele já vem sugerido como destino. O tipo é um enum PHP (`app/Enums/TipoRetirante.php`). O histórico, os relatórios e o CSV mostram os dois.

Quantidades são números inteiros. Produto com movimentação não é excluído, apenas desativado.

## Etapas

### Etapa 1 — Base e login
- [x] Habilitar `pdo_sqlite` (linha 935) e `zip` (linha 949) no `php.ini` do 8.5.13; confirmar `fileinfo`.
- [x] Criar o Laravel em pasta temporária e mover para o diretório (que já tem arquivos), usando o PHP 8.5. O Composer instalado é antigo (2.4.1): se falhar no 8.5, usar um `composer.phar` atual só para este projeto.
- [x] `git init`, `.env`, idioma, layout com menu.
- [x] Login, logout, perfis e usuário administrador inicial (seeder, senha trocada no primeiro uso).
- [x] Trait `Auditavel` e registro de login/logout (desde já, para os próximos módulos nascerem auditados).

### Etapa 2 — Cadastros
- [x] Usuários (só admin).
- [x] Categorias, fornecedores (uso opcional), setores (nome e sigla) e pessoas que retiram (nome, setor opcional, tipo).
- [x] Produtos com busca, filtros e estoque inicial opcional.

### Etapa 3 — Movimentações
- [x] `EstoqueService`.
- [x] Telas de entrada, saída (com setor de destino e seleção opcional de quem retira) e ajuste.
- [x] Histórico com filtros.

### Etapa 4 — Painel, alertas e relatórios
- [x] Painel: totais, valor em estoque, estoque baixo, últimas movimentações.
- [x] Relatórios de posição e de movimentações por período, com CSV (separador `;` e UTF-8 com BOM, para abrir no Excel).

### Etapa 5 — Auditoria (consulta)
- [x] Tela só para admin, com filtros por usuário e período e detalhe antes/depois.

### Etapa 6 — Inventário (opcional para o usuário)
- [x] Abrir, lançar contagens, ver diferenças, finalizar (só admin) gerando ajustes pelo `EstoqueService`.
- [x] Itens não contados ficam sem alteração. A diferença é aplicada sobre o saldo atual, comparando com o saldo registrado no momento da contagem.

### Etapa 7 — Acabamento
- [x] Revisão em telas pequenas, dados de exemplo opcionais, `README.md` com instalação, uso e backup do arquivo SQLite.

## Continuidade entre sessões

Ao fim de cada etapa: marcar as caixas em `PLANEJAMENTO.md`, rodar os testes e fazer um commit local. Para retomar, basta pedir "continue o PLANEJAMENTO.md".

## Verificação

- Testes automatizados por etapa (`php artisan test` com o PHP 8.5): login e permissões, saldo nunca negativo, estoque inicial, inventário finalizado ajusta o saldo, auditoria gravada.
- `npm run build` sem erros.
- Teste manual com `php artisan serve`: cadastrar produto → entrada → saída → conferir painel, relatório CSV e auditoria.
