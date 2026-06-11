<?php

namespace App\Controller;

use App\Entity\Project;
use App\Repository\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/projects')]
#[IsGranted('ROLE_USER')]
class ProjectController extends AbstractController
{
    #[Route('/', name: 'app_projects_index')]
    public function index(ProjectRepository $projectRepository): Response
    {
        $user = $this->getUser();
        
        return $this->render('projects/index.html.twig', [
            'projects' => $user->getProjects(),
        ]);
    }

    #[Route('/new', name: 'app_project_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $name = $request->request->get('name');
            $description = $request->request->get('description');

            if (!$name) {
                $this->addFlash('error', 'Le nom du projet est requis');
                return $this->redirectToRoute('app_project_new');
            }

            $project = new Project();
            $project->setName($name);
            $project->setDescription($description);
            $project->setCreatedAt(new \DateTime());
            $project->setUser($this->getUser());

            $em->persist($project);
            $em->flush();

            $this->addFlash('success', 'Projet créé avec succès');
            return $this->redirectToRoute('app_dashboard');
        }

        return $this->render('projects/new.html.twig');
    }

    #[Route('/{id}', name: 'app_project_show')]
    public function show(Project $project): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        
        if ($project->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('projects/show.html.twig', [
            'project' => $project,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_project_delete')]
    public function delete(Project $project, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        
        if ($project->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $em->remove($project);
        $em->flush();

        $this->addFlash('success', 'Projet supprimé avec succès');
        return $this->redirectToRoute('app_dashboard');
    }
}
