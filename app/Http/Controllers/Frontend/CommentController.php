<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    public function comment(Request $request)
    {
        $validated = $request->validate([
            'blog_id' => ['required', 'integer', Rule::exists('blogs', 'id')->where('status', 1)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'comment' => ['required', 'string', 'max:5000'],
        ]);

        $comment = new Comment();
        $comment->blog_id = $validated['blog_id'];
        $comment->name = $validated['name'];
        $comment->email = $validated['email'];
        $comment->comment = $validated['comment'];
        // Always require moderation before appearing publicly.
        $comment->status = 0;
        $comment->save();

        return back()->with('status', 'Comment submitted for review.');
    }
}
