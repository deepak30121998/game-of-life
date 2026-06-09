<?php

require_once __DIR__ . '/GridInterface.php';
require_once __DIR__ . '/RendererInterface.php';
require_once __DIR__ . '/Grid.php';
require_once __DIR__ . '/GameOfLife.php';
require_once __DIR__ . '/ConsoleRenderer.php';
require_once __DIR__ . '/Patterns.php';

use GameOfLife\Grid;
use GameOfLife\GameOfLife;
use GameOfLife\ConsoleRenderer;
use GameOfLife\Patterns;

// php main.php [size] [generations] [delayMs]
$size        = isset($argv[1]) ? (int) $argv[1] : 25;
$generations = isset($argv[2]) ? (int) $argv[2] : 24;
$delayMs     = isset($argv[3]) ? (int) $argv[3] : 0;

$grid = new Grid($size, $size);
Patterns::placeCentered($grid, Patterns::GLIDER);

$game = new GameOfLife($grid);
$renderer = new ConsoleRenderer();

for ($i = 0; $i <= $generations; $i++) {
    echo "Generation {$game->generation()}"
        . "  (live cells: {$game->grid()->liveCellCount()})" . PHP_EOL;
    echo $renderer->render($game->grid()) . PHP_EOL . PHP_EOL;

    if ($delayMs > 0) {
        usleep($delayMs * 1000);
    }

    $game->tick();
}
