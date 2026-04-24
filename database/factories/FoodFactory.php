<?php

namespace Database\Factories;

use App\Models\Food;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Food>
 */
class FoodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $products = [
            // Hoa quả
            ['name' => 'Nho Xanh', 'category' => 'Hoa quả', 'price' => 85000, 'old_price' => 95000, 'image' => '/storage/foods/grape.jpg'],
            ['name' => 'Việt Quất', 'category' => 'Hoa quả', 'price' => 120000, 'old_price' => 140000, 'image' => '/storage/foods/blueberry.jpg'],
            ['name' => 'Dâu Tây', 'category' => 'Hoa quả', 'price' => 75000, 'old_price' => 89000, 'image' => '/storage/foods/strawberry.jpg'],
            ['name' => 'Chuối Vàng', 'category' => 'Hoa quả', 'price' => 25000, 'old_price' => 32000, 'image' => '/storage/foods/banana.jpg'],
            ['name' => 'Táo Đỏ', 'category' => 'Hoa quả', 'price' => 45000, 'old_price' => 55000, 'image' => '/storage/foods/apple.jpg'],
            
            // Thực phẩm hữu cơ
            ['name' => 'Rau Cải Xanh Hữu Cơ', 'category' => 'Thực phẩm hữu cơ', 'price' => 35000, 'old_price' => 42000, 'image' => '/storage/foods/kale.jpg'],
            ['name' => 'Cà Chua Hữu Cơ', 'category' => 'Thực phẩm hữu cơ', 'price' => 40000, 'old_price' => 50000, 'image' => '/storage/foods/tomato.jpg'],
            ['name' => 'Súp Lơ Xanh Hữu Cơ', 'category' => 'Thực phẩm hữu cơ', 'price' => 48000, 'old_price' => 58000, 'image' => '/storage/foods/broccoli.jpg'],
            ['name' => 'Cà Rốt Hữu Cơ', 'category' => 'Thực phẩm hữu cơ', 'price' => 28000, 'old_price' => 35000, 'image' => '/storage/foods/carrot.jpg'],
            
            // Thực phẩm khô
            ['name' => 'Hạt Điều Rang Muối', 'category' => 'Thực phẩm khô', 'price' => 180000, 'old_price' => 210000, 'image' => '/storage/foods/cashew.jpg'],
            ['name' => 'Hạnh Nhân Hữu Cơ', 'category' => 'Thực phẩm khô', 'price' => 220000, 'old_price' => 260000, 'image' => '/storage/foods/cashew.jpg'],
            ['name' => 'Hạt Macca', 'category' => 'Thực phẩm khô', 'price' => 250000, 'old_price' => 290000, 'image' => '/storage/foods/cashew.jpg'],
            ['name' => 'Nho Khô', 'category' => 'Thực phẩm khô', 'price' => 95000, 'old_price' => 115000, 'image' => '/storage/foods/grape.jpg'],
            
            // Sản phẩm nổi bật
            ['name' => 'Cà Phê Hữu Cơ Rang Xay', 'category' => 'Sản phẩm nổi bật', 'price' => 165000, 'old_price' => 195000, 'image' => '/storage/foods/coffee.jpg'],
            ['name' => 'Dầu Dừa Nguyên Chất', 'category' => 'Sản phẩm nổi bật', 'price' => 145000, 'old_price' => 175000, 'image' => '/storage/foods/honey.jpg'],
            ['name' => 'Mật Ong Nguyên Chất', 'category' => 'Sản phẩm nổi bật', 'price' => 185000, 'old_price' => 220000, 'image' => '/storage/foods/honey.jpg'],
        ];

        $product = $this->faker->randomElement($products);
        
        return [
            'name' => $product['name'],
            'category' => $product['category'],
            'price' => $product['price'],
            'old_price' => $product['old_price'],
            'description' => 'Sản phẩm ' . $product['name'] . ' chất lượng cao, tươi ngon, có nguồn gốc rõ ràng',
            'sodium' => $this->faker->numberBetween(5, 50) . 'mg',
            'fiber' => $this->faker->numberBetween(1, 10) . 'g',
            'vitamin_c' => $this->faker->numberBetween(10, 100) . 'mg',
            'image' => $product['image'],
        ];
    }
}

