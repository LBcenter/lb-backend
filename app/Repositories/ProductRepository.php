<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Eloquent\ProductRepositoryInterface;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    // Aquí podrías añadir métodos específicos de productos luego,
    // como buscar por SKU o filtrar por bajo stock.
}