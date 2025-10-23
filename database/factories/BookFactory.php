<?php

namespace Database\Factories;

use App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel>
 */
class BookFactory extends Factory
{
    

    protected $model = BookModel::class;

    public function definition(): array
    {
        return [
            'isbn' => $this->faker->unique()->isbn13(),
            'title' => $this->faker->sentence(3),
            'author' => $this->faker->name(),
            'genre' => $this->faker->randomElement(['Novela','Tecnología','Historia','Ciencia']),
            'publication_year' => $this->faker->numberBetween(1980, 2025),
            'publisher' => $this->faker->company(),
            'pages' => $this->faker->numberBetween(80, 900),
            'cover_image' => null,
            'description' => $this->faker->paragraph(),
            'available_copies' => $a = $this->faker->numberBetween(0, 5),
            'total_copies' => $a + $this->faker->numberBetween(0, 5),
        ];
    }
}
