<?php

namespace Modules\Notes\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Modules\Notes\Http\Requests\Api\V1\StoreTagRequest;
use Modules\Notes\Http\Requests\Api\V1\UpdateTagRequest;
use Modules\Notes\Models\Tag;
use Modules\Notes\Transformers\Api\V1\TagResource;

class TagController extends Controller
{
    public function index(Request $request)
    {
        return TagResource::collection(
            $request->user()->tags()->withCount('notes')->orderBy('name')->get()
        );
    }

    public function store(StoreTagRequest $request)
    {
        $tag = $request->user()->tags()->create($request->validated());

        return (new TagResource($tag))->response()->setStatusCode(201);
    }

    public function show(Tag $tag)
    {
        Gate::authorize('view', $tag);

        return new TagResource($tag->loadCount('notes'));
    }

    public function update(UpdateTagRequest $request, Tag $tag)
    {
        Gate::authorize('update', $tag);
        $tag->update($request->validated());

        return new TagResource($tag);
    }

    public function destroy(Tag $tag)
    {
        Gate::authorize('delete', $tag);
        $tag->delete();          // as ligações em note_tag desaparecem (cascade)

        return response()->noContent();
    }
}