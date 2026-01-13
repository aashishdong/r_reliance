<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Reliance Publication House API",
 *     version="1.0.0",
 *     description="API documentation for Reliance Publication House backend system. This API provides endpoints for books, authors, blogs, videos, distributors, and homepage content management.",
 *     @OA\Contact(
 *         email="admin@reliancepublication.com",
 *         name="API Support"
 *     ),
 *     @OA\License(
 *         name="MIT",
 *         url="https://opensource.org/licenses/MIT"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="/api/v1",
 *     description="API V1 Server"
 * )
 * 
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Enter your bearer token in the format: Bearer {token}"
 * )
 * 
 * @OA\Tag(
 *     name="Books",
 *     description="Operations related to books"
 * )
 * 
 * @OA\Tag(
 *     name="Authors",
 *     description="Operations related to authors"
 * )
 * 
 * @OA\Tag(
 *     name="Blogs",
 *     description="Operations related to blog posts"
 * )
 * 
 * @OA\Tag(
 *     name="Videos",
 *     description="Operations related to videos"
 * )
 * 
 * @OA\Tag(
 *     name="Distributors",
 *     description="Operations related to distributors"
 * )
 * 
 * @OA\Tag(
 *     name="Homepage",
 *     description="Homepage content management"
 * )
 */
class ApiController extends Controller
{
    //
}
