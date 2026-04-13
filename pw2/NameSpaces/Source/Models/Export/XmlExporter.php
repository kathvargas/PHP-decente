<?php 
namespace Source\Models\Export;
  class XmlExporter extends DataExporter{
   
     protected function buildHeader(): string{
       return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n" .
               "<relatorio titulo=\"{$this->title}\">\n";
     }
     protected function buildRow(array $row): string{
    $xml = "  <registro>\n";
        
        // Combina cabeçalhos com valores para gerar cada tag filha
        $record = array_combine($this->headers, $row);
        foreach ($record as $key => $value) {
            $xml .= "    <{$key}>{$value}</{$key}>\n";
        }
        
        $xml .= "  </registro>\n";
        return $xml;
     }
     protected function buildFooter(): string{
        return "</relatorio>";
     }
     protected function getFileExtension(): string{
    return "xml";
     }