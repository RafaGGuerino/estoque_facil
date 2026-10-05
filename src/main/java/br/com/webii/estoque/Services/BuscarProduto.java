package br.com.webii.estoque.Services;

import br.com.webii.estoque.DTOs.ProdutoDTO;
import br.com.webii.estoque.Mappers.ProdutoMapper;
import br.com.webii.estoque.Models.ProdutoModel;
import br.com.webii.estoque.Repositories.ProdutoRepository;

import org.springframework.stereotype.Service;

import java.util.List;
import java.util.Optional;
import java.util.stream.Collectors;

@Service
public class BuscarProduto {
    ProdutoRepository produtoRepository;
    ProdutoMapper produtoMapper;

    public BuscarProduto(ProdutoRepository produtoRepository, ProdutoMapper produtoMapper) {
        this.produtoRepository = produtoRepository;
        this.produtoMapper = produtoMapper;
    }

    public List<ProdutoDTO> buscarTodos() {
        List<ProdutoModel> produtoModelList = produtoRepository.findAllByOrderByNomeAsc();

        return produtoModelList.stream()
                .map(produtoMapper::toDTO)
                .collect(Collectors.toList());
    }

    public List<ProdutoDTO> buscarPorNome(String nome) {
        if (nome == null || nome.isBlank()) {
            return buscarTodos();
        }

        List<ProdutoModel> produtoModelList = produtoRepository.findByNomeContainingIgnoreCaseOrderByNomeAsc(nome.trim());

        return produtoModelList.stream()
                .map(produtoMapper::toDTO)
                .collect(Collectors.toList());
    }

    public ProdutoDTO buscarPorID(Long id) {
        Optional<ProdutoModel> produtoModelOptional = produtoRepository.findById(id);

        return produtoModelOptional.map(produtoMapper::toDTO).orElse(null);
    }
}

