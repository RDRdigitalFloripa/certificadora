<?php

namespace App\Helpers;

class CpfHelper
{
    /**
     * Formata CPF para exibição com pontos e traço
     * Exemplo: 02090084901 -> 020.900.849-01
     */
    public static function format($cpf)
    {
        // Remove qualquer formatação existente
        $cpf = preg_replace('/[^0-9]/', '', $cpf);
        
        // Verifica se tem 11 dígitos
        if (strlen($cpf) !== 11) {
            return $cpf;
        }
        
        // Aplica a máscara
        return substr($cpf, 0, 3) . '.' . 
               substr($cpf, 3, 3) . '.' . 
               substr($cpf, 6, 3) . '-' . 
               substr($cpf, 9, 2);
    }
    
    /**
     * Remove formatação do CPF (apenas números)
     * Exemplo: 020.900.849-01 -> 02090084901
     */
    public static function unformat($cpf)
    {
        return preg_replace('/[^0-9]/', '', $cpf);
    }
    
    /**
     * Valida se o CPF tem formato válido (11 dígitos)
     */
    public static function isValid($cpf)
    {
        $cpf = self::unformat($cpf);
        return strlen($cpf) === 11 && is_numeric($cpf);
    }
}