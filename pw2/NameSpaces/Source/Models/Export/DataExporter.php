<?php 
namespace Source\Models\Export;
 abstract class DataExporter{
   // Atributos
   protected string $title;
   protected array $headers;
   protected array $rows;

    public function __construct(string $title,array $headers,array $rows)
    {
        $this->title=$title;
        $this->headers=$headres;
        $this->rows=$rows;
    }
    //
    public function getTitle(): string
    {
        return $this->title;
    }
    public function setTitle(string $title):void{
        $this->title=$title;
    }
    public function getHeaders(): array
    {
        return $this->headers;
    }
    public function setHeaders(array $headers):void{
        $this->headers=$headers;
    }
    public function getRows(): array
    {
        return $this->rows;
    }
    public function setRows(array $rows):void{
        $this->rows=$rows;
    }
    
    abstract protected function buildHeader(): string;
    abstract protected function buildRow(array $row): string;
    abstract protected function buildFooter(): string;
    abstract protected function getFileExtension(): string;

    function export(): string{
    $content=$this->buildHeader();

    foreach($this->rows as $row){
        $content.=$this->buildRow($row);
    }
    $content.=$this->buildFooter();

    return $content;
    }


    function show(): string{
        $className=get_class($this);
        $extension=$this->getFileExtension();

        return "Exportador: {$className}\n".
        "Title: {$this->getTitle()}\n".
        "Formato:".strtoupper($extension)."(.{$extension})\n".
        "Colunas: ".implode(',',$this->headers).\n".
        "Total de linhas:".count ($this->rows);
    }