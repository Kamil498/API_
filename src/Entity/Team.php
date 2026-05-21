<?php

namespace App\Entity;

use App\Repository\DrużynaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DrużynaRepository::class)]
#[ORM\Table(name: 'druzyny')]
class Drużyna
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'nazwa_druzyny', type: 'string', length: 255)]
    private string $nazwaDruzyny;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNazwaDruzyny(): string
    {
        return $this->nazwaDruzyny;
    }

    public function setNazwaDruzyny(string $nazwaDruzyny): self
    {
        $this->nazwaDruzyny = $nazwaDruzyny;
        return $this;
    }
}
