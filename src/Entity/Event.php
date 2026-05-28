<?php

namespace App\Entity;

use App\Repository\EventRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EventRepository::class)]
#[ORM\Table(name: 'events')]
class Event
{
    public const ALLOWED_TYPES = [
        'gol',
        'gol_samobojczy',
        'gol_karny',
        'gol_spalony',
        'zolta_kartka',
        'czerwona_kartka',
        'dwie_zolte',
        'zmiana',
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'id_meczu', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?Mecz $match = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'id_druzyny', referencedColumnName: 'id', nullable: false)]
    private ?Team $team = null;

    #[ORM\Column(name: 'typ_wydarzenia', type: 'string', length: 50)]
    private string $eventType;

    #[ORM\Column(name: 'minuta', type: 'integer')]
    private int $minute;

    #[ORM\Column(name: 'zawodnik', type: 'string', length: 255, nullable: true)]
    private ?string $player = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMatch(): ?Mecz
    {
        return $this->match;
    }

    public function setMatch(?Mecz $match): self
    {
        $this->match = $match;
        return $this;
    }

    public function getTeam(): ?Team
    {
        return $this->team;
    }

    public function setTeam(?Team $team): self
    {
        $this->team = $team;
        return $this;
    }

    public function getEventType(): string
    {
        return $this->eventType;
    }

    public function setEventType(string $eventType): self
    {
        $this->eventType = $eventType;
        return $this;
    }

    public function getMinute(): int
    {
        return $this->minute;
    }

    public function setMinute(int $minute): self
    {
        $this->minute = $minute;
        return $this;
    }

    public function getPlayer(): ?string
    {
        return $this->player;
    }

    public function setPlayer(?string $player): self
    {
        $this->player = $player;
        return $this;
    }
}
