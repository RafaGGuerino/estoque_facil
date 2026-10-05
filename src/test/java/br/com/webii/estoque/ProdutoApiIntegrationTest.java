package br.com.webii.estoque;

import br.com.webii.estoque.Models.ProdutoModel;
import br.com.webii.estoque.Repositories.ProdutoRepository;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.test.autoconfigure.web.servlet.AutoConfigureMockMvc;
import org.springframework.boot.test.context.SpringBootTest;
import org.springframework.http.MediaType;
import org.springframework.test.web.servlet.MockMvc;

import java.math.BigDecimal;

import static org.assertj.core.api.Assertions.assertThat;
import static org.hamcrest.Matchers.containsString;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.*;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.*;

@SpringBootTest(properties = {
    "spring.datasource.url=jdbc:h2:mem:teste-api;DB_CLOSE_DELAY=-1",
    "spring.jpa.hibernate.ddl-auto=create-drop",
    "app.dados-exemplo=false"
})
@AutoConfigureMockMvc
class ProdutoApiIntegrationTest {
    @Autowired MockMvc mvc;
    @Autowired ProdutoRepository repository;

    @BeforeEach
    void limparBanco() { repository.deleteAll(); }

    @Test
    void cadastraListaAtualizaParcialmenteEExclui() throws Exception {
        mvc.perform(post("/produto/criar").contentType(MediaType.APPLICATION_JSON)
                .content("""
                    {"nome":" Caderno ","categoria":"Papelaria","preco":24.90,"quantidade":10}
                    """))
            .andExpect(status().isCreated()).andExpect(content().string("Caderno foi criado"));
        Long id = repository.findAll().get(0).getId();
        mvc.perform(get("/produto/listar").param("busca", "CAD"))
            .andExpect(status().isOk()).andExpect(jsonPath("$[0].nome").value("Caderno"));
        mvc.perform(patch("/produto/atualizar/" + id).contentType(MediaType.APPLICATION_JSON)
                .content("{\"quantidade\":0}"))
            .andExpect(status().isOk());
        mvc.perform(get("/produto/listarID/" + id))
            .andExpect(status().isOk()).andExpect(jsonPath("$.quantidade").value(0))
            .andExpect(jsonPath("$.nome").value("Caderno"))
            .andExpect(jsonPath("$.categoria").value("Papelaria"))
            .andExpect(jsonPath("$.preco").value(24.90));
        mvc.perform(delete("/produto/deletar/" + id)).andExpect(status().isOk());
        assertThat(repository.count()).isZero();
    }

    @Test
    void retorna404ParaListaVaziaEIdsInexistentes() throws Exception {
        mvc.perform(get("/produto/listar")).andExpect(status().isNotFound());
        mvc.perform(get("/produto/listarID/999999")).andExpect(status().isNotFound());
        mvc.perform(delete("/produto/deletar/999999")).andExpect(status().isNotFound());
        mvc.perform(patch("/produto/atualizar/999999").contentType(MediaType.APPLICATION_JSON)
                .content("{\"quantidade\":5}")).andExpect(status().isNotFound());
    }

    @Test
    void rejeitaCadastroInvalidoSemGravar() throws Exception {
        mvc.perform(post("/produto/criar").contentType(MediaType.APPLICATION_JSON)
                .content("{\"nome\":\" \",\"categoria\":\"\",\"preco\":-1,\"quantidade\":-1}"))
            .andExpect(status().isBadRequest()).andExpect(content().string(containsString("Informe o nome")));
        mvc.perform(post("/produto/criar").contentType(MediaType.APPLICATION_JSON).content("{}"))
            .andExpect(status().isBadRequest());
        mvc.perform(post("/produto/criar").contentType(MediaType.APPLICATION_JSON)
                .content("{\"nome\":\"Caneta\",\"categoria\":\"Papelaria\",\"preco\":1.001,\"quantidade\":5}"))
            .andExpect(status().isBadRequest());
        assertThat(repository.count()).isZero();
    }

    @Test
    void edicaoInvalidaNaoAlteraBanco() throws Exception {
        ProdutoModel produto = repository.save(new ProdutoModel(null, "Caneta", "Papelaria", new BigDecimal("3.50"), 4));
        mvc.perform(patch("/produto/atualizar/" + produto.getId()).contentType(MediaType.APPLICATION_JSON)
                .content("{\"nome\":\"Alterado\",\"preco\":-1}"))
            .andExpect(status().isBadRequest());
        ProdutoModel salvo = repository.findById(produto.getId()).orElseThrow();
        assertThat(salvo.getNome()).isEqualTo("Caneta");
        assertThat(salvo.getPreco()).isEqualByComparingTo("3.50");
    }

    @Test
    void ignoraIdDoCorpoNoCadastroENaEdicao() throws Exception {
        ProdutoModel original = repository.save(new ProdutoModel(null, "Caneta", "Papelaria", new BigDecimal("3.50"), 4));
        mvc.perform(post("/produto/criar").contentType(MediaType.APPLICATION_JSON)
                .content("{\"id\":" + original.getId() + ",\"nome\":\"Borracha\",\"categoria\":\"Papelaria\",\"preco\":2.50,\"quantidade\":3}"))
            .andExpect(status().isCreated());
        assertThat(repository.count()).isEqualTo(2);
        assertThat(repository.findById(original.getId()).orElseThrow().getNome()).isEqualTo("Caneta");
        Long novoId = repository.findByNomeContainingIgnoreCaseOrderByNomeAsc("Borracha").get(0).getId();
        mvc.perform(patch("/produto/atualizar/" + novoId).contentType(MediaType.APPLICATION_JSON)
                .content("{\"id\":" + original.getId() + ",\"quantidade\":9}"))
            .andExpect(status().isOk());
        assertThat(repository.findById(original.getId()).orElseThrow().getQuantidade()).isEqualTo(4);
        assertThat(repository.findById(novoId).orElseThrow().getQuantidade()).isEqualTo(9);
    }
}

