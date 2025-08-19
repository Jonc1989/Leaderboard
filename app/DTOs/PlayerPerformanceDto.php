<?php

namespace App\DTOs;

class PlayerPerformanceDto
{
    public function __construct(
        public int $playerRank,
        public string $playerId,
        public string $username,
        public float $totalWagered,
        public float $totalNetResult,
        public int $performanceScore
    ) {}
}
