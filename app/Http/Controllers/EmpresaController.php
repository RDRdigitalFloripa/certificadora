<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EmpresaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Empresa::query();

        // Filtro por status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Busca por termo
        if ($request->filled('busca')) {
            $query->buscar($request->busca);
        }

        // Ordenação
        $orderBy = $request->get('order_by', 'created_at');
        $orderDirection = $request->get('order_direction', 'desc');
        
        $allowedOrderBy = ['razao_social', 'cnpj', 'email', 'status', 'created_at'];
        if (in_array($orderBy, $allowedOrderBy)) {
            $query->orderBy($orderBy, $orderDirection);
        }

        $empresas = $query->paginate(15)->withQueryString();

        return view('empresas.index', compact('empresas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('empresas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Dados da empresa
            'cnpj' => 'required|string|max:18|unique:empresas,cnpj',
            'razao_social' => 'required|string|max:255',
            'nome_fantasia' => 'nullable|string|max:255',
            'inscricao_estadual' => 'nullable|string|max:20',
            'inscricao_municipal' => 'nullable|string|max:20',
            
            // Dados de contato
            'email' => 'required|email|max:255|unique:empresas,email',
            'telefone' => 'nullable|string|max:15',
            'celular' => 'nullable|string|max:15',
            'site' => 'nullable|url|max:255',
            
            // Endereço
            'cep' => 'required|string|max:9',
            'logradouro' => 'required|string|max:255',
            'numero' => 'required|string|max:10',
            'complemento' => 'nullable|string|max:100',
            'bairro' => 'required|string|max:100',
            'cidade' => 'required|string|max:100',
            'estado' => 'required|string|size:2',
            
            // Dados do responsável
            'responsavel_nome' => 'required|string|max:255',
            'responsavel_cpf' => 'required|string|max:14',
            'responsavel_email' => 'required|email|max:255',
            'responsavel_telefone' => 'required|string|max:15',
            'responsavel_cargo' => 'nullable|string|max:100',
            
            // Status e observações
            'status' => 'required|in:ativo,inativo,pendente',
            'observacoes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Remove máscaras dos campos
            $validated['cnpj'] = preg_replace('/\D/', '', $validated['cnpj']);
            $validated['cep'] = preg_replace('/\D/', '', $validated['cep']);
            $validated['responsavel_cpf'] = preg_replace('/\D/', '', $validated['responsavel_cpf']);
            
            if (isset($validated['telefone'])) {
                $validated['telefone'] = preg_replace('/\D/', '', $validated['telefone']);
            }
            
            if (isset($validated['celular'])) {
                $validated['celular'] = preg_replace('/\D/', '', $validated['celular']);
            }
            
            if (isset($validated['responsavel_telefone'])) {
                $validated['responsavel_telefone'] = preg_replace('/\D/', '', $validated['responsavel_telefone']);
            }

            $empresa = Empresa::create($validated);

            DB::commit();

            return redirect()->route('empresas.show', $empresa)
                           ->with('success', 'Empresa cadastrada com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->withInput()
                        ->with('error', 'Erro ao cadastrar empresa: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Empresa $empresa)
    {
        return view('empresas.show', compact('empresa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empresa $empresa)
    {
        return view('empresas.edit', compact('empresa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Empresa $empresa)
    {
        $validated = $request->validate([
            // Dados da empresa
            'cnpj' => ['required', 'string', 'max:18', Rule::unique('empresas')->ignore($empresa->id)],
            'razao_social' => 'required|string|max:255',
            'nome_fantasia' => 'nullable|string|max:255',
            'inscricao_estadual' => 'nullable|string|max:20',
            'inscricao_municipal' => 'nullable|string|max:20',
            
            // Dados de contato
            'email' => ['required', 'email', 'max:255', Rule::unique('empresas')->ignore($empresa->id)],
            'telefone' => 'nullable|string|max:15',
            'celular' => 'nullable|string|max:15',
            'site' => 'nullable|url|max:255',
            
            // Endereço
            'cep' => 'required|string|max:9',
            'logradouro' => 'required|string|max:255',
            'numero' => 'required|string|max:10',
            'complemento' => 'nullable|string|max:100',
            'bairro' => 'required|string|max:100',
            'cidade' => 'required|string|max:100',
            'estado' => 'required|string|size:2',
            
            // Dados do responsável
            'responsavel_nome' => 'required|string|max:255',
            'responsavel_cpf' => 'required|string|max:14',
            'responsavel_email' => 'required|email|max:255',
            'responsavel_telefone' => 'required|string|max:15',
            'responsavel_cargo' => 'nullable|string|max:100',
            
            // Status e observações
            'status' => 'required|in:ativo,inativo,pendente',
            'observacoes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Remove máscaras dos campos
            $validated['cnpj'] = preg_replace('/\D/', '', $validated['cnpj']);
            $validated['cep'] = preg_replace('/\D/', '', $validated['cep']);
            $validated['responsavel_cpf'] = preg_replace('/\D/', '', $validated['responsavel_cpf']);
            
            if (isset($validated['telefone'])) {
                $validated['telefone'] = preg_replace('/\D/', '', $validated['telefone']);
            }
            
            if (isset($validated['celular'])) {
                $validated['celular'] = preg_replace('/\D/', '', $validated['celular']);
            }
            
            if (isset($validated['responsavel_telefone'])) {
                $validated['responsavel_telefone'] = preg_replace('/\D/', '', $validated['responsavel_telefone']);
            }

            $empresa->update($validated);

            DB::commit();

            return redirect()->route('empresas.show', $empresa)
                           ->with('success', 'Empresa atualizada com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->withInput()
                        ->with('error', 'Erro ao atualizar empresa: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empresa $empresa)
    {
        try {
            DB::beginTransaction();

            // Verifica se a empresa possui alunos vinculados
            if ($empresa->alunos()->count() > 0) {
                return back()->with('error', 'Não é possível excluir uma empresa que possui alunos vinculados.');
            }

            $empresa->delete();

            DB::commit();

            return redirect()->route('empresas.index')
                           ->with('success', 'Empresa excluída com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'Erro ao excluir empresa: ' . $e->getMessage());
        }
    }

    /**
     * Toggle empresa status
     */
    public function toggleStatus(Empresa $empresa)
    {
        try {
            $novoStatus = $empresa->status === 'ativo' ? 'inativo' : 'ativo';
            
            $empresa->update(['status' => $novoStatus]);

            $statusTexto = $novoStatus === 'ativo' ? 'ativada' : 'inativada';

            return back()->with('success', "Empresa {$statusTexto} com sucesso!");

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao alterar status da empresa: ' . $e->getMessage());
        }
    }
}
