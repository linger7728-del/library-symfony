<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Loan
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Reader::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Reader $reader;

    #[ORM\ManyToOne(targetEntity: BookCopy::class)]
    #[ORM\JoinColumn(nullable: false)]
    private BookCopy $bookCopy;

    #[ORM\Column(type: 'date')]
    private \DateTimeInterface $issueDate;

    #[ORM\Column(type: 'date')]
    private \DateTimeInterface $dueDate;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $returnDate = null;

    public function getId(): ?int { return $this->id; }
    public function getReader(): Reader { return $this->reader; }
    public function setReader(Reader $reader): self { $this->reader = $reader; return $this; }
    public function getBookCopy(): BookCopy { return $this->bookCopy; }
    public function setBookCopy(BookCopy $bookCopy): self { $this->bookCopy = $bookCopy; return $this; }
    public function getIssueDate(): \DateTimeInterface { return $this->issueDate; }
    public function setIssueDate(\DateTimeInterface $issueDate): self { $this->issueDate = $issueDate; return $this; }
    public function getDueDate(): \DateTimeInterface { return $this->dueDate; }
    public function setDueDate(\DateTimeInterface $dueDate): self { $this->dueDate = $dueDate; return $this; }
    public function getReturnDate(): ?\DateTimeInterface { return $this->returnDate; }
    public function setReturnDate(?\DateTimeInterface $returnDate): self { $this->returnDate = $returnDate; return $this; }
}