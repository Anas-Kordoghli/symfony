<?php

namespace App\Controller;

use App\Form\AuthorType;
use App\Entity\Author;
use App\Repository\AuthorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\EntityManagerInterface;



final class AuthorController extends AbstractController
{
    #[Route('/author', name: 'app_author')]
    public function index(): Response
    {
        return $this->render('author/index.html.twig', [
            'controller_name' => 'AuthorController',
        ]);
    }
    #[Route('/showAuthor/{name}', name: 'showAuthor')]
    public function showAuthor($name): Response
    {
        return $this->render('author/show.html.twig', [
            'author_name' => $name,
        ]);
    }

    #[Route('/showlist', name: 'showlist')]
    public function list()
    {$authors = array(
        array('id' => 1, 'picture' => '/images/victor hugo.jpg','username' => 'Victor Hugo', 'email' =>
            'victor.hugo@gmail.com ', 'nb_books' => 100),
         array('id' => 2, 'picture' => '/images/william shikspear.jpg','username' => ' William Shakespeare', 'email' => 
            ' william.shakespeare@gmail.com', 'nb_books' => 200 ),
        array('id' => 3, 'picture' => '/images/taha hsin.jpg','username' => 
            'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300),
    );
    return $this->render('author/list.html.twig', [
            'authors' => $authors,
        ]);
    }
    #[Route('/author/{id}', name: 'author_details',requirements: ['id' => '\d+'])]
    public function authorDetails( $id): Response
    {$authors = [
        1 => ['id' => 1, 'picture' => '/images/victor hugo.jpg','username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com', 'nb_books' => 100],
        2 => ['id' => 2, 'picture' => '/images/william shikspear.jpg','username' => 'William Shakespeare', 'email' => 'william.shakespeare@gmail.com', 'nb_books' => 200],
        3 => ['id' => 3, 'picture' => '/images/taha hsin.jpg','username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300],
    ];
    $author = $authors[$id] ?? null;

    if (!$author) {
        throw $this->createNotFoundException("Auteur introuvable !");
    }

    return $this->render('author/showAuthor.html.twig', [
        'author' => $author,
    ]);
    }
    
    // CRUD 
   
    #[Route('/author/Affiche', name: 'app_AfficheAuthor')]
    public function Affiche(Request $request, AuthorRepository $repository): Response
    {
        // 1. Récupérer les valeurs brutes de l'URL
        $minRaw = $request->query->get('min');
        $maxRaw = $request->query->get('max');

        // 2. CORRECTION : Nettoyer les valeurs.
        // Si la valeur est une chaîne vide "" ou n'existe pas (null), on la transforme en 'null'.
        // Sinon, on la transforme en entier (int).
        $min = ($minRaw === '' || $minRaw === null) ? null : (int)$minRaw;
        $max = ($maxRaw === '' || $maxRaw === null) ? null : (int)$maxRaw;

        // 3. On envoie les données "propres" (int ou null) au Repository
        $authors = $repository->searchByBookCount($min, $max);

        return $this->render('author/Affiche.html.twig', [
            'author' => $authors,
        ]);
    }


    #[Route('/addStatic', name: 'app_addstatic')]
    public function addStatic(EntityManagerInterface $mr): Response
    {
        // préparation de l'objet
         $author = new Author();
         $author->setUsername('test');
         $author->setEmail('test@gmail.com');

        // ajout de l'objet dans la BDD
        $mr->persist($author); // prépare l’insertion
        $mr->flush(); // exécute la requête SQL 

        return $this->redirectToRoute('app_AfficheAuthor'); 
    }

    #[Route('/details/{id}', name: 'author_detailAuthor')]
    public function getAuthor(AuthorRepository $authRepo, $id): Response
    {
        $author = $authRepo->find($id);

        if (!$author) {
            throw $this->createNotFoundException('Auteur introuvable');
        }

         return $this->render('author/showAuthor.html.twig', [
            'author' => $author,   // variable envoyée sous le même nom
    ]);
}


    #[Route('/add', name: 'app_add')]
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);
        $form->add('Ajouter', SubmitType::class);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($author);
            $em->flush();
            return $this->redirectToRoute('app_AfficheAuthor');
        }

        return $this->render('author/Add.html.twig', [
            'authorForm' => $form->createView(),
        ]);
    }

    #[Route('/edit/{id}', name: 'app_edit')]
    public function edit(EntityManagerInterface $mr, Request $request, $id): Response
    {
       
        $author = new Author();;

         // get author By id to be updated
        $author = $mr->getRepository(Author::class)->find($id);
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            $mr->persist($author);
            $mr->flush();
            return $this->redirectToRoute('app_AfficheAuthor');
        }


        return $this->render('author/Add.html.twig', [ 
            'authorForm' => $form->createView(),
            'edit' => true, // optionnel pour savoir qu’on est en édition
            'f' => $form->createView() 
            ]);
    }

    #[Route('/delete/{id}', name: 'app_delete')]
    public function delete(EntityManagerInterface $mr, $id): Response
    {
        $author = $mr->getRepository(Author::class)->find($id);
        $mr->remove($author);
        $mr->flush();

        return $this->redirectToRoute('app_AfficheAuthor');
    }

    
    #[Route('/author/deleteNoBooks', name: 'app_deleteAuthorsWithNoBooks', methods: ['POST'])]
    public function deleteAuthorsWithNoBooks(AuthorRepository $repository): Response
    {
        $deleted = $repository->deleteAuthorsWithNoBooks();

        $this->addFlash('success', "$deleted auteurs supprimés (sans livres).");
        return $this->redirectToRoute('app_AfficheAuthor');
    }

    
    

}
