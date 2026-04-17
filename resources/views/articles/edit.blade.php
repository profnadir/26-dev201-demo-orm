<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Modifier l\'article') }}
    </h2>
</x-slot>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                <form action="{{ route('articles.update', $article) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="title" class="block text-gray-700 text-sm font-bold mb2">Titre:</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                     @error('title')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        </div>
                    <div class="mb-4">
                        <label for="content" class="block text-gray-700 text-sm font-bold mb2">Contenu:</label>
                        <textarea name="content" id="content"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('content', $article->content) }}</textarea>
                        @error('content')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        </div>
                    <div class="mb-4">
                        <label for="author" class="block text-gray-700 text-sm font-bold mb2">Auteur:</label>
                        <input type="text" name="author" id="author" value="{{ old('author', $article->author) }}"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                     @error('author')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        </div>
                    <button type="submit"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Modifier
                        l'article</button>
                </form>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
