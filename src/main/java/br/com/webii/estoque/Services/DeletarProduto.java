package br.com.webii.estoque.Services;

import br.com.webii.estoque.Repositories.ProdutoRepository;

import org.springframework.stereotype.Service;

@Service
public class DeletarProduto {
    ProdutoRepository produtoRepository;

    public DeletarProduto(ProdutoRepository produtoRepository) {
        this.produtoRepository = produtoRepository;
    }

    public void deletarProduto(Long id) {
        produtoRepository.deleteById(id);
    }
}

