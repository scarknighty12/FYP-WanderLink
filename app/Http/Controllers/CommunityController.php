<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogPost;
use App\Models\BlogComment;
use App\Models\BlogLike;
use App\Models\BlogReport;

class CommunityController extends Controller
{
    public function index()
    {
        $posts = BlogPost::with('author', 'comments.user', 'likes')->latest()->get();
        return view('user.community_blog', compact('posts'));
    }

    public function show($id)
    {
        $post = BlogPost::with('author', 'comments.user', 'comments.replies.user')->findOrFail($id);
        return view('user.blog_show', compact('post'));
    }

    public function create()
    {
        return view('user.blog_form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images/blog'), $imageName);
            $imagePath = $imageName;
        }

        BlogPost::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
            'author_id' => auth()->id(),
        ]);

        return redirect()->route('community.blog')->with('success', 'Blog post created successfully!');
    }

    public function storeComment(Request $request, $postId)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        BlogComment::create([
            'blog_post_id' => $postId,
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        return redirect()->back()->with('success', 'Comment added successfully!');
    }

    public function storeReply(Request $request, $postId, $commentId)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        BlogComment::create([
            'blog_post_id' => $postId,
            'user_id' => auth()->id(),
            'parent_id' => $commentId,
            'content' => $request->content,
        ]);

        return redirect()->back()->with('success', 'Reply added successfully!');
    }

    public function destroy($id)
    {
        $post = BlogPost::findOrFail($id);

        if ($post->author_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $post->delete();

        return redirect()->route('community.blog')->with('success', 'Blog post deleted successfully!');
    }

    public function toggleLike(Request $request, $postId)
    {
        $post = BlogPost::findOrFail($postId);
        $userId = auth()->id();

        $existingLike = BlogLike::where('blog_post_id', $postId)
            ->where('user_id', $userId)
            ->first();

        if ($existingLike) {
            $existingLike->delete();
            $liked = false;
        } else {
            BlogLike::create([
                'blog_post_id' => $postId,
                'user_id' => $userId,
            ]);
            $liked = true;
        }

        $likeCount = $post->likes()->count();

        return response()->json([
            'liked' => $liked,
            'like_count' => $likeCount,
        ]);
    }

    public function createReport(Request $request, $postId)
    {
        $post = BlogPost::findOrFail($postId);

        if ($post->author_id === auth()->id()) {
            return back()->with('error', 'You cannot report your own blog post.');
        }

        $existingReport = BlogReport::where('reporter_id', auth()->id())
            ->where('blog_post_id', $postId)
            ->where('status', 'pending')
            ->first();

        if ($existingReport) {
            return back()->with('error', 'You already have a pending report for this blog post.');
        }

        return view('user.blog_report_form', compact('post'));
    }

    public function storeReport(Request $request, $postId)
    {
        $validator = \Validator::make($request->all(), [
            'reason' => 'required|in:inappropriate_content,spam,misinformation,harassment,copyright_violation,other',
            'description' => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $post = BlogPost::findOrFail($postId);

        if ($post->author_id === auth()->id()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'You cannot report your own blog post.'], 403);
            }
            return back()->with('error', 'You cannot report your own blog post.');
        }

        $existingReport = BlogReport::where('reporter_id', auth()->id())
            ->where('blog_post_id', $postId)
            ->where('status', 'pending')
            ->first();

        if ($existingReport) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'You already have a pending report for this blog post.'], 409);
            }
            return back()->with('error', 'You already have a pending report for this blog post.');
        }

        BlogReport::create([
            'reporter_id' => auth()->id(),
            'blog_post_id' => $postId,
            'reason' => $request->reason,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Blog post reported successfully. Our team will review it shortly.'], 200);
        }
        return redirect()->route('community.blog')->with('success', 'Blog post reported successfully. Our team will review it shortly.');
    }
}