package br.com.webii.estoque.Controllers;

import br.com.webii.estoque.Services.AdicionarProduto;
import br.com.webii.estoque.Services.AtualizarProduto;
import br.com.webii.estoque.Services.BuscarProduto;
import br.com.webii.estoque.Services.DeletarProduto;
import br.com.webii.estoque.DTOs.ProdutoDTO;

import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping("/produto")
public class ProdutoController {
    AdicionarProduto adicionarProduto;
    AtualizarProduto atualizarProduto;
    BuscarProduto buscarProduto;
    DeletarProduto deletarProduto;

    public ProdutoController(AdicionarProduto adicionarProduto, AtualizarProduto atualizarProduto, BuscarProduto buscarProduto, DeletarProduto deletarProduto) {
        this.adicionarProduto = adicionarProduto;
        this.atualizarProduto = atualizarProduto;
        this.buscarProduto = buscarProduto;
        this.deletarProduto = deletarProduto;
    }

    @GetMapping("/listar")
    public ResponseEntity<?> buscarTodos(@RequestParam(defaultValue = "") String busca) {
        List<ProdutoDTO> produtoDTOList = buscarProduto.buscarPorNome(busca);

        if (!produtoDTOList.isEmpty()) {
            return ResponseEntity.ok(produtoDTOList);
        }
        return ResponseEntity.status(HttpStatus.NOT_FOUND)
                .body("Nenhum produto encontrado");
    }

    @GetMapping("/listarID/{id}")
    public ResponseEntity<?> buscarPorID(@PathVariable Long id) {
        ProdutoDTO produtoDTO = buscarProduto.buscarPorID(id);

        if (produtoDTO != null) {
            return ResponseEntity.ok(produtoDTO);
        }
        return ResponseEntity.status(HttpStatus.NOT_FOUND)
                .body("Produto " + id + " não encontrado");
    }

    @PostMapping("/criar")
    public ResponseEntity<String> adicionarProduto(@RequestBody ProdutoDTO produtoDTO) {
        try {
            ProdutoDTO produtoDTOcriado = adicionarProduto.adicionarProduto(produtoDTO);

            return ResponseEntity.status(HttpStatus.CREATED)
                    .body(produtoDTOcriado.getNome() + " foi criado");
        } catch (IllegalArgumentException erro) {
            return ResponseEntity.status(HttpStatus.BAD_REQUEST).body(erro.getMessage());
        }
    }

    @PatchMapping("/atualizar/{id}")
    public ResponseEntity<String> atualizarProduto(@PathVariable Long id, @RequestBody ProdutoDTO produtoDTO) {
        try {
            ProdutoDTO produtoDTOatualizado = atualizarProduto.atualizarProduto(id, produtoDTO);

            if (produtoDTOatualizado != null) {
                return ResponseEntity.ok(id + " foi atualizado com sucesso");
            }
            return ResponseEntity.status(HttpStatus.NOT_FOUND)
                    .body("Produto " + id + " não encontrado");
        } catch (IllegalArgumentException erro) {
            return ResponseEntity.status(HttpStatus.BAD_REQUEST).body(erro.getMessage());
        }
    }

    @DeleteMapping("/deletar/{id}")
    public ResponseEntity<String> deletarProduto(@PathVariable Long id) {
        ProdutoDTO produtoDTO = buscarProduto.buscarPorID(id);

        if (produtoDTO != null) {
            deletarProduto.deletarProduto(id);
            return ResponseEntity.ok(id + " foi removido com sucesso");
        }
        return ResponseEntity.status(HttpStatus.NOT_FOUND)
                .body("Produto " + id + " não encontrado");
    }
}

