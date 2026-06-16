<?php

namespace App\Controller;

use App\Entity\Language;
use App\Repository\LanguageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class LanguageController extends AbstractController
{
    #[Route('/api/languages', name: 'language_list', methods: ['GET'])]
    public function index(LanguageRepository $repo): JsonResponse {
        return $this->json($repo->findAll());
    }

    #[Route('/api/languages', name: 'language_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse {
        $data = json_decode($request->getContent(), true);
        $lang = new Language();
        $lang->setName($data['name']);
        $lang->setCode($data['code']);
        $em->persist($lang);
        $em->flush();
        return $this->json($lang, 201);
    }

    #[Route('/api/languages/{id}', name: 'language_show', methods: ['GET'])]
    public function show(Language $lang): JsonResponse {
        return $this->json($lang);
    }

    #[Route('/api/languages/{id}', name: 'language_update', methods: ['PATCH'])]
    public function update(Request $request, Language $lang, EntityManagerInterface $em): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if (isset($data['name'])) $lang->setName($data['name']);
        if (isset($data['code'])) $lang->setCode($data['code']);
        $em->flush();
        return $this->json($lang);
    }

    #[Route('/api/languages/{id}', name: 'language_delete', methods: ['DELETE'])]
    public function delete(Language $lang, EntityManagerInterface $em): JsonResponse {
        $em->remove($lang);
        $em->flush();
        return $this->json(null, 204);
    }
}
