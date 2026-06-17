<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Marca;
use App\Models\Categoria;
use App\Models\Perfume;
use App\Models\Resena;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Brands
        $brandsData = [
            'Dior',
            'Chanel',
            'Versace',
            'Carolina Herrera',
            'Yves Saint Laurent',
            'Armani'
        ];
        $brands = [];
        foreach ($brandsData as $brandName) {
            $brands[$brandName] = Marca::create(['nombre' => $brandName]);
        }

        // 2. Create Categories
        $categoriesData = [
            'Amaderado',
            'Oriental',
            'Cítrico',
            'Dulce',
            'Aromático'
        ];
        $categories = [];
        foreach ($categoriesData as $catName) {
            $categories[$catName] = Categoria::create(['nombre' => $catName]);
        }

        // 3. Create Users
        $usersData = [
            [
                'name' => 'César Mora',
                'nombres' => 'César',
                'apellidos' => 'Mora',
                'nickname' => 'cesarmora',
                'email' => 'cesar@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'César Dev',
                'nombres' => 'César',
                'apellidos' => 'Dev',
                'nickname' => 'cesardev',
                'email' => 'cesardev@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Frag Lover',
                'nombres' => 'Frag',
                'apellidos' => 'Lover',
                'nickname' => 'fraglover',
                'email' => 'fraglover@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Night Wolf',
                'nombres' => 'Night',
                'apellidos' => 'Wolf',
                'nickname' => 'nightwolf',
                'email' => 'nightwolf@example.com',
                'password' => Hash::make('password'),
            ],
        ];

        $users = [];
        foreach ($usersData as $u) {
            $users[$u['nickname']] = User::create($u);
        }

        // Also create some random users
        $randomUsers = User::factory(10)->create();

        // 4. Create Perfumes
        $perfumesData = [
            [
                'nombre' => 'Sauvage',
                'descripcion' => 'Fragancia moderna y sofisticada con notas frescas y especiadas. Destaca por su gran versatilidad y excelente rendimiento.',
                'imagen' => 'images/sauvage.png',
                'marca_id' => $brands['Dior']->id,
                'categoria_id' => $categories['Amaderado']->id,
            ],
            [
                'nombre' => 'Bleu de Chanel',
                'descripcion' => 'Perfume elegante y sofisticado con fondo amaderado refinado.',
                'imagen' => 'images/bleu_de_chanel.png',
                'marca_id' => $brands['Chanel']->id,
                'categoria_id' => $categories['Cítrico']->id,
            ],
            [
                'nombre' => 'Y EDP',
                'descripcion' => 'Aroma moderno con notas frescas y dulces pensado para uso diario.',
                'imagen' => 'images/y_edp.png',
                'marca_id' => $brands['Yves Saint Laurent']->id,
                'categoria_id' => $categories['Aromático']->id,
            ],
            [
                'nombre' => 'Eros',
                'descripcion' => 'Fragancia intensa y juvenil con vainilla, menta y notas orientales.',
                'imagen' => 'images/eros.png',
                'marca_id' => $brands['Versace']->id,
                'categoria_id' => $categories['Dulce']->id,
            ],
            [
                'nombre' => 'Acqua Di Gio',
                'descripcion' => 'Aroma fresco acuático ideal para verano y uso cotidiano.',
                'imagen' => 'images/acqua_di_gio.png',
                'marca_id' => $brands['Armani']->id,
                'categoria_id' => $categories['Cítrico']->id,
            ],
            [
                'nombre' => '212 VIP',
                'descripcion' => 'Perfume nocturno con notas dulces y especiadas de gran personalidad.',
                'imagen' => 'images/212_vip.png',
                'marca_id' => $brands['Carolina Herrera']->id,
                'categoria_id' => $categories['Oriental']->id,
            ],
        ];

        $perfumes = [];
        foreach ($perfumesData as $p) {
            $perfumes[$p['nombre']] = Perfume::create($p);
        }

        // 5. Create reviews to compute mock averages correctly
        // Sauvage reviews
        Resena::create([
            'user_id' => $users['cesardev']->id,
            'perfume_id' => $perfumes['Sauvage']->id,
            'calificacion' => 5,
            'comentario' => 'Excelente perfume para salidas nocturnas. Tiene muy buena duración y deja una estela bastante elegante.',
            'duracion' => 9,
            'proyeccion' => 'Intenso',
        ]);
        Resena::create([
            'user_id' => $users['fraglover']->id,
            'perfume_id' => $perfumes['Sauvage']->id,
            'calificacion' => 5,
            'comentario' => 'Muy elegante y versátil. Perfecto para oficina y ocasiones formales.',
            'duracion' => 6,
            'proyeccion' => 'Moderado',
        ]);
        Resena::create([
            'user_id' => $users['nightwolf']->id,
            'perfume_id' => $perfumes['Sauvage']->id,
            'calificacion' => 4,
            'comentario' => 'Un clásico indispensable. Llama mucho la atención y dura bastante.',
            'duracion' => 8,
            'proyeccion' => 'Intenso',
        ]);

        // Bleu de Chanel reviews
        Resena::create([
            'user_id' => $users['cesarmora']->id,
            'perfume_id' => $perfumes['Bleu de Chanel']->id,
            'calificacion' => 5,
            'comentario' => 'Increíble aroma cítrico y elegante. Recibo cumplidos siempre.',
            'duracion' => 7,
            'proyeccion' => 'Moderado',
        ]);
        Resena::create([
            'user_id' => $users['fraglover']->id,
            'perfume_id' => $perfumes['Bleu de Chanel']->id,
            'calificacion' => 5,
            'comentario' => 'Limpio y muy sofisticado.',
            'duracion' => 7,
            'proyeccion' => 'Moderado',
        ]);

        // Y EDP reviews
        Resena::create([
            'user_id' => $users['cesarmora']->id,
            'perfume_id' => $perfumes['Y EDP']->id,
            'calificacion' => 4,
            'comentario' => 'Aroma moderno y fresco, ideal para usar a diario en la oficina.',
            'duracion' => 6,
            'proyeccion' => 'Leve',
        ]);

        // Eros reviews
        Resena::create([
            'user_id' => $users['nightwolf']->id,
            'perfume_id' => $perfumes['Eros']->id,
            'calificacion' => 5,
            'comentario' => 'Dulce, mentolado y súper potente. Para salir de fiesta es el mejor.',
            'duracion' => 9,
            'proyeccion' => 'Intenso',
        ]);

        // Acqua Di Gio reviews
        Resena::create([
            'user_id' => $users['cesardev']->id,
            'perfume_id' => $perfumes['Acqua Di Gio']->id,
            'calificacion' => 4,
            'comentario' => 'El rey del verano. Muy fresco y marino.',
            'duracion' => 5,
            'proyeccion' => 'Moderado',
        ]);

        // 212 VIP reviews
        Resena::create([
            'user_id' => $users['fraglover']->id,
            'perfume_id' => $perfumes['212 VIP']->id,
            'calificacion' => 4,
            'comentario' => 'Muy dulce y nocturno. Ideal para climas fríos.',
            'duracion' => 7,
            'proyeccion' => 'Moderado',
        ]);

        // Seed some random reviews for other users
        foreach ($perfumes as $perfume) {
            foreach ($randomUsers->random(2) as $randomUser) {
                // Ensure unique combination
                if (!Resena::where('user_id', $randomUser->id)->where('perfume_id', $perfume->id)->exists()) {
                    Resena::factory()->create([
                        'user_id' => $randomUser->id,
                        'perfume_id' => $perfume->id,
                    ]);
                }
            }
        }
    }
}
