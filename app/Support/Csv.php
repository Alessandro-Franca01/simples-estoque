<?php

namespace App\Support;

use Symfony\Component\HttpFoundation\StreamedResponse;

class Csv
{
    /** CSV com ";" e BOM UTF-8, para abrir direto no Excel em português. */
    public static function download(string $arquivo, array $cabecalho, iterable $linhas): StreamedResponse
    {
        return response()->streamDownload(function () use ($cabecalho, $linhas) {
            $saida = fopen('php://output', 'w');
            fwrite($saida, "\xEF\xBB\xBF");
            fputcsv($saida, $cabecalho, ';', '"', '');

            foreach ($linhas as $linha) {
                fputcsv($saida, array_map(self::proteger(...), $linha), ';', '"', '');
            }

            fclose($saida);
        }, $arquivo, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Evita que o Excel interprete textos digitados como fórmulas. */
    private static function proteger(mixed $valor): mixed
    {
        if (is_string($valor) && preg_match('/^[=+\-@\t\r]/', $valor) && ! preg_match('/^[+\-]?\d+([.,]\d+)?$/', $valor)) {
            return "'".$valor;
        }

        return $valor;
    }
}
