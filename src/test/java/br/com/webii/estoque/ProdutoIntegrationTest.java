package br.com.webii.estoque;

import br.com.webii.estoque.Models.ProdutoModel;
import br.com.webii.estoque.Repositories.ProdutoRepository;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.test.autoconfigure.web.servlet.AutoConfigureMockMvc;
import org.springframework.boot.test.context.SpringBootTest;
import org.springframework.test.web.servlet.MockMvc;
import java.math.BigDecimal;
import static org.assertj.core.api.Assertions.assertThat;
import static org.hamcrest.Matchers.containsString;
import static org.hamcrest.Matchers.not;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.*;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.*;

@SpringBootTest(properties = {
    "spring.datasource.url=jdbc:h2:mem:teste;DB_CLOSE_DELAY=-1",
    "spring.jpa.hibernate.ddl-auto=create-drop",
    "app.dados-exemplo=false"
})
@AutoConfigureMockMvc
class ProdutoIntegrationTest {
    @Autowired MockMvc mvc;
    @Autowired ProdutoRepository repository;

    @BeforeEach
    void limparBanco() { repository.deleteAll(); }

    @Test
    void renderizaPaginasEEstadoVazio() throws Exception {
        mvc.perform(get("/")).andExpect(redirectedUrl("/produtos"));
        mvc.perform(get("/produtos")).andExpect(status().isOk())
            .andExpect(content().string(containsString("Nenhum produto encontrado")));
        mvc.perform(get("/produtos/novo")).andExpect(status().isOk())
            .andExpect(content().string(containsString("Salvar produto")));
    }

    @Test
    void executaCicloCompletoDeCadastroEdicaoEExclusao() throws Exception {
        mvc.perform(post("/produtos").param("nome", "Caderno").param("categoria", "Papelaria")
                .param("preco", "24.90").param("quantidade", "10"))
            .andExpect(status().is3xxRedirection()).andExpect(redirectedUrl("/produtos"));
        ProdutoModel salvo = repository.findAll().get(0);
        assertThat(salvo.getPreco()).isEqualByComparingTo("24.90");
        mvc.perform(get("/produtos")).andExpect(content().string(containsString("R$ 24,90")));
        mvc.perform(get("/produtos/" + salvo.getId() + "/editar"))
            .andExpect(status().isOk()).andExpect(content().string(containsString("Caderno")));
        mvc.perform(post("/produtos/" + salvo.getId()).param("nome", "Caderno grande")
                .param("categoria", "Papelaria").param("preco", "29.90").param("quantidade", "0"))
            .andExpect(redirectedUrl("/produtos"));
        ProdutoModel atualizado = repository.findById(salvo.getId()).orElseThrow();
        assertThat(atualizado.getNome()).isEqualTo("Caderno grande");
        assertThat(atualizado.getQuantidade()).isZero();
        mvc.perform(post("/produtos/" + salvo.getId() + "/excluir"))
            .andExpect(redirectedUrl("/produtos"));
        assertThat(repository.count()).isZero();
    }

    @Test
    void rejeitaCamposInvalidosSemGravar() throws Exception {
        mvc.perform(post("/produtos").param("nome", " ").param("categoria", "")
                .param("preco", "-1").param("quantidade", "-2"))
            .andExpect(status().isOk())
            .andExpect(model().attributeHasFieldErrors("produto", "nome", "categoria", "preco", "quantidade"))
            .andExpect(content().string(containsString("Revise os campos")));
        assertThat(repository.count()).isZero();
    }

    @Test
    void rejeitaNumeroInvalidoEEdicaoInvalidaPreservaDados() throws Exception {
        ProdutoModel produto = repository.save(new ProdutoModel(null, "Caneta", "Papelaria", new BigDecimal("3.50"), 4));
        mvc.perform(post("/produtos/" + produto.getId()).param("nome", "Alterado")
                .param("categoria", "Papelaria").param("preco", "abc").param("quantidade", "1.5"))
            .andExpect(status().isOk())
            .andExpect(model().attributeHasFieldErrors("produto", "preco", "quantidade"));
        assertThat(repository.findById(produto.getId()).orElseThrow().getNome()).isEqualTo("Caneta");
    }

    @Test
    void filtraPorNomeSemDiferenciarMaiusculas() throws Exception {
        repository.save(new ProdutoModel(null, "Caneta", "Papelaria", new BigDecimal("3.50"), 4));
        repository.save(new ProdutoModel(null, "Mochila", "Acessórios", new BigDecimal("90.00"), 2));
        mvc.perform(get("/produtos").param("busca", " CAN "))
            .andExpect(status().isOk()).andExpect(content().string(containsString("Caneta")))
            .andExpect(content().string(not(containsString("Mochila"))));
    }

    @Test
    void retorna404ParaProdutoInexistenteENaoExcluiPorGet() throws Exception {
        mvc.perform(get("/produtos/999999/editar")).andExpect(status().isNotFound());
        mvc.perform(post("/produtos/999999/excluir")).andExpect(status().isNotFound());
        ProdutoModel produto = repository.save(new ProdutoModel(null, "Caneta", "Papelaria", new BigDecimal("3.50"), 4));
        mvc.perform(get("/produtos/" + produto.getId() + "/excluir"))
            .andExpect(status().isMethodNotAllowed());
        assertThat(repository.existsById(produto.getId())).isTrue();
    }
}


