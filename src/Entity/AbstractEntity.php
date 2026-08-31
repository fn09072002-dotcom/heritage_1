<?php

namespace App\Entity;

abstract class AbstractEntity
{
    protected int $id;
    protected \DateTime $dateCreation;

    public function __construct()
    {
        $this->dateCreation = new \DateTime();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getDateCreation(): \DateTime
    {
        return $this->dateCreation;
    }
}
