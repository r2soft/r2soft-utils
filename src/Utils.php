<?php

if (!function_exists('debug')) {
    function debug($variavel, bool $stop = true): void
    {
        echo PHP_EOL . PHP_EOL;
        $debug = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1);
        $trace = array_shift($debug);
        $file = $trace['file'];
        $line = $trace['line'];
        echo sprintf('%s (line %s) -> %s', $file, $line, tempo_execucao());

        echo PHP_EOL;
        print_r($variavel);
        if ($stop) {
            exit;
        }
    }
}

function tempo_execucao(): string
{
    $inicio = $_SERVER['REQUEST_TIME_FLOAT'] ?? $_SERVER['REQUEST_TIME'];
    $fim = microtime(true);
    $total = $fim - $inicio;
    return 'Tempo de Execução: ' . number_format($total, 5) . ' ms';
}

