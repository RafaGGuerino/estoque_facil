package br.com.webii.estoque.Services;

import br.com.webii.estoque.DTOs.ProdutoDTO;
import br.com.webii.estoque.Mappers.ProdutoMapper;
import br.com.webii.estoque.Models.ProdutoModel;
import br.com.webii.estoque.Repositories.ProdutoRepository;
import br.com.webii.estoque.Validations.ProdutoValidacao;

import org.springframework.stereotype.Service;

@Service
public class AtualizarProduto {
    ProdutoRepository produtoRepository;
    ProdutoMapper produtoMapper;
    ProdutoValidacao produtoValidacao;

    public AtualizarProduto(ProdutoRepository produtoRepository, ProdutoMapper produtoMapper, ProdutoValidacao produtoValidacao) {
        this.produtoRepository = produtoRepository;
        this.produtoMapper = produtoMapper;
        this.produtoValidacao = produtoValidacao;
    }

    public ProdutoDTO atualizarProduto(Long id, ProdutoDTO produtoDTO) {
        ProdutoModel produtoModel = produtoRepository.findById(id).orElse(null);

        if (produtoModel == null) return null;

        // PATCH altera apenas os campos enviados; o ID válido é o da URL.
        if (produtoDTO.getNome() != null) {
            produtoModel.setNome(produtoDTO.getNome().trim());
        }
        if (produtoDTO.getCategoria() != null) {
            produtoModel.setCategoria(produtoDTO.getCategoria().trim());
        }
        if (produtoDTO.getPreco() != null) {
            produtoModel.setPreco(produtoDTO.getPreco());
        }
        if (produtoDTO.getQuantidade() != null) {
            produtoModel.setQuantidade(produtoDTO.getQuantidade());
        }

        produtoValidacao.validarOuLancarErro(produtoMapper.toDTO(produtoModel));
        ProdutoModel produtoSalvo = produtoRepository.save(produtoModel);
        return produtoMapper.toDTO(produtoSalvo);
    }
}

