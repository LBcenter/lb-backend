<?php

namespace App\Services;

use App\Repositories\Contracts\ProductRepositoryInterface;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Product;

class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository
    ) {}

    public function getAllProducts(): Collection
    {
        return $this->productRepository->all();
    }

    public function createProduct(array $data): Product
    {
        if ($data['sell_price'] <= $data['cost_price']) {
            throw new Exception("El precio de venta debe ser mayor al costo para generar margen.");
        }

        return $this->productRepository->create($data);
    }

    public function getProductById(int $id): Product
    {
        $product = $this->productRepository->find($id);

        if (!$product) {
            throw new Exception("El producto con ID $id no existe en el inventario.");
        }

        return $product;
    }

    public function updateProduct(int $id, array $data): Product
    {
        // Primero verificamos si existe
        $this->getProductById($id);

        // Validamos lógica de negocio de precios si vienen en el update
        if (isset($data['sell_price']) && isset($data['cost_price'])) {
            if ($data['sell_price'] <= $data['cost_price']) {
                throw new Exception("El precio de venta actualizado debe ser mayor al costo.");
            }
        }

        $this->productRepository->update($id, $data);
        
        return $this->productRepository->find($id);
    }

    public function deleteProduct(int $id): bool
    {
        $product = $this->getProductById($id);

        // Aquí podrías añadir lógica: "No eliminar si hay órdenes de servicio vinculadas"
        
        return $this->productRepository->delete($id);
    }
}