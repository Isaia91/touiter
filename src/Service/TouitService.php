<?php

namespace App\Service;

use App\Entity\Touit;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

/**
 * Service class for managing Touit entities.
 */
class TouitService
{
    /**
     * Constructor.
     *
     * @param EntityManagerInterface $em The entity manager for database operations.
     * @param ValidatorInterface $validator The validator for validating entities.
     */
    public function __construct(
        private EntityManagerInterface $em,
        private ValidatorInterface $validator
    ) {}

    /**
     * Retrieves a list of all Touit entities, sorted by creation date in descending order.
     *
     * @return Touit[] An array of Touit entities.
     */
    public function list(): array {
        return $this->em->getRepository(Touit::class)
        ->findBy([], ['createdAt' => 'DESC']);
    }

    /**
     * Retrieves a single Touit entity by its ID.
     *
     * @param int $id The ID of the Touit entity to retrieve.
     * @return Touit The Touit entity.
     * @throws NotFoundHttpException If the Touit entity is not found.
     */
    public function get(int $id): Touit {
        $touit = $this->em->getRepository(Touit::class)->find($id);
        if (!$touit) throw new NotFoundHttpException("Touit #$id not found");
        return $touit;
    }

    /**
     * Creates and persists a new Touit entity.
     *
     * @param Touit $touit The Touit entity to create.
     * @return Touit The created Touit entity.
     * @throws BadRequestHttpException If the Touit entity is invalid.
     */
    public function create(Touit $touit): Touit {
        $errors = $this->validator->validate($touit);
        if (count($errors) > 0) {
        throw new BadRequestHttpException((string) $errors);
        }
        $this->em->persist($touit);
        $this->em->flush();
        return $touit;
    }

    /**
     * Deletes a Touit entity by its ID.
     *
     * @param int $id The ID of the Touit entity to delete.
     * @return void
     * @throws NotFoundHttpException If the Touit entity is not found.
     */
    public function delete(int $id): void {
        $touit = $this->get($id);
        $this->em->remove($touit);
        $this->em->flush();
    }

    public function update(int $id, array $data, bool $partial = false): Touit
    {
        $touit = $this->get($id); // lève 404 si absent

        // PATCH = partiel ; PUT = complet (champs requis)
        if (!$partial) {
            if (!isset($data['contenu'], $data['author'])) {
                throw new BadRequestHttpException('Missing required fields (contenu, author)');
            }
        }

        if (array_key_exists('contenu', $data)) {
            $touit->setContenu((string)$data['contenu']);
        }
        if (array_key_exists('author', $data)) {
            $touit->setAuthor((string)$data['author']);
        }

        // Validation
        $errors = $this->validator->validate($touit);
        if (count($errors) > 0) {
            throw new BadRequestHttpException((string)$errors);
        }

        $this->em->flush();
        return $touit;
    }
}