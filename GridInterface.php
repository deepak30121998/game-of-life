<?php

declare(strict_types=1);

namespace GameOfLife;

interface GridInterface
{
    public function rows(): int;
    public function cols(): int;
    public function isAlive(int $row, int $col): bool;
    public function setAlive(int $row, int $col, bool $alive = true): void;
    public function liveNeighbors(int $row, int $col): int;
    public function liveCellCount(): int;
    /** Returns a new empty grid with the same dimensions. */
    public function blank(): static;
}
