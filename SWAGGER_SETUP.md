# Swagger (OpenAPI) Setup Guide

This guide explains how to integrate and use Swagger (OpenAPI) in this Laravel project using the `darkaonline/l5-swagger` package.

---

## 1. Installation

Run the following command to install the package via Composer:

```bash
composer require "darkaonline/l5-swagger"
```

## 2. Publish Configuration & Assets

Publish the Swagger configuration file and view assets to your project:

```bash
php artisan vendor:publish --provider "L5Swagger\L5SwaggerServiceProvider"
```

This will create:
- `config/l5-swagger.php`: The main configuration file.
- `resources/views/vendor/l5-swagger`: Swagger UI templates.

## 3. Environment Configuration

Add these variables to your `.env` file to control Swagger behavior:

```env
L5_SWAGGER_GENERATE_ALWAYS=true
SWAGGER_VERSION=3.0
```

*Note: Setting `L5_SWAGGER_GENERATE_ALWAYS=true` is helpful during development as it re-generates the JSON documentation every time you visit the Swagger UI.*

## 4. Adding Annotations

Swagger works by reading PHP attributes (annotations) in your code.

### A. Global API Information
Add the base API info to your base controller at `app/Http/Controllers/Controller.php`. This provides the title and version for the documentation.

```php
/**
 * @OA\Info(
 *     title="Learn Laravel API",
 *     version="1.0.0",
 *     description="API documentation for the Learn Laravel project",
 *     @OA\Contact(
 *         email="admin@example.com"
 *     )
 * )
 * @OA\Server(
 *     url="/",
 *     description="API Server"
 * )
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
class Controller extends BaseController { ... }
```

### B. Documenting the Sign-In Endpoint
Add annotations above your `login` method in `AuthController.php`:

```php
/**
 * @OA\Post(
 *     path="/api/login",
 *     summary="Authenticate user and return token",
 *     tags={"Authentication"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email","password"},
 *             @OA\Property(property="email", type="string", format="email", example="user@example.com"),
 *             @OA\Property(property="password", type="string", format="password", example="password123")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Successful login",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Login successful"),
 *             @OA\Property(property="data", type="object",
 *                 @OA\Property(property="access_token", type="string"),
 *                 @OA\Property(property="token_type", type="string", example="Bearer")
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Invalid credentials"
 *     )
 * )
 */
public function login(LoginRequest $request) { ... }
```

## 5. Generate Documentation

Every time you add or update annotations, run:

```bash
php artisan l5-swagger:generate
```

## 6. Access the UI

Once the server is running (`php artisan serve`), you can view your documentation at:

**`http://localhost:8000/api/documentation`**

---

## Useful Commands
- **Generate:** `php artisan l5-swagger:generate`
- **Clear Cache:** `php artisan l5-swagger:clear-cache`
