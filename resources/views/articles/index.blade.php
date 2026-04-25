<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Liste des articles') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                    <div class="text-2xl">
                        Articles
                    </div>
                    <a href="{{ route('articles.create') }}">Ajouter</a>
                </div>
                <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    ID
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Titre
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Auteur
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($articles as $article)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $article->id }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $article->title }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{-- select * from users where user.id ==   n --}}
                                            {{ request()->user()->id == $article->user->id ? 'Me' : $article->user->name }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{--  <a href="{{ route('articles.show', $article) }}">Show</a>
                                        <a href="{{ route('articles.edit', $article) }}">Edit</a>
                                        <form action="{{ route('articles.destroy',$article) }}" method="post">
                                            @method('DELETE')
                                            @csrf
                                            <button onclick="return confirm('are you sure?')">Supprimer</button>
                                        </form> --}}

                                        <a href="{{ route('articles.show', $article) }}"
                                            class="text-indigo-600 hover:text-indigo-900">Voir</a>

                                        @if (request()->user()->id == $article->user_id)
                                            <a href="{{ route('articles.edit', $article) }}"
                                                class="text-indigo-600 hover:text-indigo-900 ml-2">Modifier</a>
                                            <form action="{{ route('articles.destroy', $article) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-600 hover:text-red-900 ml2">Supprimer</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{-- {{ $articles->links() }} --}}
                </div>
            </div>
        </div>
    </div>
    <x-slot name="footer">
        <p class="text-center">dev201 - 2026</p>
    </x-slot>
</x-app-layout>
