<?php

namespace App\Controller;

use App\Repository\EventRepository; 
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EventController extends AbstractController
{
    #[Route('/events', name: 'app_event_index')]
    public function index(EventRepository $eventRepository): Response
    {
        $enabledCount = $eventRepository->countEnabledEvents();

        return $this->render('event/index.html.twig', [
            'enabled_event_count' => $enabledCount, 
        ]);
    }
}
