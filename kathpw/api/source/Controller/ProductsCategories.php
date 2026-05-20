<?php

namespace Source\Controller;

use Source\Controller\Api;
use Source\Models\ProductCategory;

class ProductsCategories extends Api
{
    public function productsCategoryList(array $data): void
    {
        $model = new ProductCategory();
        $categories = $model->listAll();

        if ($categories === false) {
            $this->call(500, "error", "Erro interno ao buscar categorias", "internal_server_error")->back();
            return;
        }

        $this->call(200, "success", "Lista de Categorias de Produtos", "success")->back($categories);
    }
}