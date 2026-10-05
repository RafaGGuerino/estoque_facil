# Estoque Fácil

Gerenciador de estoque com Java, Spring Boot, MVC, Thymeleaf e H2 local, sem login. Permite cadastrar, listar, buscar, editar e excluir produtos, preservando os dados entre execuções.

O código usa **Package by Layer** (organização de pacotes por camada), agrupando classes por responsabilidade: DTOs, Models, Controllers, Services, Repositories, Mappers, Validations e Configurations. Mantém o estilo da [API Controle interno](https://github.com/JoaoBetin/Tabelionato-de-Notas-e-Protestos/tree/main/API%20Controle%20interno): Model e DTO com Lombok, mapper manual, injeção por construtor e um service por operação.

## Executar

Use JDK 17 a 25 e Maven 3.6.3 ou superior. O primeiro build precisa de internet para baixar as dependências.

```powershell
Set-Location 'D:\Documentos\Projetos\Web II'
mvn spring-boot:run
```

Abra http://localhost:8080. Encerre com Ctrl+C no terminal do servidor.

Para testar e gerar o JAR:

```powershell
mvn clean package
java -jar target/estoque-facil-1.0.0.jar
```

Também é possível importar o `pom.xml` na IDE e executar `EstoqueApplication`. Habilite o processamento de anotações se a IDE não reconhecer os métodos gerados pelo Lombok. O Maven já está configurado para isso.

Não execute duas instâncias usando o mesmo banco. Para trocar a porta:

```powershell
mvn spring-boot:run "-Dspring-boot.run.arguments=--server.port=8081"
```

O banco fica em `dados/estoque.mv.db`, relativo à pasta em que o servidor foi iniciado. Execute sempre na pasta do projeto. A tabela continua sendo `produto`, preservando os dados da versão anterior. Os três produtos de exemplo são inseridos ao iniciar com o banco vazio; desative isso com `app.dados-exemplo=false` em `application.properties`.

## Organização

```text
src/main/java/br/com/webii/estoque/
├── EstoqueApplication.java
├── DTOs/
│   └── ProdutoDTO.java
├── Models/
│   └── ProdutoModel.java
├── Controllers/
│   ├── ProdutoController.java
│   └── ProdutoViewController.java
├── Services/
│   ├── AdicionarProduto.java
│   ├── AtualizarProduto.java
│   ├── BuscarProduto.java
│   └── DeletarProduto.java
├── Repositories/
│   └── ProdutoRepository.java
├── Mappers/
│   └── ProdutoMapper.java
├── Validations/
│   └── ProdutoValidacao.java
└── Configurations/
    └── DadosIniciais.java

src/main/resources/
├── templates/produtos/lista.html
├── templates/produtos/formulario.html
├── templates/error.html
├── static/css/style.css
├── static/js/app.js
├── messages.properties
└── application.properties
```

| Arquivo | Responsabilidade |
| --- | --- |
| ProdutoModel | Entidade mapeada para a tabela produto. |
| ProdutoDTO | Transporta os dados recebidos e devolvidos pelos controllers e services. |
| ProdutoMapper | Converte DTO em Model e Model em DTO com getters e setters. |
| ProdutoRepository | Acesso ao banco com JpaRepository e consultas por nome. |
| AdicionarProduto | Valida o DTO, converte para entidade e salva. |
| BuscarProduto | Consulta entidades e converte os resultados em DTOs. |
| AtualizarProduto | Busca por ID, altera os campos recebidos, valida e salva explicitamente. |
| DeletarProduto | Exclui pelo ID. O controller verifica antes se existe. |
| ProdutoValidacao | Verificações com if, compartilhadas pela API e pelas telas. |
| ProdutoController | API HTTP com ResponseEntity, JSON e mensagens de texto. |
| ProdutoViewController | Recebe formulários e retorna páginas Thymeleaf ou redirecionamentos. |

**Package by Layer** é uma forma de organizar pacotes por responsabilidade técnica. Antes, o projeto usava **Package by Feature**, reunindo as classes do recurso Produto. A organização por camadas continua compatível com MVC: os controllers recebem requisições, as views exibem as páginas e a camada de model contém os dados e regras. Novos DTOs devem entrar em `DTOs`, novos models em `Models`, e assim por diante. Os nomes das pastas seguem a capitalização solicitada; a convenção usual de pacotes Java é usar letras minúsculas.

## Anotações

| Anotação | Uso |
| --- | --- |
| @Entity / @Table | Define a entidade e o nome da tabela. |
| @Id / @GeneratedValue | Identifica a chave primária gerada pelo banco. |
| @Column | Define a coluna, limites e precisão do valor monetário. |
| @Data | Lombok gera getters, setters, equals, hashCode e toString. |
| @NoArgsConstructor / @AllArgsConstructor | Lombok gera os construtores. |
| @ToString | Mantida no Model seguindo a referência; @Data já inclui essa função. |
| @Component | Registra o mapper, a validação e o carregador de exemplos no Spring. |
| @Service | Registra cada classe de operação no Spring. |
| @RestController / @RequestMapping | Define o controller da API e o prefixo /produto. |
| @GetMapping / @PostMapping / @PatchMapping / @DeleteMapping | Mapeia métodos e rotas HTTP. |
| @RequestBody | Converte o JSON recebido em DTO. |
| @PathVariable / @RequestParam | Recebe valores da URL. |
| @Controller | Define o controller que renderiza as telas. |
| @ModelAttribute | Liga os campos do formulário ao DTO usado pela tela. |
| @SpringBootApplication | Configuração inicial da aplicação. |

As anotações de validação (`@Valid`, `@NotBlank`, `@NotNull`, `@Min`, etc.), `@InitBinder`, `@Transactional`, `@Bean`, `@Configuration` e `@ConditionalOnProperty` não são mais usadas no código da aplicação. As regras são verificadas com `if`. As operações de persistência usam os métodos transacionais fornecidos pelo Spring Data.

`BindingResult`, `Model` e `RedirectAttributes` permanecem apenas no controller de telas: representam erros do formulário, dados da página e mensagens após redirecionamento. Eles são objetos, não anotações.

## MVC e fluxo dos dados

As telas continuam seguindo MVC: a view é o HTML do Thymeleaf, o controller coordena HTTP e a camada de model reúne dados, operações e persistência.

```text
Formulário → ProdutoViewController → DTO → Service → Mapper → Model → Repository → H2
API JSON   → ProdutoController     → DTO → Service → Mapper → Model → Repository → H2
```

Os controllers compartilham os mesmos services. O controller de telas entrega HTML; o controller da API entrega dados e mensagens com ResponseEntity.

## Rotas da API

| Método | Rota | Resultado |
| --- | --- | --- |
| GET | /produto/listar | Lista de DTOs; aceita ?busca=caneta. |
| GET | /produto/listarID/{id} | DTO do produto. |
| POST | /produto/criar | Cadastra um produto. |
| PATCH | /produto/atualizar/{id} | Atualiza os campos enviados. |
| DELETE | /produto/deletar/{id} | Exclui o produto. |

A API segue as respostas da referência: 200 nas consultas/alterações bem-sucedidas, 201 ao cadastrar e 404 para produto inexistente ou lista vazia. Dados inválidos retornam 400. As consultas retornam JSON; criação, atualização, exclusão e erros de validação retornam texto.

Exemplo de corpo JSON para `POST /produto/criar`, com `Content-Type: application/json`:

```json
{
  "nome": "Borracha",
  "categoria": "Papelaria",
  "preco": 2.50,
  "quantidade": 20
}
```

Exemplo de `PATCH /produto/atualizar/1`:

```json
{
  "quantidade": 15
}
```

Campos ausentes ou null no PATCH permanecem com o valor anterior. O ID do corpo é ignorado: no cadastro ele é gerado pelo banco; na edição vale o ID da URL. A edição valida o resultado completo antes de salvar.

## Rotas das telas

| Método | Rota | Ação |
| --- | --- | --- |
| GET | / | Redireciona para /produtos. |
| GET | /produtos | Lista; aceita ?busca=caneta. |
| GET | /produtos/novo | Formulário de cadastro. |
| POST | /produtos | Cadastra. |
| GET | /produtos/{id}/editar | Formulário de edição. |
| POST | /produtos/{id} | Atualiza. |
| POST | /produtos/{id}/excluir | Exclui. |

Formulários inválidos exibem os erros sem alterar o banco. Operações concluídas redirecionam com 302. A listagem vazia das telas retorna 200 com uma mensagem; a API retorna 404, conforme a referência.

## Testes e apresentação

```powershell
mvn test
```

Os testes usam bancos H2 em memória separados dos dados locais. Cobrem o CRUD das telas e da API, busca, validação, atualização parcial, proteção do ID, preservação do banco em edição inválida e respostas HTTP.

Veja `APRESENTACAO.md` para o roteiro da aula.

O projeto mantém Spring Boot 3.5.16, Java compatível com 17 e H2 para execução simples. A refatoração acompanha o estilo da API de referência, sem exigir migração para PostgreSQL ou mudança da versão do Spring.

A aplicação é uma demonstração acadêmica local, escutando em 127.0.0.1, sem login. O enunciado recebido está incompleto; confira possíveis requisitos da segunda página antes de entregar.

