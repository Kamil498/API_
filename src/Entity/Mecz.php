<?php

namespace App\Entity;

use App\Repository\MatchRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: MatchRepository::class)]
#[ORM\Table(name: 'matches')]
class Mecz
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: 'integer')]
    #[Groups('mecz')]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'id_gospodarza', referencedColumnName: 'id', nullable: false)]
    #[Groups('mecz')]
    private ?Team $homeTeam = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'id_goscia', referencedColumnName: 'id', nullable: false)]
    #[Groups('mecz')]
    private ?Team $awayTeam = null;

    #[ORM\Column(name: 'data_meczu', type: 'datetime_immutable')]
    #[Groups('mecz')]
    private \DateTimeImmutable $matchDate;

    #[ORM\Column(name: 'wynik_gospodarza', type: 'integer', options: ['default' => 0])]
    #[Groups('mecz')]
    private int $homeScore = 0;

    #[ORM\Column(name: 'wynik_goscia', type: 'integer', options: ['default' => 0])]
    #[Groups('mecz')]
    private int $awayScore = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHomeTeam(): ?Team
    {
        return $this->homeTeam;
    }

    public function setHomeTeam(?Team $homeTeam): self
    {
        $this->homeTeam = $homeTeam;
        return $this;
    }

    public function getAwayTeam(): ?Team
    {
        return $this->awayTeam;
    }

    public function setAwayTeam(?Team $awayTeam): self
    {
        $this->awayTeam = $awayTeam;
        return $this;
    }

    public function getMatchDate(): \DateTimeImmutable
    {
        return $this->matchDate;
    }

    public function setMatchDate(\DateTimeImmutable $matchDate): self
    {
        $this->matchDate = $matchDate;
        return $this;
    }

    public function getHomeScore(): int
    {
        return $this->homeScore;
    }

    public function setHomeScore(int $homeScore): self
    {
        $this->homeScore = $homeScore;
        return $this;
    }

    public function getAwayScore(): int
    {
        return $this->awayScore;
    }

    public function setAwayScore(int $awayScore): self
    {
        $this->awayScore = $awayScore;
        return $this;
    }
}
