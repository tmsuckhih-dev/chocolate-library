<?php

namespace Tatjana\ChocolateLibrary;

class ChocolateFactory
{
    public function orderSnack(string $type): void
    {
        $snack = $this->createSnack($type);
        if ($snack !== null) {
            $snack->prepare();
            $snack->cut();
        } else {
            echo "Такого снака нет в ассортименте.\n";
        }
    }

    public function createSnack(string $type): ?Snack
    {
         return match ($type) {
            'snickers' => new \Student\Chocolate\SnickersSnack(),
            'bounty' => new \Student\Chocolate\BountySnack(),
            'milky_way' => new \Student\Chocolate\MilkyWaySnack(),
            default => null,
         };
    }
}
