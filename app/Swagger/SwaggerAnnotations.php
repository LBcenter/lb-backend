<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Info(version: "1.0.0", description: "API documentation", title: "Lubricentro API")]
#[OA\Server(url: "http://localhost:8000", description: "Local API Server")]
class SwaggerAnnotations
{
    #[OA\Get(path: "/api/ping", summary: "Ping endpoint", tags: ["System"])]
    #[OA\Response(response: 200, description: "Success")]
    public function ping()
    {
    }
}
