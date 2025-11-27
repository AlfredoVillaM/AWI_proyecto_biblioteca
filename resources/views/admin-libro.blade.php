<x-layouts.app>
    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="flex-1 text-center">
            <h2 class="text-4xl font-serif italic tracking-wide text-purple-700 dark:text-purple-300 fade-in-top">
                Detalles del Libro
            </h2>
            <div class="mt-3 flex justify-center">
                <div class="h-[2px] w-50 bg-purple-400 dark:bg-purple-600 mb-6"></div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-lg border border-purple-200 overflow-hidden mb-10">
            <div class="flex flex-row gap-6 p-6">
                <div class="flex-shrink-0">
                    @if ($libro->portada_base64)
                        <img src="{{ $libro->portada_base64 }}" class="w-32 h-auto rounded-xl shadow-sm" />
                    @else
                        <span class="text-gray-400 italic">Sin imagen</span>
                    @endif
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h2 class="text-3xl font-serif text-purple-700 mb-3">{{ $libro->titulo }}</h2>
                    <p class="text-gray-700 mb-1"><strong>Autor:</strong> {{ $libro->autor }}</p>
                    <p class="text-gray-700 mb-1"><strong>ISBN:</strong> {{ $libro->isbn }}</p>
                    <p class="text-gray-700 mb-1"><strong>Editorial:</strong> {{ $libro->editorial }}</p>
                    <p class="text-gray-700 mb-1"><strong>Fecha de publicación:</strong> {{ $libro->fecha_publicacion }}</p>
                    <p class="text-gray-700 mt-3"><strong>Sinopsis:</strong> {{ $libro->sinopsis }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-lg border border-purple-200 p-6">
            <div class="flex-1 text-center">
                <h3 class="text-4xl font-serif italic tracking-wide text-purple-700 dark:text-purple-300 fade-in-top">
                    Reseñas
                </h3>
            <div class="mt-3 flex justify-center">
                <div class="h-[2px] w-50 bg-purple-400 dark:bg-purple-600 mb-6"></div>
            </div>  
            @if ($resenas->count() > 0)
                <div class="space-y-4">
                    @foreach ($resenas as $resena)
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center bg-purple-50 rounded-xl p-4 shadow-sm hover:shadow-md transition">
                            <div class="flex flex-col md:flex-row md:items-center md:gap-4 flex-1">
                                <p class="text-gray-700 font-medium">{{ $resena->user->name ?? 'Desconocido' }}</p>
                                <p class="text-gray-500 text-sm">{{ $resena->fecha }}</p>
                                <p class="text-yellow-500 font-semibold flex items-center gap-1">
                                    {{ $resena->calificacion }}
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                        <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd" />
                                    </svg>
                                </p>
                            </div>
                            <form action="{{ route('admin-libros-resena.delete', $resena->id) }}" method="POST" class="mt-3 md:mt-0 md:ml-4">
                                @csrf
                                <button type="submit" class="text-red-500 hover:text-red-700 transition p-2 rounded-full hover:bg-red-100 cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                        <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </form>
                            <div class="mt-2 md:mt-1 md:ml-4 text-gray-600">
                                {{ $resena->comentario }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 italic">No hay reseñas para este libro.</p>
            @endif
        </div>
    </div>
</x-layouts.app>