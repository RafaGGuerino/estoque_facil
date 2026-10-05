package br.com.webii.estoque.DTOs;

import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;

import java.math.BigDecimal;

@Data
@NoArgsConstructor
@AllArgsConstructor
public class ProdutoDTO {
    private Long id;

    private String nome;

    private String categoria;

    private BigDecimal preco;

    private Integer quantidade;
}

