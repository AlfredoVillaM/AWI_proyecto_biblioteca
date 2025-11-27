<x-layouts.app>
    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="flex items-center justify-between mb-10">
            <div class="flex-1 text-center">
                <h2 class="text-4xl font-serif italic tracking-wide text-purple-700 dark:text-purple-300 fade-in-top">
                    Administración de Libros
                </h2>
                <div class="mt-3 flex justify-center">
                    <div class="h-[2px] w-50 bg-purple-400 dark:bg-purple-600"></div>
                </div>
            </div>
            <flux:modal.trigger name="add-book">
                <flux:button class="nav-link cursor-pointer font-medium" style="margin-left: 12px; padding: 8px 16px; border-radius: 8px; font-size: 0.9rem; border: 1px solid #d9cfff; transition: 0.2s; color: #4b3b8f;" onmouseover="this.style.background='#f2ebff'; this.style.borderColor='#b9aadf';" onmouseout="this.style.background='transparent'; this.style.borderColor='#d9cfff';">
                    Agregar Libro
                </flux:button>
            </flux:modal.trigger>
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
                        <div class="flex gap-2">
                            <flux:modal.trigger name="edit-{{ $libro->id }}">
                                <button class="text-purple-700 hover:text-purple-900 transition cursor-pointer">
                                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                        <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z" />
                                        <path d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z" />
                                    </svg>
                                </button>
                            </flux:modal.trigger>
                            <form action="{{ route('admin-libros.delete', $libro->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-red-500 hover:text-red-700 transition cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                        <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </form>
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
            <flux:modal name="edit-{{ $libro->id }}" class="md:w-96">
                <div class="space-y-6">
                    <div>
                        <flux:heading size="lg" class="text-purple-700 text-center">Editar Libro</flux:heading>
                        <flux:text class="mt-2 text-slate-600 text-center">Actualiza los datos del libro.</flux:text>
                    </div>
                    <form method="POST" action="{{ route('admin-libros.update', $libro->id) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-4">
                            <flux:input label="Título" name="titulo" value="{{ $libro->titulo }}" />
                            <flux:input label="Autor" name="autor" value="{{ $libro->autor }}" />
                            <flux:input label="ISBN" name="isbn" value="{{ $libro->isbn }}" />
                            <flux:input label="Editorial" name="editorial" value="{{ $libro->editorial }}" />
                            <flux:input label="Fecha de publicación" type="date" name="fecha_publicacion" value="{{ $libro->fecha_publicacion }}" />
                            <flux:textarea label="Sinopsis" name="sinopsis">{{ $libro->sinopsis }}</flux:textarea>
                            <flux:input type="file" name="portada" label="Portada" />
                        </div>
                        <div class="flex justify-end mt-6">
                            <flux:button variant="primary" color="purple" type="submit"
                                class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg shadow-md cursor-pointer">
                                Guardar cambios
                            </flux:button>
                        </div>
                    </form>
                </div>
            </flux:modal>
            @endforeach
        </div>
        <flux:modal name="add-book" class="md:w-96">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg" class="text-purple-700 text-center">Agregar Libro</flux:heading>
                    <flux:text class="mt-2 text-slate-600 text-center">Ingresa los datos del nuevo libro.</flux:text>
                </div>
                <form method="POST" action="{{ route('admin-libros.save') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <flux:input label="Título" name="titulo" />
                        <flux:input label="Autor" name="autor" />
                        <flux:input label="ISBN" name="isbn" />
                        <flux:input label="Editorial" name="editorial" />
                        <flux:input label="Fecha de publicación" type="date" name="fecha_publicacion" />
                        <flux:textarea label="Sinopsis" name="sinopsis"></flux:textarea>
                        <flux:input type="file" name="portada" label="Portada" />
                    </div>
                    <div class="flex justify-end mt-6">
                        <flux:button variant="primary" color="purple" type="submit"
                            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg shadow-md cursor-pointer">
                            Guardar
                        </flux:button>
                    </div>
                </form>
            </div>
        </flux:modal>
    </div>
</x-layouts.app>