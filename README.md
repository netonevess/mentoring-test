# Symfony Clean Code Workshop (Symfony 7)

**Objetivo:** fornecer um mini-projeto funcional porém **cheio de problemas** para praticar
_clean code_, _testes_ e _refatoração_ com seus mentorados.

## Como rodar
1. Instale dependências:
   ```bash
   composer install
   ```

2. Rode o servidor embutido (exemplo com PHP built-in):
   ```bash
   php -S localhost:8000 -t public
   ```

3. Faça uma requisição de teste (payload mínimo):
   ```bash
   curl -X POST http://localhost:8000/ -H 'Content-Type: application/json'          -d '{"customer":"John","items":[{"price":100,"qty":2}], "coupon":"BLACKFRIDAY"}'
   ```

> Observação: o projeto usa **SQLite** por padrão (arquivo `var/data.db`). A tabela `orders`
> não é criada automaticamente — você pode criá-la rapidamente só para fins de workshop:
>
> ```sql
> CREATE TABLE orders (id INTEGER PRIMARY KEY AUTOINCREMENT, customer VARCHAR(255), total REAL);
> ```

## O que está "errado" propositalmente
- `OrderController` mistura responsabilidades, lida mal com validação e retorna resposta pobre.
- `OrderService` é uma **classe Deus** com regra de desconto **errada** (90% em vez de 10%).
- `OrderRepository` concatena SQL (risco de **injection**), ignora itens, não usa transação.
- Testes em `tests/OrderTest.php` são **frágeis** e não validam comportamento.

## Desafios propostos
1. **Clean Code**: melhorar nomes, extrair funções/objetos de domínio, reduzir acoplamento.
2. **Testes**: criar testes unitários úteis para cálculo de total/descontos e
   testes de integração para o fluxo de checkout.
3. **Refatoração incremental**: corrigir a regra de desconto, separar camadas (Controller/Domain/Repository),
   parametrizar queries, introduzir transações e tratar erros graciosamente.
4. **Observabilidade** (opcional): adicionar logs estruturados para operações críticas.

## Dicas
- Use **injeção de dependências** e respeite **SRP**.
- Escreva testes antes de grandes mudanças para garantir segurança na refatoração.
- Considere introduzir uma camada de **Domínio** (ex.: `Order`, `Item`, `Coupon`).
- Evite abstrações prematuras — foque em **clareza** e **simplicidade**.
