<?php 
namespace Source\Models\Export;
  class JsonExporter extends DataExporter{
   
     protected function buildHeader(): string{
        return "{\n  \"titulo\": \"{$this->title}\",\n  \"dados\": [\n";
     }
     protected function buildRow(array $row): string{
    $assoc=array_combine($this->headers,$row);
    $json=json_encode($assoc,JSON_UNESCAPED_UNICODE);
        return "    {$json},\n";
     }
     protected function buildFooter(): string{
         $total = count($this->rows);
        return "  ],\n  \"total\": {$total}\n}";
     }
     protected function getFileExtension(): string{
    return "json";
     }
