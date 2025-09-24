<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminReportsController extends AbstractController
{
    #[Route('/admin/reports', name: 'admin_reports')]
    public function index(): Response
    {
        return $this->render('admin/reports.html.twig');
    }
}
