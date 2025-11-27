@php
  $b = $book;
@endphp

<div class="grid md:grid-cols-2 gap-3">
  <div>
    <label class="block text-sm">ISBN</label>
    <input name="isbn" value="{{ old('isbn', $b->isbn ?? '') }}" class="w-full border p-2 rounded">
    @error('isbn')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block text-sm">Título</label>
    <input name="title" value="{{ old('title', $b->title ?? '') }}" class="w-full border p-2 rounded">
    @error('title')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block text-sm">Autor</label>
    <input name="author" value="{{ old('author', $b->author ?? '') }}" class="w-full border p-2 rounded">
    @error('author')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block text-sm">Género</label>
    <input name="genre" value="{{ old('genre', $b->genre ?? '') }}" class="w-full border p-2 rounded">
    @error('genre')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block text-sm">Año</label>
    <input type="number" name="publication_year" value="{{ old('publication_year', $b->publication_year ?? '') }}" class="w-full border p-2 rounded">
    @error('publication_year')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block text-sm">Editorial</label>
    <input name="publisher" value="{{ old('publisher', $b->publisher ?? '') }}" class="w-full border p-2 rounded">
    @error('publisher')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block text-sm">Páginas</label>
    <input type="number" name="pages" value="{{ old('pages', $b->pages ?? '') }}" class="w-full border p-2 rounded">
    @error('pages')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block text-sm">Portada (URL)</label>
    <input name="cover_image" value="{{ old('cover_image', $b->cover_image ?? '') }}" class="w-full border p-2 rounded">
    @error('cover_image')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>

  <div>
    <label class="block text-sm">Copias disponibles</label>
    <input type="number" name="available_copies" value="{{ old('available_copies', $b->available_copies ?? 0) }}" class="w-full border p-2 rounded">
    @error('available_copies')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block text-sm">Copias totales</label>
    <input type="number" name="total_copies" value="{{ old('total_copies', $b->total_copies ?? 0) }}" class="w-full border p-2 rounded">
    @error('total_copies')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>

  {{-- …tus campos existentes… --}}

  <div class="md:col-span-2">
    <label class="block text-sm">Sinopsis</label>
    <textarea name="synopsis" rows="6" class="w-full border p-2 rounded"
              placeholder="Resumen o sinopsis del libro…">{{ old('synopsis', $b->synopsis ?? '') }}</textarea>
    @error('synopsis')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>

  <div class="md:col-span-2">
    <label class="block text-sm">URL de lectura (PDF o enlace)</label>
    <input name="file_url" value="{{ old('file_url', $b->file_url ?? '') }}" class="w-full border p-2 rounded"
          placeholder="https://… (PDF público, Drive con permisos, etc.)">
    @error('file_url')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
    
  </div>



</div>