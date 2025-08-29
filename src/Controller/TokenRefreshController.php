<?php

namespace App\Controller;

use Gesdinet\JWTRefreshTokenBundle\Model\RefreshTokenManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class TokenRefreshController extends AbstractController
{
    public function __construct(
        private RefreshTokenManagerInterface $refreshTokenManager,
        private UserProviderInterface $userProvider,
        private JWTTokenManagerInterface $jwtManager
    ) {}

    #[Route('/api/token/refresh', name: 'api_token_refresh', methods: ['POST'])]
    public function refresh(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        $raw = $data['refresh_token'] ?? null;
        if (!$raw) {
            throw new BadRequestHttpException('Missing "refresh_token".');
        }

        $refresh = $this->refreshTokenManager->get($raw);
        if (!$refresh) {
            throw new UnauthorizedHttpException('Bearer', 'Invalid refresh token.');
        }

        $now = new \DateTimeImmutable();
        if ($refresh->getValid() && $refresh->getValid() < $now) {
            throw new UnauthorizedHttpException('Bearer', 'Refresh token expired.');
        }

        $userIdentifier = $refresh->getUsername();
        $user = $this->userProvider->loadUserByIdentifier($userIdentifier);

        $newJwt = $this->jwtManager->create($user);
        return $this->json(['token' => $newJwt], 200);
    }
}
