<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class BookCopy
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    private string $inventoryNumber;

    #[ORM\Column(length: 50)]
    private string $condition;

    #[ORM\Column(length: 20)]
    private string $status = 'available'; // available, issued

    #[ORM\ManyToOne(targetEntity: Book::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Book $book;

    public function getId(): ?int { return $this->id; }
    public function getInventoryNumber(): string { return $this->inventoryNumber; }
    public function setInventoryNumber(string $inventoryNumber): self { $this->inventoryNumber = $inventoryNumber; return $this; }
    public function getCondition(): string { return $this->condition; }
    public function setCondition(string $condition): self { $this->condition = $condition; return $this; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): self { $this->status = $status; return $this; }
    public function getBook(): Book { return $this->book; }
    public function setBook(Book $book): self { $this->book = $book; return $this; }
}