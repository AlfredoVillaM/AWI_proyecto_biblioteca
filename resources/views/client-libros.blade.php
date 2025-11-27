<x-layouts.app>
    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="flex items-center justify-between mb-10">
            <div class="flex-1 text-center">
                <h2 class="text-4xl font-serif italic tracking-wide text-purple-700 dark:text-purple-300 fade-in-top">
                    Libros
                </h2>
                <div class="mt-3 flex justify-center">
                    <div class="h-[2px] w-50 bg-purple-400 dark:bg-purple-600"></div>
                </div>
            </div>
        </div>
        <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 md:grid-cols-4">
            @foreach ($libros as $libro)
           <div class="bg-white rounded-2xl shadow-lg border border-purple-200 overflow-hidden hover:shadow-2xl transition-transform transform hover:scale-105">
                <div class="w-full h-72 bg-purple-50 flex items-center justify-center overflow-hidden">
                    @if ($libro->portada_base64)
                        <img src="{{ $libro->portada_base64 }}" class="w-full h-full object-contain p-2" />
                    @else
                        <span class="text-purple-300 italic">Sin imagen</span>
                    @endif
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-xl font-serif text-purple-700">{{ $libro->titulo }}</h3>
                        </div>
                    </div>
                    <div class="text-center">
                        <a href="{{ route('admin-libros.show', $libro->id) }}">
                            <button class="px-4 py-2 rounded-lg border border-purple-300 text-purple-700 hover:bg-purple-100 transition font-medium cursor-pointer">
                                Reseñas
                            </button>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-layouts.app>