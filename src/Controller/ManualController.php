<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ManualController extends AbstractController
{
    #[Route('/hello' , name: 'app _hello')]  
    public function hello(): Response
    {
        return new Response("Hello everybody!!");
    }
}