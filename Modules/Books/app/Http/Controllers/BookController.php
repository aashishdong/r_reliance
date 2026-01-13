<?php

namespace Modules\Books\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Books\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class BookController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Book::select([
                'id',
                'title',
                'class',
                'subject',
                'price',
                'author_id',
                'publication_year',
                'cover_image',
                'isbn',
                'language',
                'total_pages'
            ]);

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('author_name', function ($row) {
                    // Manually fetch the author's name using author_id
                    $author = \Modules\Authors\Models\Author::find($row->author_id);
                    return $author ? $author->name : 'Unknown Author';
                })
                ->addColumn('actions', function ($row) {
                    return view('components.action-dropdown', [
                        'show' => route('books.show', $row->id),
                        'edit' => route('books.edit', $row->id),
                        'delete' => route('books.destroy', $row->id),
                    ])->render();
                })
                ->rawColumns(['actions', 'cover_image'])
                ->make(true);
        }
        
        // Build query for non-AJAX requests with filters
        $books = Book::query();

        if ($request->filled('search')) {
            $books->search($request->search);
        }

        if ($request->filled('class')) {
            $books->where('class', strtolower($request->class));
        }

        if ($request->filled('subject')) {
            $books->where('subject', 'like', '%' . strtolower($request->subject) . '%');
        }

        if ($request->filled('author_id')) {
            $books->where('author_id', $request->author_id);
        }

        $books = $books->latest()->get();
      
        return view('books::index', compact('books'));
    }


    public function create()
    {
        return view('books::create');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('books::edit', compact('book'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'class' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'curriculum_alignment' => 'nullable|string|max:255',
            'key_features' => 'nullable|string',
            'price' => 'required|numeric',
            'rating' => 'nullable|numeric|between:0,5',
            'pdf_file' => 'nullable|file|mimes:pdf|max:20480',
            'isbn' => 'string|unique:books',
            'publication_year' => 'required',
            'total_pages' => 'nullable|integer',
            'cover_image' => 'nullable',
            'cover_image.*' => 'image|max:2048',
            'author_id' => 'required',
            // SEO Fields
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
        ]);
       

        $validated['subject'] = isset($validated['subject']) ? strtolower($validated['subject']) : null;
        $validated['class'] = isset($validated['class']) ? strtolower($validated['class']) : null;
        $validated['language'] = isset($validated['language']) ? strtolower($validated['language']) : null;

        $book = new Book($validated);
        $book->slug = \Illuminate\Support\Str::slug($validated['title']);

        if ($request->hasFile('pdf_file')) {
            $pdf = $request->file('pdf_file');
            $pdfName = uniqid() . '.' . $pdf->getClientOriginalExtension();
            $destinationPath = public_path('storage/book_pdfs');
            if (!$pdf->move($destinationPath, $pdfName)) {
                return response()->json(['message' => 'Failed to move uploaded PDF.'], 422);
            }
            $book->pdf_file = asset('storage/book_pdfs/' . $pdfName);
        }

        if ($request->hasFile('cover_image')) {
            $imagePaths = [];
            $files = $request->file('cover_image');
            if (!is_array($files)) {
                $files = [$files];
            }
            foreach ($files as $image) {
                // Check if the image uploaded without errors
                if (!$image->isValid()) {
                    return response()->json(['message' => 'One or more image uploads failed.'], 422);
                }

                // Generate unique filename and move the file to the designated folder
                $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
                $destinationPath = public_path('storage/book_covers');
                if (!$image->move($destinationPath, $imageName)) {
                    return response()->json(['message' => 'Failed to move uploaded image.'], 422);
                }

                // Generate public URL for the stored image
                $imageUrl = asset('storage/book_covers/' . $imageName);
                $imagePaths[] = $imageUrl;
            }
            $book->cover_image = json_encode($imagePaths);
        }
        $book->save();

        return redirect()->route('books.index')->with('success', 'Book added successfully.');
    }


    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'class' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'curriculum_alignment' => 'nullable|string|max:255',
            'key_features' => 'nullable|string',
            'price' => 'required|numeric',
            'rating' => 'nullable|numeric|between:0,5',
            'pdf_file' => 'nullable|file|mimes:pdf|max:20480',
            'isbn' => 'required|string|unique:books,isbn,' . $book->id,
            'publication_year' => 'required',
            'language' => 'nullable|string|max:255',
            'total_pages' => 'nullable|integer',
            'cover_image' => 'nullable|image|max:2048',
            'existing_images' => 'nullable',
            'existing_pdf' => 'nullable',
            'author_id' => 'required',
            // SEO Fields
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
        ]);


        $book->fill($validated);
        $book->slug = \Illuminate\Support\Str::slug($validated['title']);

        if ($request->hasFile('pdf_file')) {
            // Delete old PDF if exists
            if ($book->pdf_file) {
                $filename = basename($book->pdf_file);
                $filePath = public_path('storage/book_pdfs/' . $filename);
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
            }

            $pdf = $request->file('pdf_file');
            $pdfName = uniqid() . '.' . $pdf->getClientOriginalExtension();
            $destinationPath = public_path('storage/book_pdfs');
            if (!$pdf->move($destinationPath, $pdfName)) {
                return response()->json(['message' => 'Failed to move uploaded PDF.'], 422);
            }
            $book->pdf_file = asset('storage/book_pdfs/' . $pdfName);
        } elseif ($request->filled('existing_pdf')) {
            // Do nothing, keep existing
        } else {
             // If existing_pdf is not sent/empty and no new file, implied removal if we want to support it, 
             // but usually forms send logic to keep it. Let's assume if not uploaded and not in existing, it might be removed?
             // For now, let's just update if new file is present. User didn't ask to delete PDFs.
        }

        // Handle cover images
        if ($request->hasFile('cover_image')) {

            if ($book->cover_image) {
                $rawCoverImage = $book->getOriginal('cover_image');
                $oldImages = json_decode($rawCoverImage, true) ?: [];
                foreach ($oldImages as $imageUrl) {
                    $filename = basename($imageUrl);
                    $filePath = public_path('storage/book_covers/' . $filename);
                    if (file_exists($filePath)) {
                        @unlink($filePath); // Delete the file
                    }
                }
            }
            $imagePaths = [];
            $files = $request->file('cover_image');
            if (!is_array($files)) {
                $files = [$files];
            }
            foreach ($files as $image) {
                if (!$image->isValid()) {
                    return response()->json(['message' => 'One or more image uploads failed.'], 422);
                }
                $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
                $destinationPath = public_path('storage/book_covers');
                if (!$image->move($destinationPath, $imageName)) {
                    return response()->json(['message' => 'Failed to move uploaded image.'], 422);
                }
                $imageUrl = asset('storage/book_covers/' . $imageName);
                $imagePaths[] = $imageUrl;
            }
            $book->cover_image = json_encode($imagePaths);
        } elseif ($request->filled('existing_images')) {
            // Decode the images stored in the database (old images)
            $oldImages = json_decode($book->cover_image, true) ?: [];
            // Decode the updated list from the request (images the user kept)
            $newImages = json_decode($request->input('existing_images'), true) ?: [];

            // Calculate which images have been removed by comparing arrays
            $imagesToRemove = array_diff($oldImages, $newImages);

            // Remove the physical files for images that were removed (if needed)
            foreach ($imagesToRemove as $imageUrl) {
                // Assuming the image URL follows the structure "https://your-domain/storage/book_covers/filename.jpg"
                $filename = basename($imageUrl);
                $filePath = public_path('storage/book_covers/' . $filename);
                if (file_exists($filePath)) {
                    @unlink($filePath); // suppress errors if any
                }
            }

            if (empty($newImages)) {
                $book->cover_image = null;
            } else {
                $book->cover_image = json_encode($newImages);
            }
        }

        $book->save();

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }


    public function show($id)
    {
        $book = Book::with('author')->findOrFail($id);
        return view('books::show', compact('book'));
    }

    public function destroy(Book $book)
    {
        $book->delete();
  return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
// Methods filter, apiIndex, and apiShow moved to Api\BookController
}
