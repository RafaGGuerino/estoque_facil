package br.com.webii.estoque.Mappers;

import br.com.webii.estoque.DTOs.ProdutoDTO;
import br.com.webii.estoque.Models.ProdutoModel;

import org.springframework.stereotype.Component;

@Component
public class ProdutoMapper {

    public ProdutoDTO toDTO(ProdutoModel model) {
        if (model == null) return null;

        ProdutoDTO dto = new ProdutoDTO();

        dto.setId(model.getId());
        dto.setNome(model.getNome());
        dto.setCategoria(model.getCategoria());
        dto.setPreco(model.getPreco());
        dto.setQuantidade(model.getQuantidade());

        return dto;
    }

    public ProdutoModel toEntity(ProdutoDTO dto) {
        if (dto == null) return null;

        ProdutoModel model = new ProdutoModel();

        model.setId(dto.getId());
        model.setNome(dto.getNome());
        model.setCategoria(dto.getCategoria());
        model.setPreco(dto.getPreco());
        model.setQuantidade(dto.getQuantidade());

        return model;
    }
}

