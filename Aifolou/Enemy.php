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

    // Deducts health and returns affected players report
    public function attack() : array {
        $nearbyPlayers = $this->getNearbyPlayers();
        $playerDmgReport = [];

        foreach ($nearbyPlayers as $player) {
            $dmgValue = 3;
            $player->health -= $dmgValue;
            $playerDmgReport[$player->id] = $dmgValue;
        }

        return $playerDmgReport;
    }

    public function getEnemyObject() : object {

        $object = [];

        foreach ($this as $key => $value) {
            if ($key == 'gameHandler') continue;

            $object[$key] = $value;
        }

        return (object) $object;
    }

    private function getNearbyPlayers() : array {
        $players = [];

        foreach ($this->gameHandler->players as $player) {
            if (abs($this->position[0] - $player->position[0]) < 2 &&
                abs($this->position[1] - $player->position[1]) < 2) {
                $players[] = $player;

            }
        }

        return $players;
    }
}