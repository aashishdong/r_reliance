<?php

namespace Modules\Blogs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\FileUploadTrait;
use Modules\Authors\Models\Author;
use Modules\Blogs\Models\Blog;
use Modules\Blogs\Http\Requests\StoreBlogRequest;
use Modules\Blogs\Http\Requests\UpdateBlogRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Blog::with('author:id,name')->select(['id', 'blog_name', 'description', 'image', 'writer_name', 'author_id']);
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('actions', function ($row) {
                    return view('components.action-dropdown', [
                        'show' => route('blogs.show', $row->id),
                        'edit' => route('blogs.edit', $row->id),
                        'delete' => route('blogs.destroy', $row->id),
                    ])->render();
                })
                ->editColumn('description', function ($row) {
                    return Str::words($row->description, 15, '...');
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        
        $blogs = Blog::with('author')->latest()->paginate(25);
        return view('blogs::index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('blogs::create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog): View
    {
        return view('blogs::edit', compact('blog'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlogRequest $request)
    {
        $blog = new Blog($request->validated());

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadFile($request->file('image'), 'posts_photos');
            if (!$imagePath) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to upload image. Please try again.'
                ], 422);
            }
            $blog->image = $imagePath;
        }

        $blog->save();


          return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
        // return response()->json([
        //     'success' => true,
        //     'message' => 'Blog created successfully!'
        // ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBlogRequest $request, Blog $blog)
    {
        $blog->fill($request->validated());

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadFile($request->file('image'), 'posts_photos', $blog->image);
            if (!$imagePath) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to upload image. Please try again.'
                ], 422);
            }
            $blog->image = $imagePath;
        }

        $blog->save();
  return redirect()->route('blogs.index')->with('success', 'Blog updated successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog): View
    {
        $blog->load('author');
        return view('blogs::show', compact('blog'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        // Delete associated image
        if ($blog->image) {
            $this->deleteFile($blog->image);
        }

        $blog->delete();

          return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
        return response()->json([
            'success' => true,
            'message' => 'Blog deleted successfully!'
        ]);
    }

    /**
     * Get authors data for dropdowns
     */
    public function getData(): JsonResponse
    {
        $authors = Author::select('id', 'name', 'email')->get();
        return response()->json($authors);
    }

// Methods apiIndex and apiShow moved to Api\BlogController
}
