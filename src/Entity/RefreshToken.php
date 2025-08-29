<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Gesdinet\JWTRefreshTokenBundle\Entity\RefreshToken as BaseRefreshToken;

/**
 * Entité représentant un jeton de rafraîchissement.
 *
 * Cette classe étend la classe de base `RefreshToken` fournie par le bundle
 * Gesdinet\JWTRefreshTokenBundle pour gérer les jetons de rafraîchissement.
 *
 * @ORM\Entity
 * @ORM\Table(name="refresh_tokens")
 */
#[ORM\Entity]
#[ORM\Table(name: 'refresh_tokens')]
class RefreshToken extends BaseRefreshToken
{
}