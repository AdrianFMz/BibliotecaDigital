<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel;

class BooksBackfillCovers extends Command
{
    protected $signature = 'books:covers 
    {--check-broken : Reintenta libros con cover_image roto}
    {--provider= : Forzar proveedor (google|openlibrary)}
    {--force : Reemplaza cover_image incluso si existe y funciona}';


    protected $description = 'Completa el campo cover_image usando ISBN (OpenLibrary -> Google Books)';

    public function handle()
    {
        $provider = $this->option('provider'); // null | 'google' | 'openlibrary'
        $force    = (bool) $this->option('force');

        if ($force) {
            // Reprocesa TODOS (aunque ya tengan cover_image)
            $books = BookModel::all();
        } elseif ($this->option('check-broken')) {
            // Solo los que están rotos o vacíos
            $ids = BookModel::pluck('id');
            $bad = [];
            foreach ($ids as $id) {
                $b = BookModel::find($id);
                if (empty($b->cover_image) || ! $this->urlOk($b->cover_image)) {
                    $bad[] = $id;
                }
            }
            $books = BookModel::whereIn('id', $bad)->get();
        } else {
            // Solo nulos o vacíos
            $books = BookModel::whereNull('cover_image')
                ->orWhere('cover_image','')
                ->orWhereRaw('TRIM(cover_image) = ""')
                ->get();
            }
    }

     private function urlOk(?string $url): bool
    {
            if (! $url) return false;
                try {
                    $res = Http::withHeaders(['User-Agent' => 'Laravel/HTTP Client'])
                        ->timeout(10)->head($url);
                    if ($res->status() === 405) {
                        $res = Http::withHeaders(['User-Agent' => 'Laravel/HTTP Client'])
                            ->timeout(10)->get($url);
                    }
                    return $res->successful();
                } catch (\Throwable $e) {
                return false;
            }
    }

    private function fromOpenLibrary(?string $isbn): ?string
    {
        if (! $isbn) return null;

        foreach (['L','M','S'] as $size) {
            $url = "https://covers.openlibrary.org/b/isbn/{$isbn}-{$size}.jpg";
            if ($this->urlOk($url)) {
                return $url;
            }
        }
        return null;
    }

    private function fromGoogleBooks(?string $isbn): ?string
    {
        if (! $isbn) return null;

        try {
            $res = Http::timeout(10)->get('https://www.googleapis.com/books/v1/volumes', [
                'q' => "isbn:{$isbn}",
                'maxResults' => 1,
            ]);

            if (! $res->successful()) return null;

            $data  = $res->json();
            $links = $data['items'][0]['volumeInfo']['imageLinks'] ?? null;
            if (! $links) return null;

            $img = $links['large'] ?? $links['medium'] ?? $links['thumbnail'] ?? $links['smallThumbnail'] ?? null;
            if (! $img) return null;

            // Normaliza a https
            return preg_replace('#^http:#', 'https:', $img);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
