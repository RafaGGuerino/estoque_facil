package br.com.webii.estoque.Repositories;

import br.com.webii.estoque.Models.ProdutoModel;

import org.springframework.data.jpa.repository.JpaRepository;

import java.util.List;

public interface ProdutoRepository extends JpaRepository<ProdutoModel, Long> {
    List<ProdutoModel> findAllByOrderByNomeAsc();
    List<ProdutoModel> findByNomeContainingIgnoreCaseOrderByNomeAsc(String nome);
}

