<?php
namespace Aifolou;
use Aifolou\GameHandler;

class Enemy {

    public function __construct(
        private ?GameHandler $gameHandler,
        public ?int $id = null,
        public string $type = 'basic', // TODO: unused
        public ?string $name = 'evil aifolou', // TODO: unused
        public array $position = [0, 0], // [x, y]
        public ?string $image = 'images/evil_aifolou.jpg',
        public int $health = 20,
        ) {
        if ($id == null) {

            $idValid = false;

            while (!$idValid) {
                $idValid = true;

                $this->id = rand();
                foreach ($gameHandler->enemies as $enemy) {
                    if ($enemy->id == $this->id) {
                        $idValid = false;
                        $this->id = rand();
                        break;
                    }
                }

            }
        }
    }

    public function getEnemyObject() {

        $object = [];

        foreach ($this as $key => $value) {
            if ($key == 'gameHandler') continue;

            $object[$key] = $value;
        }

        return (object) $object;
    }
}