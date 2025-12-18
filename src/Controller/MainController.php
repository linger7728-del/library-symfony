<?php
// src/Controller/MainController.php
namespace App\Controller;
use App\Entity\Reader;
use App\Entity\Loan;
use App\Entity\Fine;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Security;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(EntityManagerInterface $em): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }

        $roles = $this->getUser()->getRoles();
        if (in_array('ROLE_ADMIN', $roles) || in_array('ROLE_LIBRARIAN', $roles)) {
            return $this->render('admin/dashboard.html.twig');
        }

        // Для читателей: загрузи их данные
        $reader = $em->getRepository(Reader::class)->findOneBy(['email' => $this->getUser()->getEmail()]);
        $loans = $em->getRepository(Loan::class)->findBy(['reader' => $reader]);
        $fines = $em->getRepository(Fine::class)->findBy(['reader' => $reader]);

        return $this->render('reader/dashboard.html.twig', [
            'reader' => $reader,
            'loans' => $loans,
            'fines' => $fines,
        ]);
    }
}