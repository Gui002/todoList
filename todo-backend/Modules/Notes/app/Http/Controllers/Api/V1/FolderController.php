<?php

namespace Modules\Notes\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Modules\Notes\Transformers\Api\V1\FolderResource;
use Modules\Notes\Http\Requests\Api\V1\StoreFolderRequest;
use Modules\Notes\Http\Requests\Api\V1\UpdateFolderRequest;
use Modules\Notes\Models\Folder;


class FolderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $folders = $request->user()->folders()
        ->withCount('notes')
        ->latest('upadated_at')
        ->paginate(15);

        return FolderResource::collection($folders);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFolderRequest $request)
    {
        $folder = $request->user()->folders()->create($request->validated());

        return (new FolderResource($folder))->response()->setStatusCode(201);
    }

    /**
     * Show the specified resource.
     */
    public function show(Folder $folder)
    {
        Gate::authorize('view', $folder);
        
        return new FolderResource($folder->loadCount('notes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFolderRequest $request, Folder $folder)
    {
        Gate::authorize('update', $folder);
        $folder->update($request->validated());

        return new FolderResource($folder);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Folder $folder)
    {
        Gate::authorize('delete', $folder);
        $folder->delete();

        return response()->noContent();
    }
}
