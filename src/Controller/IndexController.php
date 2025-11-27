<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Symfony\Component\Routing\Attribute\Route;

class IndexController extends AbstractController
{
    #[Route('/')]
    public function index(
        Request $request,
    ): Response
    {
        $session = $request->getSession();
        $count = $session->get('count', 0);

        return $this->render('base.html.twig', [
            'count' => $count,
        ]);
    }

    #[Route('/add')]
    public function add(
        Request $request,
        HubInterface $hub,
    ): Response
    {
        $session = $request->getSession();
        $count = $session->get('count', 0);

        $count++;
        $session->set('count', $count);

        $html = $this->renderView('base.html.twig', [
            'count' => $count,
        ]);
        $oneLineHtml = preg_replace('/\s+/', ' ', trim($html));
        $update = new Update(
            topics: ['update'], // The topic datastar listening
            data: sprintf('elements %s', $oneLineHtml),
            type: 'datastar-patch-elements',
        );
        $hub->publish($update);

        return new Response();
    }
}
