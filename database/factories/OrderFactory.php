<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        $supplier = Supplier::inRandomOrder()->first() ?? Supplier::factory()->create();
        $product = Product::inRandomOrder()->first() ?? Product::factory()->create(['supplier_id' => $supplier->id]);

        return [
            'product_id' => $product->id,
            'supplier_id' => $supplier->id,
            'quantity' => $this->faker->numberBetween(1, 10),
            'order_date' => $this->faker->date(),
        ];
    }
}
