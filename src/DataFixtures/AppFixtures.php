<?php
// src/DataFixtures/AppFixtures.php
namespace App\DataFixtures;

use App\Entity\Author;
use App\Entity\Book;
use App\Entity\Reader;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        // Пользователи
        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setRoles(['ROLE_ADMIN', 'ROLE_LIBRARIAN']); // Даем права админа и библиотекаря
        $admin->setPassword($this->hasher->hashPassword($admin, 'password'));
        $manager->persist($admin);

        $librarian = new User();
        $librarian->setEmail('librarian@example.com');
        $librarian->setRoles(['ROLE_LIBRARIAN']);
        $librarian->setPassword($this->hasher->hashPassword($librarian, 'password'));
        $manager->persist($librarian);

        $readerUser = new User();
        $readerUser->setEmail('reader@example.com');
        $readerUser->setRoles(['ROLE_READER']);
        $readerUser->setPassword($this->hasher->hashPassword($readerUser, 'password'));
        $manager->persist($readerUser);

        // Автор
        $author = new Author();
        $author->setFullName('Джордж Оруэлл');
        $author->setCountry('Великобритания');
        $author->setBiography('Автор "1984" и "Скотного двора"');
        $manager->persist($author);

        // Книга
        $book = new Book();
        $book->setTitle('1984');
        $book->setIsbn('978-0-452-28423-4');
        $book->setYear(1949);
        $book->setAuthor($author);
        $manager->persist($book);

        // Читатель
        $reader = new Reader();
        $reader->setFullName('Анна Иванова');
        $reader->setLibraryCardNumber('CARD-001');
        $reader->setEmail('anna@example.com');
        $reader->setPhone('+79001234567');
        $manager->persist($reader);

        $manager->flush();
    }
}