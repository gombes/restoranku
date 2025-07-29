<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    public function definition(): array
    {
		/*
		 * Ambil ID kategori makanan dan minuman
		 * Asumsi Id 1 adalah Makanan, dan ID 2 adalah Minuman
		 * Lebih baik lagi jika mengambilnya secara dinamis dara datbase
		 * */
		$foodCategoryId = Category::where('cat_name', 'Makanan')->first()->id ?? 1;
		$drinkCategoryId = Category::where('cat_name', 'Minuman')->first()->id ?? 2;
		
		$categoryId = $this->faker->numberBetween(1, 2);
		
		$imageTheme = '';
		if ($categoryId === $foodCategoryId) {
			$imageTheme = 'food';
		} elseif ($categoryId === $drinkCategoryId) {
			$imageTheme = 'drink';
		} else {
			$imageTheme = 'abstract'; // Falback jika ada kagegori lain
		}
	    
        return [
            'name' => $this->faker->name(),
	        'category_id' => $this->faker->numberBetween(1, 2),
	        'price' => $this->faker->randomFloat(2, 10, 1000),
	        'description' => $this->faker->text(200),
	        'image' => $this->faker->imageUrl(640, 480,  $imageTheme, true, 'Faker'),
	        'is_available' => $this->faker->boolean(80), // 80% chance of being available
        ];
    }
}
