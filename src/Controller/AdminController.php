<?php
// src/Controller/AdminController.php
namespace App\Controller;

use App\Entity\Book;
use App\Entity\Reader;
use App\Form\BookType;
use App\Form\ReaderType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('/books', name: 'admin_books')]
    public function books(EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_LIBRARIAN');
        $books = $em->getRepository(Book::class)->findAll();
        return $this->render('admin/books.html.twig', ['books' => $books]);
    }

    #[Route('/books/new', name: 'admin_books_new')]
    public function newBook(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_LIBRARIAN');
        $book = new Book();
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Простой пример: создаём автора на лету
            $authorName = $form->get('author')->getData();
            $author = new \App\Entity\Author();
            $author->setFullName($authorName);
            $author->setCountry('Не указано');
            $author->setBiography('');
            $em->persist($author);
            $book->setAuthor($author);

            $em->persist($book);
            $em->flush();
            return $this->redirectToRoute('admin_books');
        }

        return $this->render('admin/book_form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/readers', name: 'admin_readers')]
    public function readers(EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_LIBRARIAN');
        $readers = $em->getRepository(Reader::class)->findAll();
        return $this->render('admin/readers.html.twig', ['readers' => $readers]);
    }

    #[Route('/readers/new', name: 'admin_readers_new')]
    public function newReader(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_LIBRARIAN');
        $reader = new Reader();
        $form = $this->createForm(ReaderType::class, $reader);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($reader);
            $em->flush();
            return $this->redirectToRoute('admin_readers');
        }

        return $this->render('admin/reader_form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/loans', name: 'admin_loans')]
    public function loans(EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_LIBRARIAN');
        $loans = $em->getRepository(Loan::class)->findAll();
        return $this->render('admin/loans.html.twig', ['loans' => $loans]);
    }

    #[Route('/fines', name: 'admin_fines')]
    public function fines(EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_LIBRARIAN');
        $fines = $em->getRepository(Fine::class)->findBy([], ['createdAt' => 'DESC']);
        return $this->render('admin/fines.html.twig', ['fines' => $fines]);
    }

    #[Route('/fines/new', name: 'admin_fines_new')]
    public function newFine(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_LIBRARIAN');

        if ($request->isMethod('POST')) {
            $data = $request->request;
            $readerId = $data->get('reader_id');
            $amount = $data->get('amount');
            $reason = $data->get('reason');

            $reader = $em->getRepository(Reader::class)->find($readerId);
            if (!$reader) {
                throw $this->createNotFoundException('Читатель не найден');
            }

            $fine = new Fine();
            $fine->setReader($reader);
            $fine->setAmount((float)$amount);
            $fine->setReason($reason);
            $fine->setStatus('unpaid');

            $em->persist($fine);
            $em->flush();

            return $this->redirectToRoute('admin_fines');
        }

        $readers = $em->getRepository(Reader::class)->findAll();
        return $this->render('admin/fine_form.html.twig', ['readers' => $readers]);
    }
}