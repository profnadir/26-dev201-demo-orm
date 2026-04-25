<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Article $article, Request $request)
    {
        $validated = $request->validate([
            'content' => 'required',
            'author' => 'required',
        ]);

        $article->comments()->create($validated);

        /* Comment::create([
            'content' => $validated['content'],
            'author' => $validated['author'],
            'article_id' => $article->id,
        ]); */

        return redirect()->route('articles.show', $article)->with('success', 'Comment created successfully');
    }
}
