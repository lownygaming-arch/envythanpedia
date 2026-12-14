<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Game;
use App\Models\GameProduct;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    // =====================================
    // KONFIGURASI DATA GAME
    // =====================================

    private function getGames()
    {
        return [

            // =====================================
            // 1. MOBILE LEGENDS
            // =====================================

            'mobile-legends' => [
                'name' => 'Mobile Legends',
                'category' => 'MOBA',
                'publisher' => 'Moonton',
                'description' => 'Top up Diamond Mobile Legends dengan mudah dan cepat.',
                'initial' => 'ML',
                'image' => 'images/games/mobile-legends.jpg',
                'product_name' => 'Diamond & Membership',

                'account_fields' => [
                    [
                        'name' => 'user_id',
                        'label' => 'User ID',
                        'placeholder' => 'Masukkan User ID',
                        'required' => true,
                    ],
                    [
                        'name' => 'server_id',
                        'label' => 'Zone ID',
                        'placeholder' => 'Masukkan Zone ID',
                        'required' => true,
                    ],
                ],

                'product_categories' => [
                    [
                        'name' => 'Diamond',
                        'products' => [
                            ['name' => '5 Diamond', 'price' => 1500],
                            ['name' => '12 Diamond', 'price' => 3500],
                            ['name' => '19 Diamond', 'price' => 5500],
                            ['name' => '28 Diamond', 'price' => 7500],
                            ['name' => '36 Diamond', 'price' => 9500],
                            ['name' => '44 Diamond', 'price' => 11500],
                            ['name' => '59 Diamond', 'price' => 15000],
                            ['name' => '85 Diamond', 'price' => 21000],
                            ['name' => '113 Diamond', 'price' => 28000],
                            ['name' => '170 Diamond', 'price' => 42000],
                            ['name' => '240 Diamond', 'price' => 59000],
                            ['name' => '296 Diamond', 'price' => 73000],
                            ['name' => '408 Diamond', 'price' => 100000],
                            ['name' => '568 Diamond', 'price' => 139000],
                            ['name' => '875 Diamond', 'price' => 215000],
                            ['name' => '2010 Diamond', 'price' => 490000],
                        ],
                    ],
                    [
                        'name' => 'Membership',
                        'products' => [
                            ['name' => 'Weekly Diamond Pass', 'price' => 28000],
                            ['name' => '2x Weekly Diamond Pass', 'price' => 56000],
                            ['name' => '3x Weekly Diamond Pass', 'price' => 84000],
                            ['name' => '4x Weekly Diamond Pass', 'price' => 112000],
                            ['name' => 'Starlight Membership', 'price' => 75000],
                            ['name' => 'Starlight Membership Plus', 'price' => 150000],
                            ['name' => 'Twilight Pass', 'price' => 150000],
                        ],
                    ],
                ],
            ],

            // =====================================
            // 2. FREE FIRE
            // =====================================

            'free-fire' => [
                'name' => 'Free Fire',
                'category' => 'BATTLE ROYALE',
                'publisher' => 'Garena',
                'description' => 'Top up Diamond Free Fire dengan mudah.',
                'initial' => 'FF',
                'image' => 'images/games/free-fire.jpg',
                'product_name' => 'Diamond',

                'account_fields' => [
                    [
                        'name' => 'player_id',
                        'label' => 'Player ID',
                        'placeholder' => 'Masukkan Player ID',
                        'required' => true,
                    ],
                ],

                'product_categories' => [
                    [
                        'name' => 'Diamond',
                        'products' => [
                            ['name' => '5 Diamond', 'price' => 1000],
                            ['name' => '12 Diamond', 'price' => 2000],
                            ['name' => '20 Diamond', 'price' => 3000],
                            ['name' => '50 Diamond', 'price' => 8000],
                            ['name' => '70 Diamond', 'price' => 10000],
                            ['name' => '100 Diamond', 'price' => 15000],
                            ['name' => '140 Diamond', 'price' => 20000],
                            ['name' => '210 Diamond', 'price' => 30000],
                            ['name' => '355 Diamond', 'price' => 50000],
                            ['name' => '500 Diamond', 'price' => 70000],
                            ['name' => '720 Diamond', 'price' => 100000],
                            ['name' => '1000 Diamond', 'price' => 140000],
                            ['name' => '1450 Diamond', 'price' => 200000],
                            ['name' => '2180 Diamond', 'price' => 300000],
                        ],
                    ],
                    [
                        'name' => 'Membership',
                        'products' => [
                            ['name' => 'Membership Mingguan', 'price' => 30000],
                            ['name' => 'Membership Bulanan', 'price' => 85000],
                        ],
                    ],
                ],
            ],

            // =====================================
            // 3. PUBG MOBILE
            // =====================================

            'pubg-mobile' => [
                'name' => 'PUBG Mobile',
                'category' => 'BATTLE ROYALE',
                'publisher' => 'Tencent Games',
                'description' => 'Top up UC PUBG Mobile dengan mudah.',
                'initial' => 'PUBG',
                'image' => 'images/games/pubg-mobile.jpg',
                'product_name' => 'Unknown Cash (UC)',

                'account_fields' => [
                    [
                        'name' => 'character_id',
                        'label' => 'Character ID',
                        'placeholder' => 'Masukkan Character ID',
                        'required' => true,
                    ],
                ],

                'product_categories' => [
                    [
                        'name' => 'Unknown Cash',
                        'products' => [
                            ['name' => '60 UC', 'price' => 15000],
                            ['name' => '120 UC', 'price' => 30000],
                            ['name' => '180 UC', 'price' => 45000],
                            ['name' => '325 UC', 'price' => 75000],
                            ['name' => '385 UC', 'price' => 90000],
                            ['name' => '660 UC', 'price' => 150000],
                            ['name' => '720 UC', 'price' => 165000],
                            ['name' => '985 UC', 'price' => 225000],
                            ['name' => '1320 UC', 'price' => 300000],
                            ['name' => '1800 UC', 'price' => 375000],
                            ['name' => '3850 UC', 'price' => 750000],
                            ['name' => '8100 UC', 'price' => 1500000],
                        ],
                    ],
                ],
            ],

            // =====================================
            // 4. GENSHIN IMPACT
            // =====================================

            'genshin-impact' => [
                'name' => 'Genshin Impact',
                'category' => 'RPG',
                'publisher' => 'HoYoverse',
                'description' => 'Top up Genesis Crystal Genshin Impact.',
                'initial' => 'GI',
                'image' => 'images/games/genshin-impact.jpg',
                'product_name' => 'Genesis Crystal',

                'account_fields' => [
                    [
                        'name' => 'uid',
                        'label' => 'UID',
                        'placeholder' => 'Masukkan UID',
                        'required' => true,
                    ],
                    [
                        'name' => 'server',
                        'label' => 'Server',
                        'placeholder' => 'Pilih server',
                        'required' => true,
                        'type' => 'select',
                        'options' => [
                            'Asia',
                            'America',
                            'Europe',
                            'TW, HK, MO',
                        ],
                    ],
                ],

                'product_categories' => [
                    [
                        'name' => 'Genesis Crystal',
                        'products' => [
                            ['name' => '60 Genesis Crystal', 'price' => 16000],
                            ['name' => '300 + 30 Genesis Crystal', 'price' => 79000],
                            ['name' => '980 + 110 Genesis Crystal', 'price' => 239000],
                            ['name' => '1980 + 260 Genesis Crystal', 'price' => 479000],
                            ['name' => '3280 + 600 Genesis Crystal', 'price' => 799000],
                            ['name' => '6480 + 1600 Genesis Crystal', 'price' => 1599000],
                        ],
                    ],
                    [
                        'name' => 'Membership',
                        'products' => [
                            ['name' => 'Blessing of the Welkin Moon', 'price' => 79000],
                        ],
                    ],
                ],
            ],

            // =====================================
            // 5. HONOR OF KINGS
            // =====================================

            'honor-of-kings' => [
                'name' => 'Honor of Kings',
                'category' => 'MOBA',
                'publisher' => 'Level Infinite',
                'description' => 'Top up Token Honor of Kings untuk mendapatkan berbagai item dalam game.',
                'initial' => 'HOK',
                'image' => 'images/games/honor-of-kings.jpg',
                'product_name' => 'Token',

                'account_fields' => [
                    [
                        'name' => 'player_id',
                        'label' => 'Player ID',
                        'placeholder' => 'Masukkan Player ID',
                        'required' => true,
                    ],
                ],

                'product_categories' => [
                    [
                        'name' => 'Token',
                        'products' => [
                            ['name' => '8 Token', 'price' => 2000],
                            ['name' => '16 Token', 'price' => 4000],
                            ['name' => '40 Token', 'price' => 10000],
                            ['name' => '80 Token', 'price' => 20000],
                            ['name' => '160 Token', 'price' => 40000],
                            ['name' => '400 Token', 'price' => 100000],
                            ['name' => '800 Token', 'price' => 200000],
                        ],
                    ],
                ],
            ],

            // =====================================
            // 6. CALL OF DUTY MOBILE
            // =====================================

            'call-of-duty-mobile' => [
                'name' => 'Call of Duty Mobile',
                'category' => 'FPS',
                'publisher' => 'Activision',
                'description' => 'Top up CP Call of Duty Mobile untuk berbagai kebutuhan dalam game.',
                'initial' => 'COD',
                'image' => 'images/games/call-of-duty-mobile.jpg',
                'product_name' => 'COD Points',

                'account_fields' => [
                    [
                        'name' => 'player_id',
                        'label' => 'Player ID',
                        'placeholder' => 'Masukkan Player ID',
                        'required' => true,
                    ],
                ],

                'product_categories' => [
                    [
                        'name' => 'COD Points',
                        'products' => [
                            ['name' => '31 CP', 'price' => 5000],
                            ['name' => '62 CP', 'price' => 10000],
                            ['name' => '127 CP', 'price' => 20000],
                            ['name' => '320 CP', 'price' => 50000],
                            ['name' => '645 CP', 'price' => 100000],
                            ['name' => '1300 CP', 'price' => 200000],
                            ['name' => '2600 CP', 'price' => 400000],
                        ],
                    ],
                ],
            ],

            // =====================================
            // 7. ARENA OF VALOR
            // =====================================

            'arena-of-valor' => [
                'name' => 'Arena of Valor',
                'category' => 'MOBA',
                'publisher' => 'Garena',
                'description' => 'Top up Voucher Arena of Valor untuk membeli item favorit.',
                'initial' => 'AOV',
                'image' => 'images/games/arena-of-valor.jpg',
                'product_name' => 'Voucher',

                'account_fields' => [
                    [
                        'name' => 'player_id',
                        'label' => 'Player ID',
                        'placeholder' => 'Masukkan Player ID',
                        'required' => true,
                    ],
                ],

                'product_categories' => [
                    [
                        'name' => 'Voucher',
                        'products' => [
                            ['name' => '40 Voucher', 'price' => 10000],
                            ['name' => '90 Voucher', 'price' => 20000],
                            ['name' => '230 Voucher', 'price' => 50000],
                            ['name' => '470 Voucher', 'price' => 100000],
                            ['name' => '950 Voucher', 'price' => 200000],
                            ['name' => '1430 Voucher', 'price' => 300000],
                        ],
                    ],
                ],
            ],

            // =====================================
            // 8. HONKAI STAR RAIL
            // =====================================

            'honkai-star-rail' => [
                'name' => 'Honkai: Star Rail',
                'category' => 'RPG',
                'publisher' => 'HoYoverse',
                'description' => 'Top up Oneiric Shard Honkai: Star Rail dengan mudah.',
                'initial' => 'HSR',
                'image' => 'images/games/honkai-star-rail.jpg',
                'product_name' => 'Oneiric Shard',

                'account_fields' => [
                    [
                        'name' => 'uid',
                        'label' => 'UID',
                        'placeholder' => 'Masukkan UID',
                        'required' => true,
                    ],
                    [
                        'name' => 'server',
                        'label' => 'Server',
                        'placeholder' => 'Pilih server',
                        'required' => true,
                        'type' => 'select',
                        'options' => [
                            'Asia',
                            'America',
                            'Europe',
                            'TW, HK, MO',
                        ],
                    ],
                ],

                'product_categories' => [
                    [
                        'name' => 'Oneiric Shard',
                        'products' => [
                            ['name' => '60 Oneiric Shard', 'price' => 16000],
                            ['name' => '300 + 30 Oneiric Shard', 'price' => 79000],
                            ['name' => '980 + 110 Oneiric Shard', 'price' => 239000],
                            ['name' => '1980 + 260 Oneiric Shard', 'price' => 479000],
                            ['name' => '3280 + 600 Oneiric Shard', 'price' => 799000],
                            ['name' => '6480 + 1600 Oneiric Shard', 'price' => 1599000],
                        ],
                    ],
                    [
                        'name' => 'Membership',
                        'products' => [
                            ['name' => 'Express Supply Pass', 'price' => 79000],
                        ],
                    ],
                ],
            ],

            // =====================================
            // 9. VALORANT
            // =====================================

            'valorant' => [
                'name' => 'Valorant',
                'category' => 'FPS',
                'publisher' => 'Riot Games',
                'description' => 'Top up Valorant Points untuk mendapatkan berbagai item kosmetik.',
                'initial' => 'VAL',
                'image' => 'images/games/valorant.jpg',
                'product_name' => 'Valorant Points',

                'account_fields' => [
                    [
                        'name' => 'riot_id',
                        'label' => 'Riot ID',
                        'placeholder' => 'Masukkan Riot ID',
                        'required' => true,
                    ],
                    [
                        'name' => 'tagline',
                        'label' => 'Tagline',
                        'placeholder' => 'Masukkan Tagline',
                        'required' => true,
                    ],
                    [
                        'name' => 'region',
                        'label' => 'Region',
                        'placeholder' => 'Pilih region',
                        'required' => true,
                        'type' => 'select',
                        'options' => [
                            'Asia Pacific',
                            'North America',
                            'Europe',
                            'Korea',
                            'Brazil',
                            'Latin America',
                        ],
                    ],
                ],

                'product_categories' => [
                    [
                        'name' => 'Valorant Points',
                        'products' => [
                            ['name' => '125 VP', 'price' => 15000],
                            ['name' => '420 VP', 'price' => 50000],
                            ['name' => '700 VP', 'price' => 80000],
                            ['name' => '1375 VP', 'price' => 150000],
                            ['name' => '2400 VP', 'price' => 250000],
                            ['name' => '4000 VP', 'price' => 400000],
                            ['name' => '8150 VP', 'price' => 800000],
                        ],
                    ],
                ],
            ],

            // =====================================
            // 10. ROBLOX
            // =====================================

            'roblox' => [
                'name' => 'Roblox',
                'category' => 'SANDBOX',
                'publisher' => 'Roblox Corporation',
                'description' => 'Top up Robux Roblox untuk menikmati berbagai pengalaman dalam game.',
                'initial' => 'RBX',
                'image' => 'images/games/roblox.jpg',
                'product_name' => 'Robux',

                'account_fields' => [
                    [
                        'name' => 'username',
                        'label' => 'Username Roblox',
                        'placeholder' => 'Masukkan Username Roblox',
                        'required' => true,
                    ],
                ],

                'product_categories' => [
                    [
                        'name' => 'Robux',
                        'products' => [
                            ['name' => '80 Robux', 'price' => 15000],
                            ['name' => '160 Robux', 'price' => 30000],
                            ['name' => '400 Robux', 'price' => 75000],
                            ['name' => '800 Robux', 'price' => 150000],
                            ['name' => '1700 Robux', 'price' => 300000],
                            ['name' => '4500 Robux', 'price' => 750000],
                        ],
                    ],
                ],
            ],

            // =====================================
            // 11. WILD RIFT
            // =====================================

            'wild-rift' => [
                'name' => 'League of Legends: Wild Rift',
                'category' => 'MOBA',
                'publisher' => 'Riot Games',
                'description' => 'Top up Wild Cores Wild Rift untuk mendapatkan berbagai item.',
                'initial' => 'WR',
                'image' => 'images/games/wild-rift.jpg',
                'product_name' => 'Wild Cores',

                'account_fields' => [
                    [
                        'name' => 'riot_id',
                        'label' => 'Riot ID',
                        'placeholder' => 'Masukkan Riot ID',
                        'required' => true,
                    ],
                    [
                        'name' => 'tagline',
                        'label' => 'Tagline',
                        'placeholder' => 'Masukkan Tagline',
                        'required' => true,
                    ],
                    [
                        'name' => 'region',
                        'label' => 'Region',
                        'placeholder' => 'Pilih region',
                        'required' => true,
                        'type' => 'select',
                        'options' => [
                            'Asia Pacific',
                            'North America',
                            'Europe',
                            'Korea',
                            'Brazil',
                            'Latin America',
                        ],
                    ],
                ],

                'product_categories' => [
                    [
                        'name' => 'Wild Cores',
                        'products' => [
                            ['name' => '100 Wild Cores', 'price' => 15000],
                            ['name' => '275 Wild Cores', 'price' => 40000],
                            ['name' => '525 Wild Cores', 'price' => 75000],
                            ['name' => '1000 Wild Cores', 'price' => 140000],
                            ['name' => '1375 Wild Cores', 'price' => 190000],
                            ['name' => '2800 Wild Cores', 'price' => 380000],
                        ],
                    ],
                ],
            ],

            // =====================================
            // 12. CLASH OF CLANS
            // =====================================

            'clash-of-clans' => [
                'name' => 'Clash of Clans',
                'category' => 'STRATEGY',
                'publisher' => 'Supercell',
                'description' => 'Top up Gems Clash of Clans untuk membantu perkembangan desa.',
                'initial' => 'COC',
                'image' => 'images/games/clash-of-clans.jpg',
                'product_name' => 'Gems',

                'account_fields' => [
                    [
                        'name' => 'player_tag',
                        'label' => 'Player Tag',
                        'placeholder' => 'Masukkan Player Tag, contoh #ABC123',
                        'required' => true,
                    ],
                ],

                'product_categories' => [
                    [
                        'name' => 'Gems',
                        'products' => [
                            ['name' => '80 Gems', 'price' => 15000],
                            ['name' => '500 Gems', 'price' => 75000],
                            ['name' => '1200 Gems', 'price' => 150000],
                            ['name' => '2500 Gems', 'price' => 300000],
                            ['name' => '6500 Gems', 'price' => 750000],
                            ['name' => '14000 Gems', 'price' => 1500000],
                        ],
                    ],
                    [
                        'name' => 'Membership',
                        'products' => [
                            ['name' => 'Gold Pass', 'price' => 80000],
                        ],
                    ],
                ],
            ],
        ];
    }
    
