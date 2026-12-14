<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Article;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        // =========================================
        // 1. MENGAMBIL DATA GAME DARI DATABASE
        // =========================================

        $gameRecords = Game::where('is_active', true)
            ->orderBy('id', 'asc')
            ->get();

        // =========================================
        // 2. PENGATURAN BADGE GAME
        // =========================================

        $hotGames = [
            'mobile-legends',
        ];

        $popularGames = [
            'free-fire',
        ];

        // =========================================
        // 3. DATA GAME UNTUK HOMEPAGE
        // =========================================

        $games = $gameRecords->map(function ($game) use (
            $hotGames,
            $popularGames
        ) {
            $badge = null;

            if (in_array($game->slug, $hotGames, true)) {
                $badge = 'hot';
            } elseif (in_array($game->slug, $popularGames, true)) {
                $badge = 'populer';
            }

            return [
                'name' => $game->name,
                'slug' => $game->slug,
                'category' => $game->category,
                'category_slug' => Str::slug(
                    $game->category ?? 'lainnya'
                ),
                'publisher' => $game->publisher,
                'description' => $game->description,
                'initial' => $game->initial,
                'class' => Str::slug($game->slug),
                'image' => $game->image,
                'badge' => $badge,
            ];
        })->values()->all();

        // =========================================
        // 4. DATA REKOMENDASI
        // =========================================

        $recommendationLabels = [
            'mobile-legends' => 'HOT',
            'free-fire' => 'POPULER',
        ];

        $recommendations = $gameRecords
            ->whereIn('slug', [
                'mobile-legends',
                'free-fire',
            ])
            ->map(function ($game) use ($recommendationLabels) {
                return [
                    'name' => $game->name,
                    'slug' => $game->slug,
                    'category' => 'GAME TOP UP',
                    'description' => 'Top Up ' . $game->name,
                    'initial' => $game->initial,
                    'class' => Str::slug($game->slug),
                    'image' => $game->image,
                    'label' => $recommendationLabels[
                        $game->slug
                    ] ?? 'POPULER',
                ];
            })
            ->values()
            ->all();

        // =========================================
        // 5. DATA KATEGORI
        // =========================================

        $categories = [
            [
                'name' => 'Semua',
                'slug' => 'all',
            ],
        ];

        $databaseCategories = $gameRecords
            ->pluck('category')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        foreach ($databaseCategories as $category) {
            $categories[] = [
                'name' => $category,
                'slug' => Str::slug($category),
            ];
        }

        // =========================================
        // 6. ARTIKEL GAME TERBARU
        // =========================================

        $articles = Article::where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        // =========================================
        // 7. LEADERBOARD TOP-UP BERHASIL
        // =========================================

        $leaderboardRecords = DB::table('order_details')
            ->join(
                'orders',
                'orders.id',
                '=',
                'order_details.order_id'
            )
            ->where('orders.payment_status', 'paid')
            ->where('orders.fulfillment_status', 'success')
            ->whereNotNull('order_details.game_user_id')
            ->where('order_details.game_user_id', '!=', '')
            ->select([
                'order_details.game_name',
                'order_details.game_user_id',
                'order_details.server_id',
            ])
            ->selectRaw(
                'COUNT(DISTINCT orders.id) as total_topups'
            )
            ->selectRaw(
                'MAX(orders.created_at) as last_topup'
            )
            ->groupBy(
                'order_details.game_name',
                'order_details.game_user_id',
                'order_details.server_id'
            )
            ->orderByDesc('total_topups')
            ->orderByDesc('last_topup')
            ->limit(10)
            ->get();

        // =========================================
        // 8. MENYAMARKAN IDENTITAS AKUN
        // =========================================

        $leaderboard = $leaderboardRecords
            ->values()
            ->map(function ($item, $index) {
                $gameUserId = (string) $item->game_user_id;
                $length = strlen($gameUserId);

                if ($length <= 2) {
                    $maskedId = str_repeat('*', $length);
                } else {
                    $maskedId = substr($gameUserId, 0, 2)
                        . str_repeat('*', max(2, $length - 4))
                        . substr($gameUserId, -2);
                }

                return [
                    'rank' => $index + 1,
                    'game_name' => $item->game_name,
                    'game_user_id' => $maskedId,
                    'server_id' => $item->server_id,
                    'total_topups' => (int) $item->total_topups,
                    'last_topup' => $item->last_topup,
                ];
            });

        // =========================================
        // 9. MENAMPILKAN HOMEPAGE
        // =========================================

        return view('home.index', compact(
            'games',
            'recommendations',
            'categories',
            'articles',
            'leaderboard'
        ));
    }
}
