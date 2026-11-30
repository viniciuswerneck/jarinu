<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\BusinessPostStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBusinessPostRequest;
use App\Http\Requests\UpdateBusinessPostRequest;
use App\Models\Business;
use App\Models\BusinessPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BusinessPostController extends Controller
{
    public function index(Business $business): View
    {
        Gate::authorize('create', [BusinessPost::class, $business]);

        $posts = $business->posts()->latest('published_at')->latest()->get();

        return view('dashboard.posts.index', [
            'business' => $business,
            'posts' => $posts,
        ]);
    }

    public function create(Business $business): View
    {
        Gate::authorize('create', [BusinessPost::class, $business]);

        return view('dashboard.posts.create', [
            'business' => $business,
        ]);
    }

    public function store(StoreBusinessPostRequest $request, Business $business): RedirectResponse
    {
        Gate::authorize('create', [BusinessPost::class, $business]);

        $data = $request->validated();
        $status = isset($data['status']) ? BusinessPostStatus::from($data['status']) : BusinessPostStatus::PUBLISHED;

        $business->posts()->create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'body' => $data['body'],
            'type' => $data['type'],
            'status' => $status,
            'published_at' => $data['published_at'] ?? ($status === BusinessPostStatus::PUBLISHED ? now() : null),
        ]);

        return redirect()
            ->route('dashboard.businesses.posts.index', $business)
            ->with('status', 'Postagem criada com sucesso.');
    }

    public function edit(Business $business, BusinessPost $post): View
    {
        abort_unless($post->business_id === $business->id, 404);
        Gate::authorize('update', $post);

        return view('dashboard.posts.edit', [
            'business' => $business,
            'post' => $post,
        ]);
    }

    public function update(UpdateBusinessPostRequest $request, Business $business, BusinessPost $post): RedirectResponse
    {
        abort_unless($post->business_id === $business->id, 404);
        Gate::authorize('update', $post);

        $data = $request->validated();
        $status = isset($data['status']) ? BusinessPostStatus::from($data['status']) : $post->status;
        $publishedAt = array_key_exists('published_at', $data) ? $data['published_at'] : $post->published_at;
        if ($status === BusinessPostStatus::PUBLISHED && ! $publishedAt) {
            $publishedAt = now();
        }

        $post->update([
            'title' => $data['title'],
            'body' => $data['body'],
            'type' => $data['type'],
            'status' => $status,
            'published_at' => $publishedAt,
        ]);

        return redirect()
            ->route('dashboard.businesses.posts.index', $business)
            ->with('status', 'Postagem atualizada com sucesso.');
    }

    public function destroy(Business $business, BusinessPost $post): RedirectResponse
    {
        abort_unless($post->business_id === $business->id, 404);
        Gate::authorize('delete', $post);

        $post->delete();

        return redirect()
            ->route('dashboard.businesses.posts.index', $business)
            ->with('status', 'Postagem removida com sucesso.');
    }
}
