<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Post::class;

    public function definition(): array
    {
        return [
        'titulo' => $this->faker->sentence(), // Genera un titulo aleatorio
        'contenido' => $this->faker->paragraphs(3, true), // Genera contenido con 3 párafros
        ];
    }
}
