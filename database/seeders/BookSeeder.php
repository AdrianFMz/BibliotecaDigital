<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // NUNCA truncar aquí si hay FK desde loans
        // BookModel::truncate();  // <- QUITAR ESTO

        $path = storage_path('app/books.json');
        if (!file_exists($path)) {
            $this->command->warn('⚠️ No se encontró storage/app/books.json. Se omite.');
            return;
        }

        $json = json_decode(file_get_contents($path), true);
        if (!is_array($json)) {
            $this->command->warn('⚠️ books.json no es un arreglo válido.');
            return;
        }

        $count = 0;
        foreach ($json as $row) {
            $title  = trim((string)($row['title']  ?? ''));
            $author = trim((string)($row['author'] ?? ''));
            $isbn   = trim((string)($row['isbn']   ?? ''));

            // Si no hay isbn, usamos (title, author) como clave de coincidencia
            $match = !empty($isbn)
                ? ['isbn' => $isbn]
                : ['title' => $title, 'author' => $author];

            // Normaliza año y otros campos
            $year = isset($row['publication_year']) ? (int)$row['publication_year'] : null;
            if ($year && ($year < 0 || $year > 2100)) {
                $year = null;
            }

            $synopsis = $row['synopsis']    ?? ($row['description'] ?? null);
            $fileUrl  = $row['file_url']    ?? null;
            $cover    = $row['cover_image'] ?? null;
            $copies   = isset($row['available_copies']) ? (int)$row['available_copies'] : 1;

            BookModel::updateOrCreate(
                $match,
                [
                    'title'             => $title ?: 'Sin título',
                    'author'            => $author ?: 'Desconocido',
                    'genre'             => $row['genre'] ?? null,
                    'publication_year'  => $year,
                    'available_copies'  => $copies >= 0 ? $copies : 0,
                    'cover_image'       => $cover,
                    'synopsis'          => $synopsis,
                    'file_url'          => $fileUrl,
                    'isbn'              => $isbn ?: null,
                ]
            );

            $count++;
        }

        $this->command->info("✅ Libros importados/actualizados: {$count}");
    }
}
