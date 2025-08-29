<?php

        namespace App\Controller;

        use App\Entity\Touit;
        use App\Service\TouitService;
        use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
        use Symfony\Component\HttpFoundation\Request;
        use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
        use Symfony\Component\Routing\Annotation\Route;
        use Symfony\Component\Serializer\SerializerInterface;

        /**
         * Controller for handling Touit-related API endpoints.
         */
        #[Route('/api/touits')]
        class TouitController extends AbstractController
        {
            /**
             * Constructor.
             *
             * @param TouitService $service The service for managing Touit entities.
             * @param SerializerInterface $serializer The serializer for handling JSON data.
             */
            public function __construct(
                private TouitService $service,
                private SerializerInterface $serializer
            ) {}

            /**
             * Retrieves a list of all Touit entities.
             *
             * @return \Symfony\Component\HttpFoundation\JsonResponse The JSON response containing the list of Touits.
             */
            #[Route('', methods:['GET'])]
            public function list() {
                return $this->json($this->service->list(), 200);
            }

            /**
             * Retrieves a single Touit entity by its ID.
             *
             * @param int $id The ID of the Touit entity to retrieve.
             * @return \Symfony\Component\HttpFoundation\JsonResponse The JSON response containing the Touit entity.
             */
            #[Route('/{id}', methods:['GET'])]
            public function getOne(int $id) {
                return $this->json($this->service->get($id), 200);
            }

            /**
             * Creates a new Touit entity.
             *
             * @param Request $request The HTTP request containing the Touit data in JSON format.
             * @return \Symfony\Component\HttpFoundation\JsonResponse The JSON response containing the created Touit entity.
             * @throws BadRequestHttpException If the request data is invalid.
             */
            #[Route('', methods: ['POST'])]
            public function create(Request $request)
            {
                $json = $request->getContent();
                $touit = $this->serializer->deserialize($json, Touit::class, 'json');
                $saved = $this->service->create($touit);
                return $this->json($saved, 201);
            }

            /**
             * Deletes a Touit entity by its ID.
             *
             * @param int $id The ID of the Touit entity to delete.
             * @return \Symfony\Component\HttpFoundation\JsonResponse The JSON response indicating the deletion was successful.
             */
            #[Route('/{id}', methods:['DELETE'])]
            public function delete(int $id) {
                $this->service->delete($id);
                return $this->json(null, 204);
            }

            #[Route('/modif/{id}', methods:['PUT'])]
            public function put(int $id, Request $request)
            {
                $json = $request->getContent();
                if (!$json) throw new BadRequestHttpException('Empty body');

                $data = json_decode($json, true);
                if (!is_array($data)) throw new BadRequestHttpException('Invalid JSON');

                $updated = $this->service->update($id, $data, partial:false);
                return $this->json($updated, 200);
            }
        }