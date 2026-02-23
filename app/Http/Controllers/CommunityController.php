<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use App\Models\Reaction;
use App\Http\Requests\CreatePostRequest;
use App\Http\Requests\CreateCommentRequest;
use App\Http\Requests\CreateReactionRequest;
use App\Http\Resources\PostResource;
use App\Http\Resources\CommentResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommunityController extends Controller
{
    public function listPosts()
    {
        return PostResource::collection(Post::with(['user', 'reactions'])->latest()->paginate(20));
    }

    public function storePost(CreatePostRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        return new PostResource(Post::create($data));
    }

    public function updatePost(Request $request, Post $post)
    {
        Gate::authorize('update', $post);
        $post->update($request->validate(['content' => 'required']));
        return new PostResource($post);
    }

    public function deletePost(Post $post)
    {
        Gate::authorize('delete', $post);
        $post->delete();
        return response()->noContent();
    }

    public function listComments(Post $post)
    {
        return CommentResource::collection($post->comments()->with('user')->get());
    }

    public function storeComment(CreateCommentRequest $request, Post $post)
    {
        $data = $request->validated();
        $data['post_id'] = $post->id;
        $data['user_id'] = auth()->id();
        return new CommentResource(Comment::create($data));
    }

    public function react(CreateReactionRequest $request, Post $post)
    {
        $validated = $request->validated();

        $reaction = Reaction::updateOrCreate(
            ['post_id' => $post->id, 'user_id' => auth()->id()],
            ['type' => $validated['type']]
        );

        return response()->json(['message' => 'Reacted successfully', 'reaction' => $reaction]);
    }

    public function removeReaction(Post $post)
    {
        Reaction::where('post_id', $post->id)->where('user_id', auth()->id())->delete();
        return response()->json(['message' => 'Reaction removed']);
    }
}
