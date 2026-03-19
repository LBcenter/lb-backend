<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Http\Requests\ProductRequest; // Nomenclatura simplificada
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Exception;

class ProductController extends Controller
{
    /**
     * Inyección de dependencias por constructor.
     * Como en Spring Boot @Autowired, Laravel resuelve el Service automáticamente.
     */
    public function __construct(
        private readonly ProductService $productService
    ) {}

    /**
     * Listar todos los insumos del lubricentro.
     * GET /api/products
     */
    public function index(): JsonResponse
    {
        try {
            $products = $this->productService->getAllProducts();
            
            return $this->successResponse(
                $products, 
                'Inventario consultado con éxito'
            );
        } catch (Exception $e) {
            return $this->errorResponse(
                'Error al obtener el listado de productos', 
                Response::HTTP_INTERNAL_SERVER_ERROR, 
                $e->getMessage()
            );
        }
    }

    /**
     * Registrar un nuevo producto (Aceite, Filtro, etc.)
     * POST /api/products
     */
    public function store(ProductRequest $request): JsonResponse
    {
        try {
            // $request->validated() contiene solo los datos que pasaron las reglas del ProductRequest
            $product = $this->productService->createProduct($request->validated());

            return $this->successResponse(
                $product, 
                'Producto registrado exitosamente en el stock', 
                Response::HTTP_CREATED
            );
        } catch (Exception $e) {
            return $this->errorResponse(
                'No se pudo procesar el registro del producto', 
                Response::HTTP_BAD_REQUEST, 
                $e->getMessage()
            );
        }
    }

    /**
     * Mostrar detalle de un producto específico.
     * GET /api/products/{id}
     */
    public function show(int $id): JsonResponse
    {
        try {
            // El Service usará el Repository para buscar por ID
            $product = $this->productService->getProductById($id);
            
            return $this->successResponse($product, 'Detalle del producto obtenido');
        } catch (Exception $e) {
            return $this->errorResponse(
                'Producto no encontrado', 
                Response::HTTP_NOT_FOUND, 
                $e->getMessage()
            );
        }
    }

    /**
     * Actualizar stock o información de un producto.
     * PUT /api/products/{id}
     */
    public function update(ProductRequest $request, int $id): JsonResponse
    {
        try {
            $product = $this->productService->updateProduct($id, $request->validated());
            
            return $this->successResponse($product, 'Producto actualizado correctamente');
        } catch (Exception $e) {
            return $this->errorResponse(
                'Error al actualizar el producto', 
                Response::HTTP_BAD_REQUEST, 
                $e->getMessage()
            );
        }
    }

    /**
     * Eliminar un producto del sistema.
     * DELETE /api/products/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->productService->deleteProduct($id);
            
            return $this->successResponse(null, 'Producto eliminado del inventario');
        } catch (Exception $e) {
            return $this->errorResponse(
                'No se pudo eliminar el producto', 
                Response::HTTP_CONFLICT, 
                $e->getMessage()
            );
        }
    }
}