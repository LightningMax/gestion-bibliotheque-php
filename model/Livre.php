<?php
namespace App\Model;

class Livre
{
    private int $id;
    private string $titre;
    private string $auteur;

    public function __construct(string $titre, string $auteur, int $id = 0)
    {
        $this->id = $id;
        $this->titre = $titre;
        $this->auteur = $auteur;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): void
    {
        $this->titre = $titre;
    }

    public function getAuteur(): string
    {
        return $this->auteur;
    }

    public function setAuteur(string $auteur): void
    {
        $this->auteur = $auteur;
    }
}
