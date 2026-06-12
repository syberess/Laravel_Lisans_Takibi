<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\License;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'password' => Hash::make('password'),
        ]);
        $user2 = User::create([
            'name' => 'Jane Doe',
            'email' => 'jane.doe@example.com',
            'password' => Hash::make('password'),
        ]);

        $products = [
            'Windows License',
            'Office License',
            'Adobe License',
        ];  

        foreach ($products as $productName) {
            $product = \App\Models\Product::create(['name' => $productName]);

            for($i=1; $i<=10; $i++){
                License::create([
                    'product_id' => $product->id,
                    //ilk 2 lisans satılmış
                    'user_id'=> match($i){
                        1=>$user1->id,
                        2=>$user2->id,
                        default=>null
                    },
                    'license_key'=> strtoupper(bin2hex(random_bytes(8))) //rastgele 10 karakterli lisans anahtarı
                ]);
            }
        }
    }
}
