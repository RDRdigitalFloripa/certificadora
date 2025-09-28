<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Empresa extends Model
{
    use HasFactory;

    protected $fillable = [
        'cnpj',
        'razao_social',
        'nome_fantasia',
        'inscricao_estadual',
        'inscricao_municipal',
        'email',
        'telefone',
        'celular',
        'site',
        'cep',
        'logradouro',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'responsavel_nome',
        'responsavel_cpf',
        'responsavel_email',
        'responsavel_telefone',
        'responsavel_cargo',
        'status',
        'observacoes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relacionamentos
    public function alunos()
    {
        return $this->hasMany(Aluno::class);
    }

    // Accessors para formatação
    public function getCnpjFormatadoAttribute()
    {
        if (!$this->cnpj) return '';
        
        $cnpj = preg_replace('/\D/', '', $this->cnpj);
        
        if (strlen($cnpj) === 14) {
            return substr($cnpj, 0, 2) . '.' . 
                   substr($cnpj, 2, 3) . '.' . 
                   substr($cnpj, 5, 3) . '/' . 
                   substr($cnpj, 8, 4) . '-' . 
                   substr($cnpj, 12, 2);
        }
        
        return $this->cnpj;
    }

    public function getTelefoneFormatadoAttribute()
    {
        if (!$this->telefone) return '';
        
        $telefone = preg_replace('/\D/', '', $this->telefone);
        
        if (strlen($telefone) === 10) {
            return '(' . substr($telefone, 0, 2) . ') ' . 
                   substr($telefone, 2, 4) . '-' . 
                   substr($telefone, 6, 4);
        } elseif (strlen($telefone) === 11) {
            return '(' . substr($telefone, 0, 2) . ') ' . 
                   substr($telefone, 2, 5) . '-' . 
                   substr($telefone, 7, 4);
        }
        
        return $this->telefone;
    }

    public function getCelularFormatadoAttribute()
    {
        if (!$this->celular) return '';
        
        $celular = preg_replace('/\D/', '', $this->celular);
        
        if (strlen($celular) === 11) {
            return '(' . substr($celular, 0, 2) . ') ' . 
                   substr($celular, 2, 5) . '-' . 
                   substr($celular, 7, 4);
        } elseif (strlen($celular) === 10) {
            return '(' . substr($celular, 0, 2) . ') ' . 
                   substr($celular, 2, 4) . '-' . 
                   substr($celular, 6, 4);
        }
        
        return $this->celular;
    }

    public function getCepFormatadoAttribute()
    {
        if (!$this->cep) return '';
        
        $cep = preg_replace('/\D/', '', $this->cep);
        
        if (strlen($cep) === 8) {
            return substr($cep, 0, 5) . '-' . substr($cep, 5, 3);
        }
        
        return $this->cep;
    }

    public function getResponsavelCpfFormatadoAttribute()
    {
        if (!$this->responsavel_cpf) return '';
        
        $cpf = preg_replace('/\D/', '', $this->responsavel_cpf);
        
        if (strlen($cpf) === 11) {
            return substr($cpf, 0, 3) . '.' . 
                   substr($cpf, 3, 3) . '.' . 
                   substr($cpf, 6, 3) . '-' . 
                   substr($cpf, 9, 2);
        }
        
        return $this->responsavel_cpf;
    }

    public function getResponsavelTelefoneFormatadoAttribute()
    {
        if (!$this->responsavel_telefone) return '';
        
        $telefone = preg_replace('/\D/', '', $this->responsavel_telefone);
        
        if (strlen($telefone) === 10) {
            return '(' . substr($telefone, 0, 2) . ') ' . 
                   substr($telefone, 2, 4) . '-' . 
                   substr($telefone, 6, 4);
        } elseif (strlen($telefone) === 11) {
            return '(' . substr($telefone, 0, 2) . ') ' . 
                   substr($telefone, 2, 5) . '-' . 
                   substr($telefone, 7, 4);
        }
        
        return $this->responsavel_telefone;
    }

    public function getEnderecoCompletoAttribute()
    {
        $endereco = $this->logradouro . ', ' . $this->numero;
        
        if ($this->complemento) {
            $endereco .= ', ' . $this->complemento;
        }
        
        $endereco .= ' - ' . $this->bairro . ', ' . $this->cidade . '/' . $this->estado;
        
        return $endereco;
    }

    // Scopes
    public function scopeAtivas($query)
    {
        return $query->where('status', 'ativo');
    }

    public function scopeInativas($query)
    {
        return $query->where('status', 'inativo');
    }

    public function scopePendentes($query)
    {
        return $query->where('status', 'pendente');
    }

    public function scopeBuscar($query, $termo)
    {
        return $query->where(function ($q) use ($termo) {
            $q->where('razao_social', 'like', "%{$termo}%")
              ->orWhere('nome_fantasia', 'like', "%{$termo}%")
              ->orWhere('cnpj', 'like', "%{$termo}%")
              ->orWhere('email', 'like', "%{$termo}%")
              ->orWhere('responsavel_nome', 'like', "%{$termo}%");
        });
    }

    // Métodos auxiliares
    public function isAtiva()
    {
        return $this->status === 'ativo';
    }

    public function isInativa()
    {
        return $this->status === 'inativo';
    }

    public function isPendente()
    {
        return $this->status === 'pendente';
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'ativo' => 'bg-green-100 text-green-800',
            'inativo' => 'bg-red-100 text-red-800',
            'pendente' => 'bg-yellow-100 text-yellow-800',
        ];

        return $badges[$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    public function getStatusTextoAttribute()
    {
        $textos = [
            'ativo' => 'Ativo',
            'inativo' => 'Inativo',
            'pendente' => 'Pendente',
        ];

        return $textos[$this->status] ?? 'Indefinido';
    }
}
