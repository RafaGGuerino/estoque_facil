package br.com.webii.estoque.Services;

import br.com.webii.estoque.DTOs.ProdutoDTO;
import br.com.webii.estoque.Mappers.ProdutoMapper;
import br.com.webii.estoque.Models.ProdutoModel;
import br.com.webii.estoque.Repositories.ProdutoRepository;
import br.com.webii.estoque.Validations.ProdutoValidacao;

import org.springframework.stereotype.Service;

@Service
public class AdicionarProduto {
    ProdutoRepository produtoRepository;
    ProdutoMapper produtoMapper;
    ProdutoValidacao produtoValidacao;

    public AdicionarProduto(ProdutoRepository produtoRepository, ProdutoMapper produtoMapper, ProdutoValidacao produtoValidacao) {
        this.produtoRepository = produtoRepository;
        this.produtoMapper = produtoMapper;
        this.produtoValidacao = produtoValidacao;
    }

    public ProdutoDTO adicionarProduto(ProdutoDTO produtoDTO) {
        produtoValidacao.validarOuLancarErro(produtoDTO);
        ProdutoModel produtoModel = produtoMapper.toEntity(produtoDTO);

        // No cadastro, o ID sempre é gerado pelo banco.
        produtoModel.setId(null);
        produtoModel.setNome(produtoModel.getNome().trim());
        produtoModel.setCategoria(produtoModel.getCategoria().trim());

        ProdutoModel produtoSalvo = produtoRepository.save(produtoModel);
        return produtoMapper.toDTO(produtoSalvo);
    }
}

