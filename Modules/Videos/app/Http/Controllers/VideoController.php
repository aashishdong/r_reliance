<?php

namespace Modules\Videos\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\FileUploadTrait;
use Modules\Videos\Models\Video;
use Modules\Videos\Http\Requests\StoreVideoRequest;
use Modules\Videos\Http\Requests\UpdateVideoRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class VideoController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Video::select(['id', 'title', 'description', 'video_url', 'video_upload']);
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('actions', function ($row) {
                    return view('components.action-dropdown', [
                        'show' => route('videos.show', $row->id),
                        'edit' => route('videos.edit', $row->id),
                        'delete' => route('videos.destroy', $row->id),
                    ])->render();
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        $videos = Video::latest()->paginate(25);
        return view('videos::index', compact('videos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('videos::create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Video $video): View
    {
        return view('videos::create', compact('video'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVideoRequest $request): RedirectResponse
    {
        $video = new Video($request->validated());

        // Handle video upload
        if ($request->hasFile('video_upload')) {
            $videoPath = $this->uploadFile($request->file('video_upload'), 'videos');
            if (!$videoPath) {
                return redirect()->back()
                    ->withErrors(['video_upload' => 'Failed to upload video. Please try again.'])
                    ->withInput();
            }
            $video->video_upload = $videoPath;
        }

        $video->save();

        return redirect()->route('videos.index')->with('success', 'Video created successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVideoRequest $request, Video $video): RedirectResponse
    {
        $video->fill($request->validated());

        // Handle video upload
        if ($request->hasFile('video_upload')) {
            $videoPath = $this->uploadFile($request->file('video_upload'), 'videos', $video->video_upload);
            if (!$videoPath) {
                return redirect()->back()
                    ->withErrors(['video_upload' => 'Failed to upload video. Please try again.'])
                    ->withInput();
            }
            $video->video_upload = $videoPath;
        }

        $video->save();

        return redirect()->route('videos.index')->with('success', 'Video updated successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Video $video): View
    {
        return view('videos::show', compact('video'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Video $video)
    {
        // Delete associated video file
        if ($video->video_upload) {
            $this->deleteFile($video->video_upload);
        }

        $video->delete();
  return redirect()->route('videos.index')->with('success', 'Video created successfully!');
        // return response()->json([
        //     'success' => true,
        //     'message' => 'Video deleted successfully!'
        // ]);
    }

// Methods apiIndex and apiShow moved to Api\VideoController
}
