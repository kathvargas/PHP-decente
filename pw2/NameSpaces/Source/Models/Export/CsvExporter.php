<?php 
namespace Source\Models\Export;
  class CvsExporter extends DataExporter{
   
     protected function buildHeader(): string{
        return implode(',',$this->headers)."\n";
     }
     protected function buildRow(array $row): string{
    return implode(',',$row)."\n";
     }
     protected function buildFooter(): string{
        $total=count($this->rows);
        return "Total de registros:{$total}\n";
     }
     protected function getFileExtension(): string{
    return "csv";
     }
