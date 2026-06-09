<?php

declare(strict_types=1);

namespace GameOfLife;

final class ConsoleRenderer implements RendererInterface
{
    private string $aliveChar;
    private string $deadChar;

    public function __construct(string $aliveChar = '#', string $deadChar = '.')
    {
        $this->aliveChar = $aliveChar;
        $this->deadChar = $deadChar;
    }

    public function render(GridInterface $grid): string
    {
        $lines = [];

        for ($row = 0; $row < $grid->rows(); $row++) {
            $line = '';
            for ($col = 0; $col < $grid->cols(); $col++) {
                $line .= $grid->isAlive($row, $col) ? $this->aliveChar : $this->deadChar;
                $line .= ' ';
            }
            $lines[] = rtrim($line);
        }

        return implode(PHP_EOL, $lines);
    }
}
