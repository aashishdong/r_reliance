<?php

namespace Modules\Authors\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Authors\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AuthorController extends Controller
{

    /**
     * @OA\Get(
     *     path="/authors",
     *     summary="Get list of authors",
     *     description="Returns paginated list of authors with optional filtering and search",
     *     tags={"Authors"},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search term to filter authors by name",
     *         required=false,
     *         @OA\Schema(type="string", example="John")
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number for pagination",
     *         required=false,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="current_page", type="integer", example=1),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="John Doe"),
     *                     @OA\Property(property="books_count", type="integer", example=5)
     *                 )
     *             ),
     *             @OA\Property(property="total", type="integer", example=100),
     *             @OA\Property(property="per_page", type="integer", example=12)
     *         )
     *     )
     * )
     *
     * Get paginated authors for frontend
     */
    public function index(Request $request): JsonResponse
    {
        $query = Author::withCount('books');

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $authors = $query->paginate(12);
        
        $authors->getCollection()->transform(function ($author) {
           return $author;
        });

        return response()->json($authors);
    }

    /**
     * @OA\Get(
     *     path="/authors/{slug}",
     *     summary="Get author details",
     *     description="Returns single author with their books",
     *     tags={"Authors"},
     *     @OA\Parameter(
     *         name="slug",
     *         in="path",
     *         description="Author slug",
     *         required=true,
     *         @OA\Schema(type="string", example="john-doe")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="books", type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="title", type="string", example="Book Title"),
     *                     @OA\Property(property="reviews_count", type="integer", example=10)
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Author not found"
     *     )
     * )
     *
     * Get single author details for frontend
     */
    public function show($slug): JsonResponse
    {
        $author = Author::with('books')->where('slug', $slug)->firstOrFail();
        $author['count_books'] = $author->books()->count();
    
        return response()->json($author);
    }
}
