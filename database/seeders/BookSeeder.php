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
        \App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel::truncate();

        $path = base_path('database/seeders/data/books.json');

        if (! file_exists($path)) {
            $this->command->warn('⚠️ No se encontró database/seeders/data/books.json. Se omite.');
            return;
        }

        $data = json_decode(file_get_contents($path), true);

        if (! is_array($data)) {
            $this->command->error('❌ books.json inválido (JSON mal formado).');
            return;
        }

        \App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel::insert($data);
        $this->command->info('✅ Libros importados: '.count($data));
    }
}
