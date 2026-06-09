<?php

declare(strict_types=1);

namespace GameOfLife;

/** Fixed-size grid of cells. Out-of-bounds cells are treated as dead. */
final class Grid implements GridInterface
{
    private int $rows;
    private int $cols;

    /** @var bool[][] indexed as $cells[$row][$col] */
    private array $cells;

    public function __construct(int $rows, int $cols)
    {
        if ($rows <= 0 || $cols <= 0) {
            throw new \InvalidArgumentException('rows and cols must be > 0');
        }

        $this->rows = $rows;
        $this->cols = $cols;
        $this->cells = array_fill(0, $rows, array_fill(0, $cols, false));
    }

    public function rows(): int
    {
        return $this->rows;
    }

    public function cols(): int
    {
        return $this->cols;
    }

    public function isAlive(int $row, int $col): bool
    {
        if (!$this->contains($row, $col)) {
            return false;
        }

        return $this->cells[$row][$col];
    }

    public function setAlive(int $row, int $col, bool $alive = true): void
    {
        if (!$this->contains($row, $col)) {
            throw new \OutOfRangeException("Cell ($row, $col) is outside the grid.");
        }

        $this->cells[$row][$col] = $alive;
    }

    public function contains(int $row, int $col): bool
    {
        return $row >= 0 && $row < $this->rows
            && $col >= 0 && $col < $this->cols;
    }

    public function liveNeighbors(int $row, int $col): int
    {
        $count = 0;

        for ($dr = -1; $dr <= 1; $dr++) {
            for ($dc = -1; $dc <= 1; $dc++) {
                if ($dr === 0 && $dc === 0) {
                    continue;
                }

                if ($this->isAlive($row + $dr, $col + $dc)) {
                    $count++;
                }
            }
        }

        return $count;
    }

    public function liveCellCount(): int
    {
        $count = 0;

        foreach ($this->cells as $rowCells) {
            foreach ($rowCells as $alive) {
                if ($alive) {
                    $count++;
                }
            }
        }

        return $count;
    }

    public function blank(): static
    {
        return new static($this->rows, $this->cols);
    }
}
