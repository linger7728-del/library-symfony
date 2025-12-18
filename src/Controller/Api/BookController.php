<?php
// src/Controller/Api/BookController.php
namespace App\Controller\Api;

use App\Entity\Book;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

#[Route('/api/books')]
class BookController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_LIBRARIAN');
        $books = $this->getDoctrine()->getRepository(Book::class)->findAll();
        $data = [];
        foreach ($books as $book) {
            $data[] = [
                'id' => $book->getId(),
                'title' => $book->getTitle(),
                'isbn' => $book->getIsbn(),
                'year' => $book->getYear(),
                'author' => $book->getAuthor()->getFullName(),
            ];
        }
        return $this->json($data);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_LIBRARIAN');
        $data = json_decode($request->getContent(), true);

        $author = new \App\Entity\Author();
        $author->setFullName($data['author'] ?? 'Unknown');
        $author->setCountry('N/A');
        $author->setBiography('');
        $em->persist($author);

        $book = new Book();
        $book->setTitle($data['title']);
        $book->setIsbn($data['isbn']);
        $book->setYear($data['year']);
        $book->setAuthor($author);
        $em->persist($book);
        $em->flush();

        return $this->json(['id' => $book->getId()], 201);
    }
}