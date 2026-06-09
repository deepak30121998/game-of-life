<?php

declare(strict_types=1);

namespace GameOfLife;

interface RendererInterface
{
    public function render(GridInterface $grid): string;
}
