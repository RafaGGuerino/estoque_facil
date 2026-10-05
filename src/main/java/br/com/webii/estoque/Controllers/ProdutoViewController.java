package br.com.webii.estoque.Controllers;

import br.com.webii.estoque.Services.AdicionarProduto;
import br.com.webii.estoque.Services.AtualizarProduto;
import br.com.webii.estoque.Services.BuscarProduto;
import br.com.webii.estoque.Services.DeletarProduto;
import br.com.webii.estoque.DTOs.ProdutoDTO;
import br.com.webii.estoque.Validations.ProdutoValidacao;

import jakarta.servlet.http.HttpServletResponse;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.validation.BindingResult;
import org.springframework.web.bind.annotation.*;
import org.springframework.web.servlet.mvc.support.RedirectAttributes;

import java.util.Map;

// As telas usam os mesmos DTOs e services da API.
@Controller
public class ProdutoViewController {
    AdicionarProduto adicionarProduto;
    AtualizarProduto atualizarProduto;
    BuscarProduto buscarProduto;
    DeletarProduto deletarProduto;
    ProdutoValidacao produtoValidacao;

    public ProdutoViewController(AdicionarProduto adicionarProduto, AtualizarProduto atualizarProduto, BuscarProduto buscarProduto, DeletarProduto deletarProduto, ProdutoValidacao produtoValidacao) {
        this.adicionarProduto = adicionarProduto;
        this.atualizarProduto = atualizarProduto;
        this.buscarProduto = buscarProduto;
        this.deletarProduto = deletarProduto;
        this.produtoValidacao = produtoValidacao;
    }

    @GetMapping("/")
    public String inicio() {
        return "redirect:/produtos";
    }

    @GetMapping("/produtos")
    public String buscarTodos(@RequestParam(defaultValue = "") String busca, Model model) {
        model.addAttribute("produtos", buscarProduto.buscarPorNome(busca));
        model.addAttribute("busca", busca);
        return "produtos/lista";
    }

    @GetMapping("/produtos/novo")
    public String novo(Model model) {
        model.addAttribute("produto", new ProdutoDTO());
        return prepararFormulario(model, null);
    }

    @PostMapping("/produtos")
    public String adicionarProduto(@ModelAttribute("produto") ProdutoDTO produtoDTO, BindingResult resultado, Model model, RedirectAttributes redirect) {
        validarFormulario(produtoDTO, resultado);
        if (resultado.hasErrors()) {
            return prepararFormulario(model, null);
        }
        adicionarProduto.adicionarProduto(produtoDTO);
        redirect.addFlashAttribute("sucesso", "Produto cadastrado com sucesso!");
        return "redirect:/produtos";
    }

    @GetMapping("/produtos/{id}/editar")
    public String editar(@PathVariable Long id, Model model, HttpServletResponse response) {
        ProdutoDTO produtoDTO = buscarProduto.buscarPorID(id);
        if (produtoDTO == null) {
            return produtoNaoEncontrado(model, response);
        }
        model.addAttribute("produto", produtoDTO);
        return prepararFormulario(model, id);
    }

    @PostMapping("/produtos/{id}")
    public String atualizarProduto(@PathVariable Long id, @ModelAttribute("produto") ProdutoDTO produtoDTO, BindingResult resultado, Model model, RedirectAttributes redirect, HttpServletResponse response) {
        if (buscarProduto.buscarPorID(id) == null) {
            return produtoNaoEncontrado(model, response);
        }
        validarFormulario(produtoDTO, resultado);
        if (resultado.hasErrors()) {
            return prepararFormulario(model, id);
        }
        ProdutoDTO produtoAtualizado = atualizarProduto.atualizarProduto(id, produtoDTO);
        if (produtoAtualizado == null) {
            return produtoNaoEncontrado(model, response);
        }
        redirect.addFlashAttribute("sucesso", "Produto atualizado com sucesso!");
        return "redirect:/produtos";
    }

    @PostMapping("/produtos/{id}/excluir")
    public String deletarProduto(@PathVariable Long id, Model model, RedirectAttributes redirect, HttpServletResponse response) {
        if (buscarProduto.buscarPorID(id) == null) {
            return produtoNaoEncontrado(model, response);
        }
        deletarProduto.deletarProduto(id);
        redirect.addFlashAttribute("sucesso", "Produto excluído com sucesso!");
        return "redirect:/produtos";
    }

    private void validarFormulario(ProdutoDTO produtoDTO, BindingResult resultado) {
        Map<String, String> erros = produtoValidacao.validar(produtoDTO);
        for (Map.Entry<String, String> erro : erros.entrySet()) {
            if (!resultado.hasFieldErrors(erro.getKey())) {
                resultado.rejectValue(erro.getKey(), "invalido", erro.getValue());
            }
        }
    }

    private String prepararFormulario(Model model, Long id) {
        if (id == null) {
            model.addAttribute("titulo", "Novo produto");
            model.addAttribute("acao", "/produtos");
        } else {
            model.addAttribute("titulo", "Editar produto");
            model.addAttribute("acao", "/produtos/" + id);
        }
        return "produtos/formulario";
    }

    private String produtoNaoEncontrado(Model model, HttpServletResponse response) {
        response.setStatus(404);
        model.addAttribute("status", 404);
        return "error";
    }
}

