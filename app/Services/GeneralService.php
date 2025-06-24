<?php
namespace App\Services;

class GeneralService
{
    function parseCondicion($condicion = 'condicion')
    {
        $operadores = [
            '!=', '>=', '<=', '=', '>', '<', 'like',
        ];

        if (!$condicion) {
            return null;
        }

        foreach ($operadores as $operador) {
            $partes = explode($operador, $condicion);
            if (count($partes) === 2) {
                $campo = trim($partes[0]);
                $valor = trim($partes[1], " '\"");
                return [
                    'campo' => $campo,
                    'operador' => $operador,
                    'valor' => $valor,
                ];
            }
        }

        return null;
    }
    function evaluarCondicion($condicion,$dato)
    {
        $campo = $condicion['campo'];
        $operador = $condicion['operador'];
        $valor = $condicion['valor'];
        $dato = strtolower($dato);
        $valor = strtolower($valor);
        switch ($operador) {
            case '=': return $dato == $valor;
            case '!=': return $dato != $valor;
            case '>': return $dato > $valor;
            case '<': return $dato < $valor;
            case '>=': return $dato >= $valor;
            case '<=': return $dato <= $valor;
            case 'like': return stripos($dato, str_replace('%', '', $valor)) !== false;
            default: return false;
        }
    }
}