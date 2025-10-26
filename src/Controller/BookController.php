<?php

namespace App\Controller;

use App\Entity\Book;
use App\Entity\Author;
use App\Form\BookType;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

final class BookController extends AbstractController
{
    #[Route('/book', name: 'app_book')]
    public function index(): Response
    {
        return $this->render('book/index.html.twig', [
            'controller_name' => 'BookController',
        ]);
    }

     #[Route('/AfficheBook', name: 'app_AfficheBook')]
    public function AfficheBook (BookRepository $repository){

        // Récupérer tous les livres
        $books = $repository->findAll();

        // Récupérer les livres publiés
        $publishedBooks = $repository->findBy(['published' => true]);

        // Récupérer les livres non publiés
        $unpublishedBooks = $repository->findBy(['published' => false]);

        //Compter le nombre de livres publiés et non publiés
        $numPublishedBooks = count($publishedBooks);
        $numUnPublishedBooks = count($unpublishedBooks);

        return $this->render('book/Affiche.html.twig', [
            'book' => $books,
            'numPublishedBooks' => $numPublishedBooks,
            'numUnPublishedBooks' => $numUnPublishedBooks,
        ]);
    }
    
    #[Route('/addBook', name: 'app_addBook')]
public function addBook(Request $request, EntityManagerInterface $em): Response
{
    $book = new Book();
    $form = $this->createForm(BookType::class, $book);
    $form->add('ajouter', SubmitType::class, ['label' => 'Ajouter le livre']);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $author = $book->getAuthor();
        if ($author instanceof Author) {
            $author->addBook($book);
        }
        
        $em->persist($book);
        $em->flush();

        return $this->redirectToRoute('app_AfficheBook');
    }

    return $this->render('book/Add.html.twig', [
        'form' => $form->createView()
    ]);
}

    #[Route('/book/edit/{id}', name: 'app_editBook')]
    public function editBook(Request $request, EntityManagerInterface $em, $id): Response
    {
        $book = $em->getRepository(Book::class)->find($id);
        $form = $this->createForm(BookType::class, $book);
        $form->add('modifier', SubmitType::class, [
            'label' => 'Modifier le livre'
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($book);
            $em->flush();

            return $this->redirectToRoute('app_AfficheBook');
        }

        return $this->render('book/Add.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/book/delete/{id}', name: 'app_deleteBook')]
    public function deleteBook(EntityManagerInterface $em, $id): Response
    {
        $book = $em->getRepository(Book::class)->find($id);

        if ($book) {
            $em->remove($book);
            $em->flush();
        }

        return $this->redirectToRoute('app_AfficheBook');
    }

    #[Route('/book/{id}', name: 'app_showBook')]
    public function showBook(BookRepository $repository, $id): Response
    {
        $book = $repository->find($id);
        return $this->render('book/show.html.twig', [
            'book' => $book
        ]);
    }
}