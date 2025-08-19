<?php

namespace App\Services;

use App\DTOs\PlayerPerformanceDto;
use Illuminate\Support\Facades\DB;
use Exception;

class PromotionService
{
    public function getLeaderboard(string $from, string $to, int $bonusPoints): array
    {
        // For player ranking can use DENSE_RANK to do not skip place after players with equal rank
        try {
            $sql = "
                WITH player_stats AS (
                    SELECT
                        p.player_id,
                        p.username,
                        SUM(gs.wager_amount) AS total_wagered,
                        SUM(gs.net_result) AS total_net_result,
                        FLOOR(
                            SUM(
                                CASE
                                    WHEN gs.game_type = 'slots' THEN gs.wager_amount * 1
                                    WHEN gs.game_type IN ('poker','blackjack') THEN gs.wager_amount * 2
                                    ELSE 0
                                END
                            ) +
                            CASE WHEN SUM(gs.net_result) > 0 THEN :bonusPoints ELSE 0 END
                        ) AS performance_score
                    FROM players p
                    JOIN game_sessions gs ON p.player_id = gs.player_id
                    WHERE gs.session_start_at >= :from
                      AND gs.session_start_at < :to
                    GROUP BY p.player_id, p.username
                ),
                ranked AS (
                    SELECT
                        player_id,
                        username,
                        total_wagered,
                        total_net_result,
                        performance_score,
                        RANK() OVER (ORDER BY performance_score DESC) AS player_rank
                    FROM player_stats
                )
                SELECT player_rank, player_id, username, total_wagered, total_net_result, performance_score
                FROM ranked
                ORDER BY player_rank;
            ";

            $rows = DB::select($sql, [
                'from' => $from,
                'to' => $to,
                'bonusPoints' => $bonusPoints
            ]);

            return array_map(fn($r) => new PlayerPerformanceDto(
                $r->player_rank,
                $r->player_id,
                $r->username,
                (float)$r->total_wagered,
                (float)$r->total_net_result,
                (int)$r->performance_score
            ), $rows);
        } catch (Exception $e) {
            report($e);
            throw new \RuntimeException("Failed to load leaderboard", 0, $e);
        }
    }
}
