<?php

namespace App\Entity;

use App\Enum\DealershipRoleEnum;
use App\Repository\DealerApplicationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Tracks the role of one user as a Dealer or Share in a Dealership.
 *
 * Can be either MAIN -OR- SHARE of a Dealership.
 * TODO: Add a setter-side and database-side uniqueness check that a dealer application can either be MAIN or SHARE.
 */
#[ORM\Entity(repositoryClass: DealerApplicationRepository::class)]
class Dealer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var User|null The user who is the Dealer or Share.
     */
    #[ORM\ManyToOne(inversedBy: 'dealers')]
    private ?User $user = null;

    /**
     * @var Dealership|null The dealership where this application is the MAIN.
     */
    #[ORM\OneToOne(mappedBy: 'mainDealer', cascade: ['persist', 'remove'])]
    private ?Dealership $mainOfDealership = null;

    /**
     * @var Dealership|null The dealership where this application is a SHARE.
     */
    #[ORM\ManyToOne(inversedBy: 'shareDealers')]
    #[Assert\Expression('!this.getMainOfDealership() or !this.getShareDealership()', message: 'dealer.only_main_or_share')]
    private ?Dealership $shareOfDealership = null;

    /**
     * @var PublicProfile|null The public profile representing this dealer.
     */
    #[ORM\ManyToOne(inversedBy: 'dealers')]
    private ?PublicProfile $publicProfile = null;

    /**
     * @var string|null The official name of the dealer, as printed e.g. on a badge.
     */
    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 60)]
    private ?string $name = null;

    /**
     * @var mixed|null List of URLs of websites/galleries/portfolios of the dealer.
     */
    #[ORM\Column(type: Types::JSONB, nullable: true)]
    #[Assert\Count(max: 3, maxMessage: 'dealer.websites.max')]
    #[Assert\All([
        new Assert\Url(),
        new Assert\NotBlank(),
    ])]
    private mixed $websites = null;

    /**
     * @var string|null Description of the merchandise/services sold by the dealer.
     */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $merchandise = null;

    /**
     * @var string|null Explanation about intended resale of merchandise/services.
     */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\When(
        expression: '!this.isNoResale()',
        constraints: new Assert\NotBlank(message: 'dealer.resale.should_fill'),
        otherwise: new Assert\Blank(message: 'dealer.resale.should_be_blank'),
    )]
    private ?string $resale = null;

    /**
     * @var bool Declaration that no resale of merchandise/services is intended.
     */
    #[ORM\Column]
    private bool $noResale = false;

    /**
     * @var string|null Optional comments by the dealer.
     */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 2000)]
    private ?string $comments = null;

    /**
     * @var \DateTimeImmutable|null Timestamp when the Terms of Service were agreed to.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $tosAgreedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return string Verbose display of Dealer, mainly for admin.
     */
    public function __toString(): string
    {
        return sprintf('%s (#%d)', $this->getName(), $this->getId());
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getMainOfDealership(): ?Dealership
    {
        return $this->mainOfDealership;
    }

    public function setMainOfDealership(?Dealership $mainOfDealership): static
    {
        // unset the owning side of the relation if necessary
        if ($mainOfDealership === null && $this->mainOfDealership !== null) {
            $this->mainOfDealership->setMainDealer(null);
        }

        // set the owning side of the relation if necessary
        if ($mainOfDealership !== null && $mainOfDealership->getMainDealer() !== $this) {
            $mainOfDealership->setMainDealer($this);
        }

        $this->mainOfDealership = $mainOfDealership;

        return $this;
    }

    public function getShareOfDealership(): ?Dealership
    {
        return $this->shareOfDealership;
    }

    public function setShareOfDealership(?Dealership $shareOfDealership): static
    {
        $this->shareOfDealership = $shareOfDealership;

        return $this;
    }

    /**
     * @return Dealership|null The dealership associated with this application.
     *                         In the invalid case of multiple association, the main dealership is returned.
     */
    public function getDealership(): ?Dealership
    {
        return $this->mainOfDealership ?? $this->shareOfDealership;
    }

    /**
     * @return DealershipRoleEnum The role within this dealership.
     *                            In the invalid case of multiple association, MainDealer is returned.
     */
    public function getRole(): DealershipRoleEnum
    {
        if ($this->mainOfDealership !== null) {
            return DealershipRoleEnum::MainDealer;
        }
        if ($this->shareOfDealership !== null) {
            return DealershipRoleEnum::ShareDealer;
        }

        return DealershipRoleEnum::Unassigned;
    }

    public function getPublicProfile(): ?PublicProfile
    {
        return $this->publicProfile;
    }

    public function setPublicProfile(?PublicProfile $publicProfile): static
    {
        $this->publicProfile = $publicProfile;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getWebsites(): mixed
    {
        return $this->websites;
    }

    public function setWebsites(mixed $websites): static
    {
        $this->websites = $websites;

        return $this;
    }

    public function getMerchandise(): ?string
    {
        return $this->merchandise;
    }

    public function setMerchandise(?string $merchandise): static
    {
        $this->merchandise = $merchandise;

        return $this;
    }

    public function getResale(): ?string
    {
        return $this->resale;
    }

    public function setResale(?string $resale): static
    {
        $this->resale = $resale;

        return $this;
    }

    public function isNoResale(): bool
    {
        return $this->noResale;
    }

    public function setNoResale(bool $noResale): static
    {
        $this->noResale = $noResale;

        return $this;
    }

    public function getComments(): ?string
    {
        return $this->comments;
    }

    public function setComments(?string $comments): static
    {
        $this->comments = $comments;

        return $this;
    }

    public function getTosAgreedAt(): ?\DateTimeImmutable
    {
        return $this->tosAgreedAt;
    }

    public function setTosAgreedAt(?\DateTimeImmutable $tosAgreedAt): static
    {
        $this->tosAgreedAt = $tosAgreedAt;

        return $this;
    }
}
