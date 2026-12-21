<?php

namespace Modules\Notes\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Modules\Notes\Http\Requests\Api\V1\StoreNoteRequest;
use Modules\Notes\Http\Requests\Api\V1\UpdateNoteRequest;
use Modules\Notes\Models\Note;
use Modules\Notes\Transformers\Api\V1\NoteResource;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $notes = QueryBuilder::for($request->user()->notes())
            ->allowedFilters(
                AllowedFilter::exact('folder_id'),
                AllowedFilter::exact('color'),
                AllowedFilter::exact('is_pinned'),
                AllowedFilter::partial('title'),
                AllowedFilter::trashed(),
                AllowedFilter::callback('search', fn (Builder $q, $v) =>
                    $q->where(fn ($w) => $w->where('title', 'like', "%{$v}%")
                                           ->orWhere('body', 'like', "%{$v}%"))),
                AllowedFilter::callback('archived', fn (Builder $q, $v) =>
                    filter_var($v, FILTER_VALIDATE_BOOLEAN) ? $q->archived() : $q->active()),
                AllowedFilter::callback('tag', fn (Builder $q, $v) =>
                    $q->whereHas('tags', fn ($t) => $t->whereIn('tags.id', Arr::wrap($v)))),
                AllowedFilter::callback('period', function (Builder $q, $v) {
                    match ($v) {
                        'today' => $q->whereDate('updated_at', today()),
                        'week'  => $q->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()]),
                        'month' => $q->whereBetween('updated_at', [now()->startOfMonth(), now()->endOfMonth()]),
                        default => null,
                    };
                }),
                AllowedFilter::callback('due_between', function (Builder $q, $v) {
                    if (is_array($v) && count($v) === 2) {
                        $q->whereBetween('due_at', [
                            Carbon::parse($v[0])->startOfDay(),
                            Carbon::parse($v[1])->endOfDay(),
                        ]);
                    }
                }),
            )
            ->allowedSorts('title', 'created_at', 'updated_at', 'due_at')
            ->allowedIncludes('tags', 'folder', 'items')
            ->defaultSort('-is_pinned', '-updated_at')
            ->when(! $request->hasAny(['filter.archived', 'filter.trashed']), fn ($q) => $q->active())
            ->paginate(15)
            ->withQueryString();

        return NoteResource::collection($notes);
    }

    public function store(StoreNoteRequest $request)
    {
        $data = $request->validated();

        $note = $request->user()->notes()->create(Arr::except($data, 'tag_ids'));
        $note->tags()->sync($data['tag_ids'] ?? []);

        return (new NoteResource($note->load(['tags', 'folder'])))->response()->setStatusCode(201);
    }

    public function show(Note $note)
    {
        Gate::authorize('view', $note);

        return new NoteResource($note->load(['tags', 'folder', 'items']));
    }

    public function update(UpdateNoteRequest $request, Note $note)
    {
        Gate::authorize('update', $note);

        $data = $request->validated();
        $note->update(Arr::except($data, 'tag_ids'));

        if (array_key_exists('tag_ids', $data)) {
            $note->tags()->sync($data['tag_ids']);
        }

        return new NoteResource($note->load(['tags', 'folder']));
    }

    public function destroy(Note $note)
    {
        Gate::authorize('delete', $note);
        $note->delete();                      // soft delete: vai para o lixo

        return response()->noContent();
    }

    public function archive(Note $note)
    {
        Gate::authorize('update', $note);
        $note->update(['archived_at' => now()]);

        return new NoteResource($note);
    }

    public function unarchive(Note $note)
    {
        Gate::authorize('update', $note);
        $note->update(['archived_at' => null]);

        return new NoteResource($note);
    }

    public function restore(Note $note)
    {
        Gate::authorize('restore', $note);
        $note->restore();

        return new NoteResource($note);
    }

    public function forceDestroy(Note $note)
    {
        Gate::authorize('forceDelete', $note);
        $note->forceDelete();                 // apagada de vez

        return response()->noContent();
    }
}