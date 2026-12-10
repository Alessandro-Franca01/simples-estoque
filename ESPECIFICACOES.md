# Estoque Simples — Especificações

Sistema web para controlar o material em estoque, com entradas e saídas, voltado à gestão pública (sem vendas).

## Informações principais

| Item | Escolha |
|---|---|
| Linguagem | PHP 8.5.13 |
| Framework | Laravel 13 |
| Banco de dados | SQLite |
| Interface | Blade + Tailwind CSS, responsiva |
| Idioma | Português (Brasil) |

## Funcionalidades

1. **Login e usuários**: acesso com e-mail e senha, com dois perfis (administrador e operador).
2. **Painel inicial**: total de produtos, entradas e saídas da semana, itens com estoque baixo e últimas movimentações.
3. **Produtos**: cadastro com código, nome, categoria, fornecedor (opcional), unidade de medida, valor unitário, estoque mínimo e estoque inicial (opcional); busca e filtros.
4. **Categorias**: cadastro, edição e exclusão.
5. **Cadastros de apoio**:
   - **Fornecedores** (opcional): cadastro com dados de contato.
   - **Setores**: nome e sigla.
   - **Pessoas que retiram**: nome, setor (opcional) e tipo (guarda, servidor ou terceirizado). Não precisam ter acesso ao sistema.
6. **Movimentações**: entrada de material (com origem), saída (com setor de destino e, opcionalmente, quem retirou o material) e ajuste de estoque, com histórico (quem, quando e por quê). O saldo é atualizado automaticamente e não pode ficar negativo.
7. **Alertas**: destaque para produtos abaixo do estoque mínimo.
8. **Relatórios**: posição de estoque (com valor estimado) e movimentações por período, com exportação em CSV.
9. **Inventário (opcional)**: contagem física dos produtos. Abre-se um inventário, informa-se a quantidade contada de cada item, o sistema mostra as diferenças e, ao finalizar, ajusta o saldo. O sistema funciona normalmente sem ele.
10. **Auditoria**: registro automático de quem fez o quê e quando (logins, cadastros, alterações, exclusões, movimentações e inventários), com valores antes e depois. Somente consulta, com filtros por usuário e período.

## Primeiro uso

1. Cadastrar categorias, setores e produtos (fornecedores e pessoas que retiram, se quiser).
2. Informar as quantidades existentes, de uma destas formas:
   - **manual**: preencher o estoque inicial no cadastro do produto; ou
   - **por inventário**: contar o material e finalizar um inventário.
3. Passar a registrar entradas e saídas normalmente.

## Perfis de acesso

- **Administrador**: acesso total, incluindo usuários, exclusões, finalização de inventário e auditoria.
- **Operador**: consulta, cadastra produtos, registra movimentações e lança contagens do inventário.

## Fora do escopo

- Vendas e emissão de nota fiscal: não fazem parte do sistema.
- Múltiplos depósitos e aplicativo mobile: podem ser avaliados no futuro, se o uso crescer.
