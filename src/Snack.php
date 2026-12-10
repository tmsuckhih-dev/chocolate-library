<?php

namespace Tatjana\ChocolateLibrary;

class Snack
{
    public string $name;
    public string $chocolate;
    /** @var array<string> */
    public array $toppings;

    /**
     * @param array<string> $toppings
     */
    public function __construct(string $name, string $chocolate, array $toppings = [])
    {
        $this->name = $name;
        $this->chocolate = $chocolate;
        $this->toppings = $toppings;
    }

    public function prepare(): void
    {
        echo "Началась создание снак-а \"{$this->name}\"\n";
        echo "Добавляется шоколад \"{$this->chocolate}\"\n";
        if (!empty($this->toppings)) {
            $toppingsStr = implode(", ", $this->toppings);
            echo "Добавлены начинки: \"{$toppingsStr}\"\n";
        }
    }

    public function cut(): void
    {
        echo "Снак \"{$this->name}\" нужно нарезать по вертикали (кусочками, кубиками, плитками и т.д.)\n";
    }
}
