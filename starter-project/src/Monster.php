<?php

class Monster
{
    private string $name;
    private int $hp;
    private int $maxHp;
    private int $attack;
    private int $defense;
    private int $pokemonId;

    public function __construct(
        string $name,
        int $hp,
        int $maxHp,
        int $attack,
        int $defense = 0,
        int $pokemonId = 25
    ) {
        $this->name = $name;
        $this->maxHp = max(1, $maxHp);
        $this->hp = max(0, min($this->maxHp, $hp));
        $this->attack = max(0, $attack);
        $this->defense = max(0, $defense);
        $this->pokemonId = max(1, $pokemonId);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getHp(): int
    {
        return $this->hp;
    }

    public function getMaxHp(): int
    {
        return $this->maxHp;
    }

    public function getAttack(): int
    {
        return $this->attack;
    }

    public function getDefense(): int
    {
        return $this->defense;
    }

    public function getPokemonId(): int
    {
        return $this->pokemonId;
    }

    public function takeDamage(int $damage): void
    {
        $this->hp = max(0, $this->hp - max(0, $damage));
    }

    public function isDefeated(): bool
    {
        return $this->hp <= 0;
    }
}
