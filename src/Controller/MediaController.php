<?php

namespace App\Controller;

use App\Repository\GeneratedPostRepository;
use App\Service\PexelsService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/api', name: 'api_media_')]
#[IsGranted('ROLE_USER')]
class MediaController extends AbstractController
{
    public function __construct(
        private GeneratedPostRepository $postRepository,
        private EntityManagerInterface $em,
        private SluggerInterface $slugger,
        private PexelsService $pexels
    ) {}

    #[Route('/posts/{id}/upload-image', name: 'upload_image', methods: ['POST'])]
    public function uploadImage(int $id, Request $request): JsonResponse
    {
        $post = $this->postRepository->find($id);

        if (!$post) {
            return $this->json(['error' => 'Post introuvable'], 404);
        }

        // Vérifie que le post appartient à l'utilisateur connecté
        if ($post->getBusinessProfile()->getUser() !== $this->getUser()) {
            return $this->json(['error' => 'Accès refusé'], 403);
        }

        $file = $request->files->get('image');

        if (!$file) {
            return $this->json(['error' => 'Aucun fichier envoyé'], 400);
        }

        $mimeType = $file->getMimeType();
        if (!in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'])) {
            return $this->json(['error' => 'Format non supporté. Utilisez JPG, PNG, WEBP ou GIF'], 400);
        }

        if ($file->getSize() > 5 * 1024 * 1024) {
            return $this->json(['error' => 'Fichier trop volumineux (max 5 Mo)'], 400);
        }

        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $this->slugger->slug($originalFilename);
        $newFilename = $safeFilename . '-' . uniqid() . '.' . $file->guessExtension();

        $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/posts';

        $file->move($uploadDir, $newFilename);

        $imageUrl = '/uploads/posts/' . $newFilename;
        $post->setImageUrl($imageUrl);
        $this->em->flush();

        return $this->json([
            'imageUrl' => $imageUrl,
            'message'  => 'Image uploadée avec succès',
        ]);
    }

    #[Route('/pexels/suggestions', name: 'pexels_suggestions', methods: ['GET'])]
    public function pexelsSuggestions(Request $request): JsonResponse
    {
        $query = $request->query->get('query', '');

        if (empty($query)) {
            return $this->json(['error' => 'Le paramètre "query" est requis'], 400);
        }

        $photos = $this->pexels->searchPhotos($query, 3);

        return $this->json(['photos' => $photos]);
    }
}