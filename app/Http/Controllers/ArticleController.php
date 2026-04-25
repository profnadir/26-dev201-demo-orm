<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // select * from articles // req : 1
        $articles = Article::with(['user'])->get(); // collection
        //$articles = Article::paginate(9); // collection
        //dd($articles);
        //$articles = Article::where('title',"title1")->orderBy('author')->get(); // querybuilder
        //dd($articles);
        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        $request->user()->articles()->create($validatedData);


        /* Article::create([
            'title' => $validatedData['title'],
            'content' => $validatedData['content'],
            'user_id' => $request->user()->id,
        ]); */

        /* $article = new Article();

        $article->title = $request->title;
        $article->author = $request->author;
        $article->content = $request->content;

        $article->save(); */

        return redirect()->route('articles.index')->with('success', 'article created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        if (auth()->user()->id !== $article->user_id) {
            return redirect()->route('articles.index')->with('error', 'you are not authorized to edit this article');
        }
        return view('articles.edit', compact('article'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        if (auth()->user()->id !== $article->user_id) {
            return redirect()->route('articles.index')->with('error', 'you are not authorized to edit this article');
        }

        $validatedData = $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        $article->update($validatedData);

        return redirect()->route('articles.index')->with('success', 'article updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        if (auth()->user()->id !== $article->user_id) {
            return redirect()->route('articles.index')->with('error', 'you are not authorized to edit this article');
        }

        $article->delete();
        return redirect()->route('articles.index')->with('success', 'article deleted');
    }
}