// Mengambil katalog untuk proses pemindahan ke database
public function getCatalogForSeeder(): array
{
    return $this->getGames();
}


    // =====================================
    // MENAMPILKAN DETAIL GAME
    // =====================================

        
public function show($slug)
{
$regions = config('regions.countries', []);

$countryCode = session('country_code', 'id');

if (!isset($regions[$countryCode])) {
    $countryCode = 'id';
}

$region = $regions[$countryCode];
$currencyCode = $region['currency'];

    $gameRecord = Game::with([
        'products' => function ($query) use ($countryCode) {
            $query->where('is_active', true)
                ->orderBy('id', 'asc')
                ->with([
                    'regionalPrices' => function ($priceQuery) use ($countryCode) {
                        $priceQuery
                            ->where('country_code', $countryCode)
                            ->where('is_active', true);
                    },
                ]);
        },
    ])
        ->where('slug', $slug)
        ->where('is_active', true)
        ->first();

    if (!$gameRecord) {
        abort(404);
    }

    $productCategories = $gameRecord->products
        ->groupBy(function ($product) {
            return $product->category ?: 'Produk';
        })
        ->map(function ($products, $categoryName) use ($countryCode) {
            return [
                'name' => $categoryName,
                'products' => $products->map(function ($product) use ($countryCode) {

                    $price = $countryCode === 'id'
                        ? $product->price
                        : $product->regionalPrices->first()?->price;

                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $price !== null
                            ? (float) $price
                            : null,
                    ];
                })->values()->all(),
            ];
        })
        ->values()
        ->all();

    $game = [
        'name' => $gameRecord->name,
        'slug' => $gameRecord->slug,
        'category' => $gameRecord->category,
        'publisher' => $gameRecord->publisher,
        'description' => $gameRecord->description,
        'initial' => $gameRecord->initial,
        'image' => $gameRecord->image,
        'product_name' => 'Produk',
        'account_fields' => $gameRecord->account_fields ?? [],
        'product_categories' => $productCategories,
    ];

    return view('game.show', compact(
        'game',
        'countryCode',
        'currencyCode',
        'region'
    ));
}

        // =====================================
        // CHECKOUT PREVIEW
        // =====================================

        public function checkoutPreview(Request $request)
        {
            // VALIDASI DATA UMUM
            $validated = $request->validate([
                'game_slug' => ['required', 'string', 'max:100'],
                'product_name' => ['required', 'string', 'max:150'],
                'quantity' => ['required', 'integer', 'min:1', 'max:99'],
                'customer_contact' => [
                    'required',
                    'regex:/^[0-9]{10,15}$/',
                ],
            ]);

            // AMBIL GAME DARI DATABASE
            $gameRecord = Game::where('slug', $validated['game_slug'])
                ->where('is_active', true)
                ->first();

            if (!$gameRecord) {
                return redirect()
                    ->route('home')
                    ->with('error', 'Game tidak tersedia.');
            }

            // FORMAT DATA GAME
            $game = [
                'name' => $gameRecord->name,
                'slug' => $gameRecord->slug,
                'image' => $gameRecord->image,
                'account_fields' => $gameRecord->account_fields ?? [],
            ];

        // =====================================
        // VALIDASI DATA AKUN GAME
        // =====================================

        $accountRules = [];

        foreach ($game['account_fields'] as $field) {
            $fieldName = $field['name'];

            $accountRules[$fieldName] = [
                'required',
                'string',
                'max:100',
            ];

            if (
                isset($field['type']) &&
                $field['type'] === 'select'
            ) {
                $accountRules[$fieldName][] = Rule::in(
                    $field['options'] ?? []
                );
            }
        }

        $validatedAccount = $request->validate($accountRules);

        $accountData = [];

        foreach ($game['account_fields'] as $field) {
            $fieldName = $field['name'];

            $accountData[$fieldName] = $validatedAccount[$fieldName];
        }

// =====================================
// CARI PRODUK DARI DATABASE
// =====================================

$selectedProductRecord = GameProduct::where(
    'game_id',
    $gameRecord->id
)
    ->where('name', $validated['product_name'])
    ->where('is_active', true)
    ->first();

if (!$selectedProductRecord) {
    return back()
        ->withErrors([
            'product_name' => 'Produk tidak tersedia.',
        ])
        ->withInput();
}

// =====================================
// TENTUKAN NEGARA DAN MATA UANG
// =====================================

$countryCode = session('country_code', 'id');

$regions = config('regions.countries', []);

if (!isset($regions[$countryCode])) {
    $countryCode = 'id';
}

$region = $regions[$countryCode];
$currencyCode = $region['currency'];

// =====================================
// AMBIL HARGA SESUAI NEGARA
// =====================================

if ($countryCode === 'id') {
    $unitPrice = (float) $selectedProductRecord->price;
} else {
    $regionalPrice = $selectedProductRecord
        ->getPriceForCountry($countryCode);

    if (!$regionalPrice) {
        return back()
            ->withErrors([
                'product_name' => 'Harga produk untuk negara yang dipilih belum tersedia. Silakan pilih negara lain atau hubungi admin.',
            ])
            ->withInput();
    }

    $unitPrice = (float) $regionalPrice->price;
}

$selectedProduct = [
    'id' => $selectedProductRecord->id,
    'name' => $selectedProductRecord->name,
    'price' => $unitPrice,
];

// =====================================
// HITUNG TOTAL HARGA
// =====================================

$unitPrice = $selectedProduct['price'];
$quantity = (int) $validated['quantity'];

$totalPrice = round($unitPrice * $quantity, 2);

        // =====================================
        // IDENTITAS AKUN GAME
        // =====================================

        $gameUserId = $accountData['user_id']
            ?? $accountData['player_id']
            ?? $accountData['character_id']
            ?? $accountData['uid']
            ?? $accountData['riot_id']
            ?? $accountData['username']
            ?? $accountData['player_tag']
            ?? null;

        // KHUSUS VALORANT DAN WILD RIFT
        if (isset($accountData['riot_id'], $accountData['tagline'])) {
            $gameUserId = $accountData['riot_id']
                . '#'
                . $accountData['tagline'];
        }

        $serverId = $accountData['server_id']
            ?? $accountData['server']
            ?? $accountData['region']
            ?? null;

        if (!$gameUserId) {
            return back()
                ->withErrors([
                    'account' => 'Data akun game tidak lengkap.',
                ])
                ->withInput();
        }

        // =====================================
        // BUAT NOMOR INVOICE
        // =====================================

        $invoiceNumber = 'ENV-'
            . now()->format('YmdHis')
            . '-'
            . strtoupper(\Illuminate\Support\Str::random(5));

        // =====================================
        // SIMPAN PESANAN KE DATABASE
        // =====================================

$order = DB::transaction(function () use (
    $invoiceNumber,
    $validated,
    $game,
    $selectedProduct,
    $accountData,
    $gameUserId,
    $serverId,
    $unitPrice,
    $quantity,
    $totalPrice,
    $countryCode,
    $currencyCode
) {
    $newOrder = Order::create([
        'user_id' => auth()->id(),
        'invoice_number' => $invoiceNumber,
        'customer_name' => 'Pelanggan Guest',
        'customer_email' => 'guest@envythanpedia.com',
        'customer_phone' => $validated['customer_contact'],
        'total_amount' => $totalPrice,
        'country_code' => $countryCode,
        'currency_code' => $currencyCode,
        'payment_status' => 'pending',
        'fulfillment_status' => 'processing',
        'notes' => 'Pesanan game: ' . $game['name'],
    ]);

    OrderDetail::create([
        'order_id' => $newOrder->id,
        'game_product_id' => $selectedProduct['id'],
        'game_name' => $game['name'],
        'product_name' => $selectedProduct['name'],
        'game_user_id' => $gameUserId,
        'server_id' => $serverId,
        'price' => $unitPrice,
        'quantity' => $quantity,
        'subtotal' => $totalPrice,
        'currency_code' => $currencyCode,
        'account_data' => $accountData,
    ]);

    OrderStatusHistory::create([
        'order_id' => $newOrder->id,
        'user_id' => auth()->id(),
        'status_type' => 'order',
        'old_status' => null,
        'new_status' => 'pending',
        'description' => 'Pesanan dibuat dan menunggu pembayaran.',
    ]);

    return $newOrder;
});


        // =====================================
        // DATA HALAMAN PREVIEW
        // =====================================

        $orderData = [
            'database_id' => $order->id,
            'game' => $game['name'],
            'game_slug' => $validated['game_slug'],
            'game_image' => $game['image'],
            'product_name' => $selectedProduct['name'],
            'unit_price' => $unitPrice,
            'quantity' => $quantity,
            'total_price' => $totalPrice,
            'account_data' => $accountData,
            'user_id' => $gameUserId,
            'server_id' => $serverId,
            'order_code' => $invoiceNumber,
            'status' => 'Menunggu Pembayaran',
            'payment_method' => null,
            'customer_contact' => $validated['customer_contact'],
            'created_at' => $order->created_at
                ->timezone('Asia/Jakarta')
                ->format('Y-m-d H:i:s'),
        ];

        session([
            'envythan_order' => $orderData,
        ]);

        return view('checkout.preview', [
            'order' => $orderData,
        ]);
    }

    // =====================================
    // HALAMAN PEMBAYARAN
    // =====================================

    public function payment()
    {
        $order = session('envythan_order');

        if (
            !is_array($order) ||
            !isset(
                $order['database_id'],
                $order['order_code'],
                $order['game'],
                $order['product_name'],
                $order['total_price']
            )
        ) {
            return redirect()
                ->route('home')
                ->with('error', 'Pesanan tidak ditemukan atau tidak valid.');
        }

        $orderRecord = Order::find($order['database_id']);

        if (!$orderRecord) {
            return redirect()
                ->route('home')
                ->with('error', 'Data pesanan tidak ditemukan.');
        }

        if ($orderRecord->payment_status === 'paid') {
            return redirect()->route('checkout.status');
        }

        return view('checkout.payment', compact('order'));
    }

    // =====================================
    // PROSES PELAPORAN PEMBAYARAN
    // =====================================

    public function processPayment(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => [
                'required',
                Rule::in([
                    'QRIS',
                    'Bank Transfer',
                    'E-Wallet',
                ]),
            ],
        ]);

        $order = session('envythan_order');

        if (
            !is_array($order) ||
            !isset(
                $order['database_id'],
                $order['order_code'],
                $order['total_price']
            )
        ) {
            return redirect()
                ->route('home')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        $orderRecord = Order::find($order['database_id']);

        if (!$orderRecord) {
            return redirect()
                ->route('home')
                ->with('error', 'Data pesanan tidak ditemukan.');
        }

        if ($orderRecord->payment_status === 'paid') {
            return redirect()->route('checkout.status');
        }

        if ($orderRecord->customer_confirmed_at) {
            return redirect()->route('checkout.status');
        }

        DB::transaction(function () use (
            $orderRecord,
            $validated,
            $order
        ) {
            $paymentMethod = PaymentMethod::firstOrCreate(
                [
                    'provider_code' => match ($validated['payment_method']) {
                        'QRIS' => 'QRIS',
                        'Bank Transfer' => 'BANK_TRANSFER',
                        'E-Wallet' => 'E_WALLET',
                    },
                ],
                [
                    'name' => $validated['payment_method'],
                    'type' => $validated['payment_method'],
                    'is_active' => true,
                ]
            );

            Payment::firstOrCreate(
                [
                    'order_id' => $orderRecord->id,
                ],
                [
                    'payment_method_id' => $paymentMethod->id,
                    'amount' => $order['total_price'],
                    'status' => 'pending',
                ]
            );

            // PELANGGAN HANYA MELAPORKAN PEMBAYARAN
            // STATUS TETAP PENDING SAMPAI ADMIN MEMVERIFIKASI
            $orderRecord->customer_confirmed_at = now();
            $orderRecord->save();

            OrderStatusHistory::create([
                'order_id' => $orderRecord->id,
                'user_id' => auth()->id(),
                'status_type' => 'payment_report',
                'old_status' => 'pending',
                'new_status' => 'waiting_verification',
                'description' => 'Pelanggan melaporkan telah melakukan pembayaran. Menunggu verifikasi admin.',
            ]);
        });

        $order['payment_method'] = $validated['payment_method'];
        $order['status'] = 'Menunggu Verifikasi Admin';
        $order['customer_confirmed_at'] = now()->toDateTimeString();

        session([
            'envythan_order' => $order,
        ]);

        return redirect()
            ->route('checkout.status')
            ->with(
                'success',
                'Laporan pembayaran berhasil dikirim. Pesanan menunggu verifikasi admin.'
            );
    }

    // =====================================
    // HALAMAN STATUS PESANAN
    // =====================================

    public function orderStatus()
    {
        $order = session('envythan_order');

        if (
            !is_array($order) ||
            !isset($order['database_id'])
        ) {
            return redirect()
                ->route('home')
                ->with('error', 'Data pesanan tidak ditemukan.');
        }

        $orderRecord = Order::with([
            'details',
            'payments.paymentMethod',
        ])->find($order['database_id']);

        if (!$orderRecord) {
            return redirect()
                ->route('home')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        // SESUAIKAN STATUS UNTUK TAMPILAN
        if ($orderRecord->payment_status === 'paid') {
            if ($orderRecord->fulfillment_status === 'success') {
                $order['status'] = 'Berhasil';
            } else {
                $order['status'] = 'Pembayaran Terverifikasi - Menunggu Penyelesaian';
            }
        } elseif ($orderRecord->customer_confirmed_at) {
            $order['status'] = 'Menunggu Verifikasi Admin';
        } else {
            $order['status'] = 'Menunggu Pembayaran';
        }

        // AMBIL METODE PEMBAYARAN
        $payment = $orderRecord->payments->first();

        if ($payment && $payment->paymentMethod) {
            $order['payment_method'] = $payment->paymentMethod->name;
        }

        // WAKTU PESANAN WIB
        $order['created_at'] = $orderRecord->created_at
            ->timezone('Asia/Jakarta')
            ->format('Y-m-d H:i:s');

        session([
            'envythan_order' => $order,
        ]);

        return view('checkout.status', compact('order'));
    }
}
