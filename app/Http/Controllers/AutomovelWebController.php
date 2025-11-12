<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AutomovelWebController extends Controller
{
    // URL base da API
    private $urlApi = 'https://apiautomoveis.webapptech.site/api/automoveis';

    /**
     * Exibe a lista de automóveis
     */
    public function index(Request $request)
    {
         try {
        $busca = $request->input('busca');

        // 1. Sempre busca TODOS os automóveis da API, sem passar o parâmetro de busca
        $response = Http::withoutVerifying()->get($this->urlApi);

        // Se a API falhar, mostra a página de erro mas mantém o termo da busca na tela
        if ($response->failed()) {
            return view('automoveis.index', [
                'automoveis' => [],
                'message' => 'Erro ao buscar os dados na API. Código: ' . $response->status(),
                'busca' => $busca
            ]);
        }

        $data = $response->json();
        // Pega a lista completa de automóveis
        $todosAutomoveis = $data['data'] ?? $data ?? [];
        
        $automoveisFiltrados = [];

        // 2. Se o usuário digitou algo para buscar, o filtro acontece AQUI, no PHP
        if (!empty($busca) && !empty($todosAutomoveis)) {
            // Converte o termo de busca para minúsculas uma vez, para otimizar
            $termoBuscaLower = mb_strtolower($busca, 'UTF-8');

            foreach ($todosAutomoveis as $auto) {
                // Converte os campos do carro para minúsculas para a comparação não diferenciar maiúsculas/minúsculas
                $nomeLower = mb_strtolower($auto['nome'] ?? '', 'UTF-8');
                $marcaLower = mb_strtolower($auto['marca'] ?? '', 'UTF-8');
                $modeloLower = mb_strtolower($auto['modelo'] ?? '', 'UTF-8');

                // Verifica se o termo de busca aparece no nome, na marca ou no modelo
                if (
                    str_contains($nomeLower, $termoBuscaLower) ||
                    str_contains($marcaLower, $termoBuscaLower) ||
                    str_contains($modeloLower, $termoBuscaLower)
                ) {
                    // Se encontrou, adiciona o carro à lista de resultados filtrados
                    $automoveisFiltrados[] = $auto;
                }
            }
        } else {
            // Se não houve busca, a lista de resultados é a lista completa
            $automoveisFiltrados = $todosAutomoveis;
        }

        // 3. Envia para a view a lista já filtrada
        return view('automoveis.index', [
            'automoveis' => $automoveisFiltrados,
            'message' => '', // Limpa a mensagem se tudo correu bem
            'busca' => $busca // Devolve o termo da busca para o formulário
        ]);

    } catch (\Exception $e) {
        // Em caso de erro de conexão, também devolve o termo da busca
        return view('automoveis.index', [
            'automoveis' => [],
            'message' => 'Erro de conexão com a API: ' . $e->getMessage(),
            'busca' => $request->input('busca')
        ]);
    }
    }
    
    /**
     * Exibe o formulário de cadastro
     */
    public function create()
    {
        return view('automoveis.cadastrar');
    }

    /**
     * Envia os dados para a API e cadastra um automóvel
     */
    public function store(Request $request)
    {
    $dados = $request->only('nome', 'marca', 'modelo', 'ano', 'cor', 'descricao');

    $response = Http::withoutVerifying()
        ->asForm()
        ->post($this->urlApi, $dados);

    if ($response->successful() || $response->status() === 201) {
        return redirect()->route('automoveis.index')
            ->with('success', '✅ Automóvel cadastrado com sucesso!');
    } else {
        return back()->with('error', '❌ Falha ao cadastrar o automóvel!');
    } 
    }

    /**
     * Exibe o formulário de edição
     */
    public function edit($id)
    {
        // Busca um automóvel específico na API
    $response = Http::withoutVerifying()->get($this->urlApi . '/' . $id);

    if ($response->failed()) {
        return redirect()->route('automoveis.index')->with('error', 'Erro ao carregar automóvel para edição.');
    }

    $data = $response->json();

    // Pode vir em "data" ou direto no corpo, dependendo da API
    $automovel = $data['data'] ?? $data ?? null;

    if (!$automovel) {
        return redirect()->route('automoveis.index')->with('error', 'Automóvel não encontrado.');
    }

    return view('automoveis.editar', compact('automovel'));
    }

    /**
     * Atualiza os dados do automóvel
     */
    public function update(Request $request, $id)
    {
        $dados = $request->only('nome', 'marca', 'modelo', 'ano', 'cor', 'descricao');

    $response = Http::withoutVerifying()
        ->asForm()
        ->put($this->urlApi . '/' . $id, $dados);

    if ($response->successful()) {
        return redirect()->route('automoveis.index')
            ->with('success', '✅ Automóvel atualizado com sucesso!');
    } else {
        return back()->with('error', '❌ Falha ao atualizar o automóvel!');
    }
    }

    /**
     * Exclui um automóvel
     */
    public function destroy($id)
    {
        $response = Http::withoutVerifying()->delete($this->urlApi . '/' . $id);

    if ($response->successful()) {
        return redirect()->route('automoveis.index')
            ->with('success', '🗑️ Automóvel excluído com sucesso!');
    } else {
        return back()->with('error', '❌ Falha ao excluir o automóvel!');
    }
    }
}
