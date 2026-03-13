<?php

namespace App\Controller;

use App\Entity\GeneratedPost;
use App\Service\OpenAIService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/generate', name: 'api_generate_')]
#[IsGranted('ROLE_USER')]
class PostGeneratorController extends AbstractController
{
    public function __construct(
        private OpenAIService $openAI,
        private EntityManagerInterface $em
    ) {}

    #[Route('/post', name: 'post', methods: ['POST'])]
    public function generatePost(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        // Récupère le profil de l'utilisateur connecté
        $user = $this->getUser();
        $profile = $user->getBusinessProfile();

        if (!$profile) {
            return $this->json(['error' => 'Profil entreprise non configuré'], 400);
        }

        $platform = $data['platform'] ?? 'instagram';

        // Génère les posts via OpenAI
        $result = $this->openAI->generatePost(
            $profile->getBusinessName(),
            $profile->getSector(),
            $profile->getTone(),
            $platform,
            $profile->getDescription()
        );

        // Sauvegarde les posts générés
        foreach ($result['posts'] as $postData) {
            $post = new GeneratedPost();
            $post->setContent($postData['content']);
            $post->setHashtags($postData['hashtags']);
            $post->setPlatform($platform);
            $post->setBusinessProfile($profile);
            $this->em->persist($post);
        }
        $this->em->flush();

        return $this->json($result);
    }
}
