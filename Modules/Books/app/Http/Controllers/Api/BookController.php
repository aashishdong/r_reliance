<?php

namespace Modules\Books\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Books\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BookController extends Controller
{
    /**
     * @OA\Get(
     *     path="/books",
     *     summary="Get list of books",
     *     description="Returns paginated list of books with optional filtering",
     *     tags={"Books"},
     *     @OA\Parameter(
     *         name="class",
     *         in="query",
     *         description="Filter by class/grade (e.g., '1', '2', 'All')",
     *         required=false,
     *         @OA\Schema(type="string", example="1")
     *     ),
     *     @OA\Parameter(
     *         name="subject",
     *         in="query",
     *         description="Filter by subject (e.g., 'math', 'science', 'All')",
     *         required=false,
     *         @OA\Schema(type="string", example="math")
     *     ),
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search by title or author name",
     *         required=false,
     *         @OA\Schema(type="string", example="mathematics")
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
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="title", type="string", example="Mathematics Grade 10"),
     *                     @OA\Property(property="author", type="string", example="John Doe"),
     *                     @OA\Property(property="price", type="string", example="$25.00"),
     *                     @OA\Property(property="cover", type="string", example="https://example.com/cover.jpg")
     *                 )
     *             ),
     *             @OA\Property(property="current_page", type="integer", example=1),
     *             @OA\Property(property="last_page", type="integer", example=5),
     *             @OA\Property(property="total", type="integer", example=50),
     *             @OA\Property(property="per_page", type="integer", example=12)
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = Book::with('author:id,name,email,bio,photo');

        // Filter by class
        if ($request->has('class') && $request->class !== 'All') {
            $query->where('class', 'like', '%' . $request->class . '%');
        }

        // Filter by subject
        if ($request->has('subject') && $request->subject !== 'All') {
            $query->where('subject', 'like', '%' . $request->subject . '%');
        }

        // Search by title or author
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('author', function($authorQuery) use ($searchTerm) {
                      $authorQuery->where('name', 'like', '%' . $searchTerm . '%');
                  });
            });
        }

        // Use pagination instead of get() for performance
        $books = $query->paginate(12);

        // Transform the collection within pagination
        $books->getCollection()->transform(function ($book) {
            return $book;
        });

        return response()->json($books);
    }

    /**
     * @OA\Get(
     *     path="/books/{slug}",
     *     summary="Get book details",
     *     description="Returns detailed information about a specific book",
     *     tags={"Books"},
     *     @OA\Parameter(
     *         name="slug",
     *         in="path",
     *         description="Book slug",
     *         required=true,
     *         @OA\Schema(type="string", example="mathematics-grade-10")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="title", type="string", example="Mathematics Grade 10"),
     *             @OA\Property(property="author", type="string", example="John Doe"),
     *             @OA\Property(property="description", type="string"),
     *             @OA\Property(property="price", type="string", example="$25.00"),
     *             @OA\Property(property="isbn", type="string"),
     *             @OA\Property(property="cover_images", type="array", @OA\Items(type="string"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Book not found"
     *     )
     * )
     */
    public function show($slug): JsonResponse
    {
        $book = Book::with('author:id,name,email,bio,photo')->where('slug', $slug)->firstOrFail();

        $coverImages = $book->cover_image ? json_decode($book->cover_image, true) : [];
        if (!is_array($coverImages)) {
            $coverImages = [$book->cover_image];
        }

        return response()->json( $book->setAttribute('cover_images', $coverImages) );
    }

    public function filter(Request $request): JsonResponse
    {
        $query = Book::query();

        if ($request->has('class')) {
            $query->where('class', $request->class);
        }

        if ($request->has('subject')) {
            $query->where('subject', $request->subject);
        }

        $books = $query->get();

        return response()->json($books);
    }
}
