<?php

namespace App\Helpers;

class CurrencyHelper
{
    /**
     * Formata valor para moeda brasileira (R$)
     * Exemplo: 1234.56 -> R$ 1.234,56
     */
    public static function format($value, $showSymbol = true)
    {
        if (!is_numeric($value)) {
            return $showSymbol ? 'R$ 0,00' : '0,00';
        }

        $formatted = number_format($value, 2, ',', '.');
        
        return $showSymbol ? 'R$ ' . $formatted : $formatted;
    }

    /**
     * Remove formatação da moeda e retorna valor numérico
     * Exemplo: R$ 1.234,56 -> 1234.56
     */
    public static function unformat($value)
    {
        // Remove R$, espaços e pontos (separadores de milhares)
        $value = str_replace(['R$', ' ', '.'], '', $value);
        
        // Substitui vírgula por ponto (separador decimal)
        $value = str_replace(',', '.', $value);
        
        return is_numeric($value) ? (float) $value : 0;
    }

    /**
     * Formata valor para input (sem símbolo R$)
     * Exemplo: 1234.56 -> 1.234,56
     */
    public static function formatForInput($value)
    {
        return self::format($value, false);
    }

    /**
     * Valida se o valor tem formato de moeda válido
     */
    public static function isValid($value)
    {
        // Remove formatação e verifica se é numérico
        $unformatted = self::unformat($value);
        return is_numeric($unformatted) && $unformatted >= 0;
    }

    /**
     * Converte centavos para reais
     * Exemplo: 12345 -> 123.45
     */
    public static function fromCents($cents)
    {
        return $cents / 100;
    }

    /**
     * Converte reais para centavos
     * Exemplo: 123.45 -> 12345
     */
    public static function toCents($value)
    {
        return (int) round($value * 100);
    }
}