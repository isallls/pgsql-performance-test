<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        // 1. KITA BUAT BANK KATA SENDIRI AGAR TERLIHAT SEPERTI BARANG ASLI
        // Karena 'commerce' error, kita rakit manual.

        $adjectives = ['Small', 'Ergonomic', 'Rustic', 'Intelligent', 'Gorgeous', 'Incredible', 'Fantastic', 'Practical', 'Sleek', 'Awesome', 'Generic', 'Handcrafted', 'Handmade', 'Licensed', 'Refined', 'Unbranded', 'Tasty'];

        $materials = ['Steel', 'Wooden', 'Concrete', 'Plastic', 'Cotton', 'Granite', 'Rubber', 'Metal', 'Soft', 'Fresh', 'Frozen'];

        $products = ['Chair', 'Car', 'Computer', 'Keyboard', 'Mouse', 'Bike', 'Ball', 'Gloves', 'Pants', 'Shirt', 'Table', 'Shoes', 'Hat', 'Towels', 'Soap', 'Tuna', 'Chicken', 'Fish', 'Cheese', 'Bacon', 'Pizza', 'Salad', 'Sausages', 'Chips'];

        // Gabungkan kata-kata di atas. Contoh hasil: "Sleek Wooden Chair"
        $name = fake()->randomElement($adjectives) . ' ' . fake()->randomElement($materials) . ' ' . fake()->randomElement($products);

        return [
            'name' => $name,

            // Uncomment jika tabel database ada kolom slug
            // 'slug' => Str::slug($name),

            // 2. HARGA CANTIK (Kelipatan Ribuan)
            // numberBetween(10, 1000) menghasilkan misal 50.
            // 50 * 1000 = 50.000. (Jadi harganya tidak aneh seperti 53.421)
            'price' => fake()->numberBetween(10, 1000) * 1000,

            'stock' => fake()->numberBetween(0, 100),
            'category_id' => fake()->numberBetween(1, 10),

            // 3. DESKRIPSI LEBIH MENJUAL
            // Menggabungkan kalimat marketing dengan teks random
            'description' => "The {$name} is amazing tailored to your needs. " . fake()->paragraph(2),

            // Opsional: Gambar Placeholder dengan Teks Nama Produk
            // 'image' => 'https://placehold.co/600x400?text=' . urlencode($name),
        ];
    }
}
