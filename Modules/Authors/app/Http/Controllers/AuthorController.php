<?php

namespace Modules\Authors\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\FileUploadTrait;
use Modules\Authors\Models\Author;
use Modules\Authors\Http\Requests\StoreAuthorRequest;
use Modules\Authors\Http\Requests\UpdateAuthorRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class AuthorController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Author::select(['id', 'name', 'contact', 'email', 'photo', 'linkedin_profile', 'bio']);
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('actions', function ($row) {
                    return view('components.action-dropdown', [
                        'show' => route('authors.show', $row->id),
                        'edit' => route('authors.edit', $row->id),
                        'delete' => route('authors.destroy', $row->id),
                    ])->render();
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        
        $authors = Author::latest()->paginate(25);
        return view('authors::index', compact('authors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('authors::create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Author $author): View
    {
        return view('authors::edit', compact('author'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAuthorRequest $request)
    {
        $author = new Author($request->validated());

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $this->uploadFile($request->file('photo'), 'author_photos');
            if (!$photoPath) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to upload photo. Please try again.'
                ], 422);
            }
            $author->photo = $photoPath;
        }

        $author->save();

        return redirect()->route('authors.index')->with('success', 'Author created successfully.');

        // return response()->json([
        //     'success' => true,
        //     'message' => 'Author created successfully!'
        // ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAuthorRequest $request, Author $author)
    {
        $author->fill($request->validated());

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $this->uploadFile($request->file('photo'), 'author_photos', $author->photo);
            if (!$photoPath) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to upload photo. Please try again.'
                ], 422);
            }
            $author->photo = $photoPath;
        } elseif (!$request->filled('existing_author_photo') && $author->photo) {
            // User removed the photo
            $this->deleteFile($author->photo);
            $author->photo = null;
        }

        $author->save();


          return redirect()->route('authors.index')->with('success', 'Author updated successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Author $author): View
    {
        $author->load('books');
        return view('authors::show', compact('author'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
    {
        // Delete associated photo
        if ($author->photo) {
            $this->deleteFile($author->photo);
        }

        $author->delete();
   return redirect()->route('authors.index')->with('success', 'Author deleted successfully.');    
        // return response()->json([
        //     'success' => true,
        //     'message' => 'Author deleted successfully!'
        // ]);
    }

    /**
     * Get authors data for dropdowns
     */
    public function getAuthors(): JsonResponse
    {
        $authors = Author::select('id', 'name', 'email')->get();
        return response()->json($authors);
    }

// Methods apiIndex and apiShow moved to Api\AuthorController
}

