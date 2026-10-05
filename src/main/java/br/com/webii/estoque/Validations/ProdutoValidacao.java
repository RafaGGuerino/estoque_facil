package br.com.webii.estoque.Validations;

import br.com.webii.estoque.DTOs.ProdutoDTO;

import org.springframework.stereotype.Component;

import java.math.BigDecimal;
import java.util.LinkedHashMap;
import java.util.Map;

@Component
public class ProdutoValidacao {

    public Map<String, String> validar(ProdutoDTO produtoDTO) {
        Map<String, String> erros = new LinkedHashMap<>();

        if (produtoDTO.getNome() == null || produtoDTO.getNome().isBlank()) {
            erros.put("nome", "Informe o nome do produto.");
        } else if (produtoDTO.getNome().trim().length() > 100) {
            erros.put("nome", "O nome deve ter até 100 caracteres.");
        }

        if (produtoDTO.getCategoria() == null || produtoDTO.getCategoria().isBlank()) {
            erros.put("categoria", "Informe a categoria.");
        } else if (produtoDTO.getCategoria().trim().length() > 60) {
            erros.put("categoria", "A categoria deve ter até 60 caracteres.");
        }

        if (produtoDTO.getPreco() == null) {
            erros.put("preco", "Informe o preço.");
        } else if (produtoDTO.getPreco().compareTo(BigDecimal.ZERO) <= 0) {
            erros.put("preco", "O preço deve ser maior que zero.");
        } else if (produtoDTO.getPreco().compareTo(new BigDecimal("99999999.99")) > 0
                || produtoDTO.getPreco().stripTrailingZeros().scale() > 2) {
            erros.put("preco", "Use até 8 dígitos inteiros e 2 casas decimais.");
        }

        if (produtoDTO.getQuantidade() == null) {
            erros.put("quantidade", "Informe a quantidade.");
        } else if (produtoDTO.getQuantidade() < 0 || produtoDTO.getQuantidade() > 999999) {
            erros.put("quantidade", "A quantidade deve estar entre 0 e 999999.");
        }

        return erros;
    }

    public void validarOuLancarErro(ProdutoDTO produtoDTO) {
        Map<String, String> erros = validar(produtoDTO);

        if (!erros.isEmpty()) {
            throw new IllegalArgumentException(String.join(" ", erros.values()));
        }
    }
}

