<?php

namespace App\Entity;

use App\Repository\GameRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GameRepository::class)]
class Game
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column]
    private ?int $playerCount = null;

    #[ORM\Column]
    private ?int $gameCount = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $types = null;

    #[ORM\Column]
    private array $editionHistory = [];

    #[ORM\Column]
    private array $gameGlobalValue = [];

    #[ORM\Column]
    private array $gamePlayerGlobalValue = [];

    #[ORM\Column]
    private array $gameParams = [];

    #[ORM\Column]
    private array $gameEventDemons = [];

    #[ORM\Column]
    private array $gameEventEvents = [];

    #[ORM\Column]
    private array $gameEventWithValueEvents = [];

    #[ORM\Column]
    private array $gameAssetsCard = [];

    #[ORM\Column]
    private array $gameAssetsGain = [];

    #[ORM\Column]
    private array $gameRoles = [];

    /**
     * @var Collection<int, Note>
     */
    #[ORM\OneToMany(targetEntity: Note::class, mappedBy: 'Game', orphanRemoval: true)]
    private Collection $notes;

    /**
     * @var Collection<int, Image>
     */
    #[ORM\OneToMany(targetEntity: Image::class, mappedBy: 'game')]
    private Collection $Images;

    public function __construct()
    {
        $this->notes = new ArrayCollection();
        $this->Images = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getPlayerCount(): ?int
    {
        return $this->playerCount;
    }

    public function setPlayerCount(int $playerCount): static
    {
        $this->playerCount = $playerCount;

        return $this;
    }

    public function getGameCount(): ?int
    {
        return $this->gameCount;
    }

    public function setGameCount(int $gameCount): static
    {
        $this->gameCount = $gameCount;

        return $this;
    }

    public function getTypes(): ?string
    {
        return $this->types;
    }

    public function setTypes(string $types): static
    {
        $this->types = $types;

        return $this;
    }

    public function getEditionHistory(): array
    {
        return $this->editionHistory;
    }

    public function setEditionHistory(array $editionHistory): static
    {
        $this->editionHistory = $editionHistory;

        return $this;
    }

    public function getGameGlobalValue(): array
    {
        return $this->gameGlobalValue;
    }

    public function setGameGlobalValue(array $gameGlobalValue): static
    {
        $this->gameGlobalValue = $gameGlobalValue;

        return $this;
    }

    public function getGamePlayerGlobalValue(): array
    {
        return $this->gamePlayerGlobalValue;
    }

    public function setGamePlayerGlobalValue(array $gamePlayerGlobalValue): static
    {
        $this->gamePlayerGlobalValue = $gamePlayerGlobalValue;

        return $this;
    }

    public function getGameParams(): array
    {
        return $this->gameParams;
    }

    public function setGameParams(array $gameParams): static
    {
        $this->gameParams = $gameParams;

        return $this;
    }

    public function getGameEventDemons(): array
    {
        return $this->gameEventDemons;
    }

    public function setGameEventDemons(array $gameEventDemons): static
    {
        $this->gameEventDemons = $gameEventDemons;

        return $this;
    }

    public function getGameEventEvents(): array
    {
        return $this->gameEventEvents;
    }

    public function setGameEventEvents(array $gameEventEvents): static
    {
        $this->gameEventEvents = $gameEventEvents;

        return $this;
    }

    public function getGameEventWithValueEvents(): array
    {
        return $this->gameEventWithValueEvents;
    }

    public function setGameEventWithValueEvents(array $gameEventWithValueEvents): static
    {
        $this->gameEventWithValueEvents = $gameEventWithValueEvents;

        return $this;
    }

    public function getGameAssetsCard(): array
    {
        return $this->gameAssetsCard;
    }

    public function setGameAssetsCard(array $gameAssetsCard): static
    {
        $this->gameAssetsCard = $gameAssetsCard;

        return $this;
    }

    public function getGameAssetsGain(): array
    {
        return $this->gameAssetsGain;
    }

    public function setGameAssetsGain(array $gameAssetsGain): static
    {
        $this->gameAssetsGain = $gameAssetsGain;

        return $this;
    }

    public function getGameRoles(): array
    {
        return $this->gameRoles;
    }

    public function setGameRoles(array $gameRoles): static
    {
        $this->gameRoles = $gameRoles;

        return $this;
    }

    /**
     * @return Collection<int, Note>
     */
    public function getNotes(): Collection
    {
        return $this->notes;
    }

    public function addNote(Note $note): static
    {
        if (!$this->notes->contains($note)) {
            $this->notes->add($note);
            $note->setGame($this);
        }

        return $this;
    }

    public function removeNote(Note $note): static
    {
        if ($this->notes->removeElement($note)) {
            // set the owning side to null (unless already changed)
            if ($note->getGame() === $this) {
                $note->setGame(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Image>
     */
    public function getImages(): Collection
    {
        return $this->Images;
    }

    public function addImage(Image $image): static
    {
        if (!$this->Images->contains($image)) {
            $this->Images->add($image);
            $image->setGame($this);
        }

        return $this;
    }

    public function removeImage(Image $image): static
    {
        if ($this->Images->removeElement($image)) {
            // set the owning side to null (unless already changed)
            if ($image->getGame() === $this) {
                $image->setGame(null);
            }
        }

        return $this;
    }
}
