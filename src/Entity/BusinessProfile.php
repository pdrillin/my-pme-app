<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\BusinessProfileRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: BusinessProfileRepository::class)]
#[ApiResource]
class BusinessProfile
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['profile:read', 'user:read'])]
    private string $businessName;

    #[ORM\Column(length: 100)]
    #[Groups(['profile:read', 'user:read'])]
    private string $sector; // restaurant, coiffeur, artisan...

    #[ORM\Column(length: 50)]
    #[Groups(['profile:read', 'user:read'])]
    private string $tone; // pro, sympa, dynamique

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['profile:read', 'user:read'])]
    private ?string $description = null;

    #[ORM\OneToOne(inversedBy: 'businessProfile')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\OneToMany(mappedBy: 'businessProfile', targetEntity: GeneratedPost::class, cascade: ['persist', 'remove'])]
    private Collection $generatedPosts;

    public function __construct()
    {
        $this->generatedPosts = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getBusinessName(): string { return $this->businessName; }
    public function setBusinessName(string $businessName): static { $this->businessName = $businessName; return $this; }

    public function getSector(): string { return $this->sector; }
    public function setSector(string $sector): static { $this->sector = $sector; return $this; }

    public function getTone(): string { return $this->tone; }
    public function setTone(string $tone): static { $this->tone = $tone; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): static { $this->user = $user; return $this; }

    public function getGeneratedPosts(): Collection { return $this->generatedPosts; }
}
