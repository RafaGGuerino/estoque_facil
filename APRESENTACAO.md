# Roteiro de apresentação — Estoque Fácil

## 1. Apresentar o projeto (30 segundos)

“Criamos um gerenciador de estoque com Java, Spring Boot e MVC. Ele cadastra produtos com nome, categoria, preço e quantidade. Organizamos o código por camadas, usando Package by Layer: DTOs, Models, Controllers, Services e Repositories, com mapper e um service para cada operação.”

## 2. Demonstrar as telas (2 minutos)

1. Execute `mvn spring-boot:run` e abra http://localhost:8080.
2. Mostre os produtos de exemplo.
3. Cadastre Borracha, Papelaria, R$ 2,50, 20 unidades.
4. Busque por “borracha”.
5. Edite o preço e a quantidade.
6. Mostre que o formulário impede uma quantidade negativa e explique que o servidor também verifica os dados com if.
7. Exclua o produto de demonstração e limpe a busca.

## 3. Explicar o código (2 minutos)

Dentro de `src/main/java/br/com/webii/estoque/`:

- Abra `Models/ProdutoModel.java`: entidade JPA, tabela, colunas e anotações Lombok que geram construtores, getters e setters.
- Abra `DTOs/ProdutoDTO.java`: objeto que transporta os dados, sem mapeamento de tabela.
- Abra `Mappers/ProdutoMapper.java`: conversão manual entre Model e DTO.
- Abra `Services/AdicionarProduto.java`: valida, converte e salva no repository.
- Abra `Services/AtualizarProduto.java`: verifica campos recebidos com if, valida e salva explicitamente.
- Abra `Controllers/ProdutoController.java`: @RestController, @RequestMapping, ResponseEntity e métodos HTTP, no padrão da API Controle interno.
- Abra `Controllers/ProdutoViewController.java`: @Controller retorna o nome do HTML e reutiliza os mesmos services.
- Abra `src/main/resources/templates/produtos/lista.html`: th:each monta as linhas da tabela.

“O Model representa os dados persistidos. O DTO transporta dados e o Mapper converte os dois. O Controller recebe a requisição, chama o Service e devolve a resposta. O Repository acessa o banco. Para as telas, o Thymeleaf renderiza a View.”

## 4. Mostrar a API e os testes (1 minuto)

Abra http://localhost:8080/produto/listar para mostrar os mesmos produtos em JSON.

Opcionalmente, no Postman ou Insomnia, envie `PATCH http://localhost:8080/produto/atualizar/1` com Content-Type application/json e corpo:

```json
{ "quantidade": 15 }
```

Use o ID de um produto existente. Atualize a lista no navegador para mostrar que a API e as telas compartilham o banco.

Execute `mvn test`: os testes verificam telas, API, validação, atualização parcial e persistência das alterações. Usam H2 separado em memória.

## Relação com os requisitos

| Requisito | Demonstração |
| --- | --- |
| Servidor HTTP | Tomcat embutido recebe requisições e devolve HTML ou JSON. |
| Roteamento | Anotações nos controllers mapeiam URLs e métodos HTTP. |
| Separação de responsabilidades | Model, DTO, Mapper, Controller, Repository, services e templates. |
| Justificativa tecnológica | Java orientado a objetos; Spring Boot simplifica a execução; MVC organiza as telas; H2 dispensa instalação de banco. |

## Perguntas comuns

**Qual é o nome dessa organização?** Package by Layer, ou organização de pacotes por camada. Cada pasta reúne classes com a mesma responsabilidade técnica. Ela pode ser usada junto com MVC.


**Por que dois controllers?** Um expõe a API JSON no padrão já utilizado no outro projeto. O outro conecta as telas MVC aos mesmos services.

**Por que DTO e Model separados?** O Model representa a tabela; o DTO é usado para receber e devolver dados. Isso evita ligar o formulário diretamente à entidade persistida.

**Por que um service por operação?** Segue a organização da API de referência e deixa cada classe responsável por uma ação.

**Como os dados são validados?** `ProdutoValidacao` usa if para verificar campos obrigatórios, limites, preço positivo e quantidade não negativa. As telas e a API compartilham essas regras.

**Onde estão os dados?** Em `dados/estoque.mv.db`, preservados ao reiniciar.

**O que mudou em relação à referência?** O domínio é estoque, o banco é H2 e há telas Thymeleaf. A atualização verifica os campos do DTO recebido e salva explicitamente no repository.

## Antes da aula

- Execute o projeto com internet uma vez para baixar dependências.
- Rode `mvn test`.
- Confira se a porta 8080 está livre e não há outra instância usando o banco.
- Deixe abertos os arquivos principais e a lista de produtos.
- Confira eventuais exigências da parte do enunciado não fornecida.

