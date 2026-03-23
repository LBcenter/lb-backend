<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Http\Requests\ProductRequest; // Nomenclatura simplificada
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Exception;
use OpenApi\Attributes as OA;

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
    #[OA\Get(
        path: '/api/products',
        summary: 'Obtener todos los productos',
        tags: ['Products'],
        description: 'Retorna una lista de todos los productos en el inventario',
        responses: [
            new OA\Response(response: 200, description: 'Inventario consultado con éxito'),
            new OA\Response(response: 500, description: 'Error interno del servidor')
        ]
    )]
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
    #[OA\Post(
        path: '/api/products',
        summary: 'Registrar un nuevo producto',
        tags: ['Products'],
        description: 'Registra un nuevo insumo en el inventario',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'brand', 'sku', 'cost_price', 'sell_price', 'stock', 'min_stock'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Aceite Motor 5W-30'),
                    new OA\Property(property: 'brand', type: 'string', example: 'Castrol'),
                    new OA\Property(property: 'sku', type: 'string', example: 'CAS-5W30-1L'),
                    new OA\Property(property: 'cost_price', type: 'number', format: 'float', example: 10.50),
                    new OA\Property(property: 'sell_price', type: 'number', format: 'float', example: 15.00),
                    new OA\Property(property: 'stock', type: 'integer', example: 50),
                    new OA\Property(property: 'min_stock', type: 'integer', example: 10)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Producto registrado exitosamente en el stock'),
            new OA\Response(response: 400, description: 'No se pudo procesar el registro del producto')
        ]
    )]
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
    #[OA\Get(
        path: '/api/products/{id}',
        summary: 'Obtener detalle de un producto',
        tags: ['Products'],
        description: 'Retorna la información detallada de un producto específico por su ID',
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'ID del producto',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detalle del producto obtenido'),
            new OA\Response(response: 404, description: 'Producto no encontrado')
        ]
    )]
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
    #[OA\Put(
        path: '/api/products/{id}',
        summary: 'Actualizar un producto',
        tags: ['Products'],
        description: 'Actualiza la información o el stock de un producto existente',
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'ID del producto a actualizar',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'brand', 'sku', 'cost_price', 'sell_price', 'stock', 'min_stock'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Aceite Motor 5W-30 (Actualizado)'),
                    new OA\Property(property: 'brand', type: 'string', example: 'Castrol'),
                    new OA\Property(property: 'sku', type: 'string', example: 'CAS-5W30-1L'),
                    new OA\Property(property: 'cost_price', type: 'number', format: 'float', example: 12.00),
                    new OA\Property(property: 'sell_price', type: 'number', format: 'float', example: 18.00),
                    new OA\Property(property: 'stock', type: 'integer', example: 45),
                    new OA\Property(property: 'min_stock', type: 'integer', example: 10)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Producto actualizado correctamente'),
            new OA\Response(response: 400, description: 'Error al actualizar el producto'),
            new OA\Response(response: 404, description: 'Producto no encontrado')
        ]
    )]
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
    #[OA\Delete(
        path: '/api/products/{id}',
        summary: 'Eliminar un producto',
        tags: ['Products'],
        description: 'Elimina un producto del inventario',
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'ID del producto a eliminar',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Producto eliminado del inventario'),
            new OA\Response(response: 409, description: 'No se pudo eliminar el producto')
        ]
    )]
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