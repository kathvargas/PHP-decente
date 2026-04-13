<?php

require __DIR__ . "/../Source/autoload.php";

use Source\Exporters\CsvExporter;
use Source\Exporters\JsonExporter;
use Source\Exporters\XmlExporter;

// Dados comuns para exportação
$headers = ['id', 'nome', 'email'];
$rows = [
    [1, 'Ana Souza',   'ana@email.com'],
    [2, 'Bruno Lima',  'bruno@email.com'],
    [3, 'Carla Dias',  'carla@email.com'],
];
$title = "Relatório de Usuários";

// 1. Instanciar cada exportador
$csvExporter = new CsvExporter($title, $headers, $rows);
$jsonExporter = new JsonExporter($title, $headers, $rows);
$xmlExporter = new XmlExporter($title, $headers, $rows);

echo "=== DEMONSTRAÇÃO DO MÉTODO show() ===\n\n";

// 2. Exibir informações de cada exportador (show)
echo $csvExporter->show() . "\n\n";
echo $jsonExporter->show() . "\n\n";
echo $xmlExporter->show() . "\n\n";

echo "=== DEMONSTRAÇÃO DO MÉTODO export() ===\n\n";

// 3. Exibir o conteúdo gerado por cada exportador
echo "----- CSV Exporter -----\n";
echo $csvExporter->export() . "\n\n";

echo "----- JSON Exporter -----\n";
echo $jsonExporter->export() . "\n\n";

echo "----- XML Exporter -----\n";
echo $xmlExporter->export() . "\n\n";

// 4. Tentativa de instanciar a classe abstrata DataExporter (gera erro fatal)
echo "=== TENTATIVA DE INSTANCIAR CLASSE ABSTRATA ===\n";
try {
    // Descomente a linha abaixo para ver o erro fatal:
    // $abstractExporter = new \Source\Exporters\DataExporter($title, $headers, $rows);
    echo "Linha comentada para evitar erro fatal.\n";
    echo "Se descomentada, o PHP geraria: Cannot instantiate abstract class DataExporter\n";
} catch (Error $e) {
    echo "Erro capturado: " . $e->getMessage() . "\n";
}