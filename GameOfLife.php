<?php

declare(strict_types=1);

namespace GameOfLife;

class GameOfLife
{
    private GridInterface $grid;
    private int $generation = 0;

    public function __construct(GridInterface $grid)
    {
        $this->grid = $grid;
    }

    public function grid(): GridInterface
    {
        return $this->grid;
    }

    public function generation(): int
    {
        return $this->generation;
    }

    public function tick(): void
    {
        $next = $this->grid->blank();

        for ($row = 0; $row < $this->grid->rows(); $row++) {
            for ($col = 0; $col < $this->grid->cols(); $col++) {
                $next->setAlive($row, $col, $this->willBeAlive($row, $col));
            }
        }

        $this->grid = $next;
        $this->generation++;
    }

    private function willBeAlive(int $row, int $col): bool
    {
        $neighbors = $this->grid->liveNeighbors($row, $col);

        if ($this->grid->isAlive($row, $col)) {
            return $neighbors === 2 || $neighbors === 3;
        }

        return $neighbors === 3;
    }
}
