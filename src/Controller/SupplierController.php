<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SupplierController extends AbstractController
{
    #[Route('/suppliers', name: 'suppliers_index')]
public function index(): Response
{
    return $this->render('suppliers/index.html.twig');
}

}
