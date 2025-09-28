<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Aluno extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'cpf',
        'rg',
        'data_nascimento',
        'sexo',
        'estado_civil',
        'email',
        'telefone',
        'celular',
        'cep',
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'matricula',
        'status',
        'data_matricula',
        'data_conclusao',
        'profissao',
        'empresa',
        'cargo',
        'observacoes',
        'ativo',
        'user_id'
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'data_matricula' => 'date',
        'data_conclusao' => 'date',
        'ativo' => 'boolean'
    ];

    // Relacionamentos
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Accessors
    public function getCpfFormatadoAttribute(): string
    {
        return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $this->cpf);
    }

    public function getTelefoneFormatadoAttribute(): string
    {
        if (!$this->telefone) return '';
        return preg_replace('/(\d{2})(\d{4,5})(\d{4})/', '($1) $2-$3', $this->telefone);
    }

    public function getCelularFormatadoAttribute(): string
    {
        return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $this->celular);
    }

    public function getCepFormatadoAttribute(): string
    {
        if (!$this->cep) return '';
        return preg_replace('/(\d{5})(\d{3})/', '$1-$2', $this->cep);
    }

    public function getIdadeAttribute(): int
    {
        return Carbon::parse($this->data_nascimento)->age;
    }

    public function getNomeCompletoAttribute(): string
    {
        return $this->nome;
    }

    // Scopes
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    public function scopePorStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeBuscar($query, $termo)
    {
        return $query->where(function ($q) use ($termo) {
            $q->where('nome', 'like', "%{$termo}%")
              ->orWhere('cpf', 'like', "%{$termo}%")
              ->orWhere('email', 'like', "%{$termo}%")
              ->orWhere('matricula', 'like', "%{$termo}%");
        });
    }

    // Métodos auxiliares
    public function gerarMatricula(): string
    {
        $ano = date('Y');
        $ultimo = static::whereYear('created_at', $ano)->count() + 1;
        return $ano . str_pad($ultimo, 4, '0', STR_PAD_LEFT);
    }

    public function isAtivo(): bool
    {
        return $this->ativo && $this->status === 'ativo';
    }

    public function podeSerEditado(): bool
    {
        return in_array($this->status, ['ativo', 'inativo', 'suspenso']);
    }
}
