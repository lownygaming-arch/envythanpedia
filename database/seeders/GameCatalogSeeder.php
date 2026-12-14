<?php

namespace Database\Seeders;

use App\Http\Controllers\GameController;
use App\Models\Game;
use App\Models\GameProduct;
use App\Models\GameServer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GameCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil katalog asli dari GameController
        $catalog = app(GameController::class)->getCatalogForSeeder();

        foreach ($catalog as $slug => $data) {

            // Simpan atau perbarui data game
            $game = Game::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $data['name'],
                    'publisher' => $data['publisher'],
                    'description' => $data['description'],
                    'image' => $data['image'],
                    'category' => $data['category'],
                    'initial' => $data['initial'],
                    'is_active' => true,
                    'is_hot' => false,
                    'account_fields' => $data['account_fields'],
                ]
            );

            // Simpan semua kategori dan produk
            foreach ($data['product_categories'] as $category) {

                foreach ($category['products'] as $product) {

                    $sku = Str::upper(
                        Str::slug($slug . '-' . $product['name'])
                    );

                    GameProduct::updateOrCreate(
                        ['sku' => $sku],
                        [
                            'game_id' => $game->id,
                            'name' => $product['name'],
                            'provider_product_code' => null,
                            'price' => $product['price'],
                            'category' => $category['name'],
                            'is_active' => true,
                        ]
                    );
                }
            }

            // Simpan pilihan server yang berupa select
            foreach ($data['account_fields'] as $field) {

                if (
                    ($field['type'] ?? null) === 'select' &&
                    isset($field['options'])
                ) {
                    foreach ($field['options'] as $option) {

                        GameServer::updateOrCreate(
                            [
                                'game_id' => $game->id,
                                'name' => $option,
                            ],
                            [
                                'server_code' => $option,
                                'is_active' => true,
                            ]
                        );
                    }
                }
            }
        }

        $this->command->info('Katalog 12 game berhasil disinkronkan.');
    }
}
