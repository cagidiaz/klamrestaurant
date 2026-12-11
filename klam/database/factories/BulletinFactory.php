<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bulletin>
 */
class BulletinFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $name=$this->faker->sentence($nbWords = 2, $variableNbWords = true);
        $slug = Str::slug($name, '-');

        return [
            'name' => $name,
            'slug' => $slug,
            'text' => $this->faker->text($maxNbChars = 200),
            'imagecover' => $this->faker->randomElement($array = array ('pexels1.jpg','pexels2.jpg','pexels3.jpg'), $count = 1),
            'metatitle' => $this->faker->sentence(), 
            'metadescription' => $this->faker->sentence(),
            'published_at'=> $this->faker->dateTime(),
            'status' => 1
        ];
    }
}
