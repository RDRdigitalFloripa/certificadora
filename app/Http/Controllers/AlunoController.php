<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AlunoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Aluno::query();

        // Filtros
        if ($request->filled('busca')) {
            $query->buscar($request->busca);
        }

        if ($request->filled('status')) {
            $query->porStatus($request->status);
        }

        if ($request->filled('ativo')) {
            $query->where('ativo', $request->ativo);
        }

        // Ordenação
        $query->orderBy($request->get('sort', 'nome'), $request->get('direction', 'asc'));

        $alunos = $query->paginate(15)->withQueryString();

        return view('alunos.index', compact('alunos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('alunos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'cpf' => 'required|string|max:14|unique:alunos,cpf',
            'rg' => 'nullable|string|max:20',
            'data_nascimento' => 'required|date|before:today',
            'sexo' => 'nullable|in:M,F,O',
            'estado_civil' => 'nullable|in:solteiro,casado,divorciado,viuvo,uniao_estavel',
            'email' => 'required|email|unique:alunos,email',
            'telefone' => 'nullable|string|max:15',
            'celular' => 'required|string|max:15',
            'cep' => 'nullable|string|size:8',
            'endereco' => 'nullable|string|max:255',
            'numero' => 'nullable|string|max:10',
            'complemento' => 'nullable|string|max:255',
            'bairro' => 'nullable|string|max:255',
            'cidade' => 'nullable|string|max:255',
            'estado' => 'nullable|string|size:2',
            'profissao' => 'nullable|string|max:255',
            'empresa' => 'nullable|string|max:255',
            'cargo' => 'nullable|string|max:255',
            'observacoes' => 'nullable|string'
        ]);

        DB::transaction(function () use ($validated) {
            // Limpar máscaras antes de salvar
            $validated['cpf'] = preg_replace('/\D/', '', $validated['cpf']);
            if (isset($validated['cep'])) {
                $validated['cep'] = preg_replace('/\D/', '', $validated['cep']);
            }
            
            // Gerar matrícula
            $ano = date('Y');
            $ultimo = Aluno::whereYear('created_at', $ano)->count() + 1;
            $validated['matricula'] = $ano . str_pad($ultimo, 4, '0', STR_PAD_LEFT);
            $validated['data_matricula'] = now();

            Aluno::create($validated);
        });

        return redirect()->route('alunos.index')
            ->with('success', 'Aluno cadastrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Aluno $aluno)
    {
        return view('alunos.show', compact('aluno'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Aluno $aluno)
    {
        if (!$aluno->podeSerEditado()) {
            return redirect()->route('alunos.show', $aluno)
                ->with('error', 'Este aluno não pode ser editado devido ao seu status atual.');
        }

        return view('alunos.edit', compact('aluno'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Aluno $aluno)
    {
        if (!$aluno->podeSerEditado()) {
            return redirect()->route('alunos.show', $aluno)
                ->with('error', 'Este aluno não pode ser editado devido ao seu status atual.');
        }

        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'cpf' => ['required', 'string', 'max:14', Rule::unique('alunos')->ignore($aluno->id)],
            'rg' => 'nullable|string|max:20',
            'data_nascimento' => 'required|date|before:today',
            'sexo' => 'nullable|in:M,F,O',
            'estado_civil' => 'nullable|in:solteiro,casado,divorciado,viuvo,uniao_estavel',
            'email' => ['required', 'email', Rule::unique('alunos')->ignore($aluno->id)],
            'telefone' => 'nullable|string|max:15',
            'celular' => 'required|string|max:15',
            'cep' => 'nullable|string|size:8',
            'endereco' => 'nullable|string|max:255',
            'numero' => 'nullable|string|max:10',
            'complemento' => 'nullable|string|max:255',
            'bairro' => 'nullable|string|max:255',
            'cidade' => 'nullable|string|max:255',
            'estado' => 'nullable|string|size:2',
            'status' => 'required|in:ativo,inativo,suspenso,formado,desistente',
            'profissao' => 'nullable|string|max:255',
            'empresa' => 'nullable|string|max:255',
            'cargo' => 'nullable|string|max:255',
            'observacoes' => 'nullable|string',
            'ativo' => 'boolean'
        ]);

        DB::transaction(function () use ($validated, $aluno) {
            // Limpar máscaras antes de salvar
            $validated['cpf'] = preg_replace('/\D/', '', $validated['cpf']);
            if (isset($validated['cep'])) {
                $validated['cep'] = preg_replace('/\D/', '', $validated['cep']);
            }
            
            $aluno->update($validated);
        });

        return redirect()->route('alunos.show', $aluno)
            ->with('success', 'Aluno atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Aluno $aluno)
    {
        if ($aluno->status === 'formado') {
            return redirect()->route('alunos.index')
                ->with('error', 'Não é possível excluir um aluno formado.');
        }

        $aluno->delete();

        return redirect()->route('alunos.index')
            ->with('success', 'Aluno excluído com sucesso!');
    }

    /**
     * Ativar/Desativar aluno
     */
    public function toggleStatus(Aluno $aluno)
    {
        $aluno->update(['ativo' => !$aluno->ativo]);

        $status = $aluno->ativo ? 'ativado' : 'desativado';
        
        return redirect()->back()
            ->with('success', "Aluno {$status} com sucesso!");
    }
}
