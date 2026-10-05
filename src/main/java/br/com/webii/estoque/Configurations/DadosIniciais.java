package br.com.webii.estoque.Configurations;

import br.com.webii.estoque.Models.ProdutoModel;
import br.com.webii.estoque.Repositories.ProdutoRepository;

import org.springframework.boot.CommandLineRunner;
import org.springframework.core.env.Environment;
import org.springframework.stereotype.Component;

import java.math.BigDecimal;
import java.util.List;

@Component
public class DadosIniciais implements CommandLineRunner {
    ProdutoRepository produtoRepository;
    Environment environment;

    public DadosIniciais(ProdutoRepository produtoRepository, Environment environment) {
        this.produtoRepository = produtoRepository;
        this.environment = environment;
    }

    @Override
    public void run(String... args) {
        boolean carregarExemplos = environment.getProperty("app.dados-exemplo", Boolean.class, true);
        if (carregarExemplos && produtoRepository.count() == 0) {
            produtoRepository.saveAll(List.of(
                new ProdutoModel(null, "Caderno universitário", "Papelaria", new BigDecimal("24.90"), 30),
                new ProdutoModel(null, "Caneta azul", "Papelaria", new BigDecimal("3.50"), 100),
                new ProdutoModel(null, "Mochila", "Acessórios", new BigDecimal("129.90"), 8)
            ));
        }
    }
}

