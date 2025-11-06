<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@ecommerce.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'John Doe',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
        ]);

        $categories = [
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'description' => 'Produk elektronik dan gadget',
                'is_active' => true,
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Pakaian dan aksesoris fashion',
                'is_active' => true,
            ],
            [
                'name' => 'Makanan & Minuman',
                'slug' => 'makanan-minuman',
                'description' => 'Produk makanan dan minuman',
                'is_active' => true,
            ],
            [
                'name' => 'Olahraga',
                'slug' => 'olahraga',
                'description' => 'Perlengkapan olahraga',
                'is_active' => true,
            ],
            [
                'name' => 'Buku',
                'slug' => 'buku',
                'description' => 'Buku dan literatur',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $products = [
            [
                'category_id' => 1,
                'name' => 'Smartphone Samsung Galaxy S24',
                'slug' => 'smartphone-samsung-galaxy-s24',
                'description' => '<p>Smartphone flagship dengan spesifikasi terbaik, layar AMOLED 6.7 inci, kamera 200MP, dan baterai 5000mAh.</p>',
                'price' => 12999000,
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Laptop ASUS ROG Strix G15',
                'slug' => 'laptop-asus-rog-strix-g15',
                'description' => '<p>Laptop gaming dengan prosesor Intel Core i7, RAM 16GB, SSD 512GB, dan GPU RTX 4060.</p>',
                'price' => 18500000,
                'stock' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Headphone Sony WH-1000XM5',
                'slug' => 'headphone-sony-wh-1000xm5',
                'description' => '<p>Headphone noise cancelling terbaik dengan kualitas audio premium dan baterai tahan lama hingga 30 jam.</p>',
                'price' => 4999000,
                'stock' => 40,
                'is_active' => true,
            ],

            [
                'category_id' => 2,
                'name' => 'Kemeja Formal Pria Slim Fit',
                'slug' => 'kemeja-formal-pria-slim-fit',
                'description' => '<p>Kemeja formal berbahan katun premium dengan model slim fit, cocok untuk acara formal dan kantor.</p>',
                'price' => 250000,
                'stock' => 100,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Dress Wanita Casual',
                'slug' => 'dress-wanita-casual',
                'description' => '<p>Dress casual dengan bahan adem dan nyaman, tersedia berbagai ukuran dan warna.</p>',
                'price' => 350000,
                'stock' => 80,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Sepatu Sneakers Nike Air Max',
                'slug' => 'sepatu-sneakers-nike-air-max',
                'description' => '<p>Sepatu sneakers original Nike dengan teknologi Air Max untuk kenyamanan maksimal.</p>',
                'price' => 1899000,
                'stock' => 50,
                'is_active' => true,
            ],

            [
                'category_id' => 3,
                'name' => 'Kopi Arabica Premium 500gr',
                'slug' => 'kopi-arabica-premium-500gr',
                'description' => '<p>Kopi arabica pilihan dari pegunungan Indonesia dengan cita rasa khas dan aroma yang nikmat.</p>',
                'price' => 125000,
                'stock' => 200,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Cokelat Belgium Premium Box',
                'slug' => 'cokelat-belgium-premium-box',
                'description' => '<p>Cokelat Belgium premium dengan berbagai varian rasa dalam kemasan eksklusif.</p>',
                'price' => 350000,
                'stock' => 75,
                'is_active' => true,
            ],

            [
                'category_id' => 4,
                'name' => 'Yoga Mat Premium 6mm',
                'slug' => 'yoga-mat-premium-6mm',
                'description' => '<p>Matras yoga berkualitas tinggi dengan ketebalan 6mm, anti slip dan nyaman untuk latihan.</p>',
                'price' => 250000,
                'stock' => 60,
                'is_active' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Dumbbell Set 20kg',
                'slug' => 'dumbbell-set-20kg',
                'description' => '<p>Set dumbbell adjustable hingga 20kg, cocok untuk home gym dan latihan kekuatan.</p>',
                'price' => 850000,
                'stock' => 30,
                'is_active' => true,
            ],

            [
                'category_id' => 5,
                'name' => 'Buku "Atomic Habits" - James Clear',
                'slug' => 'buku-atomic-habits-james-clear',
                'description' => '<p>Bestseller internasional tentang cara membangun kebiasaan baik dan menghilangkan kebiasaan buruk.</p>',
                'price' => 95000,
                'stock' => 150,
                'is_active' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'Buku "The Psychology of Money"',
                'slug' => 'buku-the-psychology-of-money',
                'description' => '<p>Buku tentang psikologi keuangan dan cara pandang yang tepat tentang uang dan investasi.</p>',
                'price' => 110000,
                'stock' => 120,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}