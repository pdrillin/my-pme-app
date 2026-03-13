<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\GeneratedPostRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: GeneratedPostRepository::class)]
#[ApiResource]
class GeneratedPost
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'text')]
    #[Groups(['post:read'])]
    private string $content;

    #[ORM\Column(type: 'json')]
    #[Groups(['post:read'])]
    private array $hashtags = [];

    #[ORM\Column(length: 50)]
    #[Groups(['post:read'])]
    private string $platform; // instagram, facebook, google

    #[ORM\Column(nullable: true)]
    #[Groups(['post:read'])]
    private ?string $imageUrl = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['post:read'])]
    private ?\DateTimeImmutable $scheduledAt = null;

    #[ORM\Column]
    #[Groups(['post:read'])]
    private \DateTimeImmutable $createdAt;

    #[ORM\ManyToOne(inversedBy: 'generatedPosts')]
    #[ORM\JoinColumn(nullable: false)]
    private ?BusinessProfile $businessProfile = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getContent(): string { return $this->content; }
    public function setContent(string $content): static { $this->content = $content; return $this; }

    public function getHashtags(): array { return $this->hashtags; }
    public function setHashtags(array $hashtags): static { $this->hashtags = $hashtags; return $this; }

    public function getPlatform(): string { return $this->platform; }
    public function setPlatform(string $platform): static { $this->platform = $platform; return $this; }

    public function getImageUrl(): ?string { return $this->imageUrl; }
    public function setImageUrl(?string $imageUrl): static { $this->imageUrl = $imageUrl; return $this; }

    public function getScheduledAt(): ?\DateTimeImmutable { return $this->scheduledAt; }
    public function setScheduledAt(?\DateTimeImmutable $scheduledAt): static { $this->scheduledAt = $scheduledAt; return $this; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    public function getBusinessProfile(): ?BusinessProfile { return $this->businessProfile; }
    public function setBusinessProfile(?BusinessProfile $businessProfile): static { $this->businessProfile = $businessProfile; return $this; }
}
