<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

use Symfony\Component\HttpFoundation\Request;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function home(): Response
    {
        return $this->redirectToRoute('dashboard');
    }

    #[Route('/dashboard', name: 'dashboard')]
    public function index(Request $request): Response
    {
        // Get role from query parameter for dynamic switching
        $role = $request->query->get('role', 'ROLE_ADMIN');
        $user = (object) [
            'username' => 'TestUser',
            'roles' => [$role]
        ];

        // Role-based dashboard
        if (in_array('ROLE_ADMIN', $user->roles)) {
            return $this->render('dashboard/admin.html.twig', ['user' => $user]);
        } elseif (in_array('ROLE_STAFF', $user->roles)) {
            return $this->render('dashboard/staff.html.twig', ['user' => $user]);
        } else {
            return $this->render('dashboard/customer.html.twig', ['user' => $user]);
        }
    }
}
