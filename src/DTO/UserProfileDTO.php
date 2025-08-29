<?php

    namespace App\DTO;

    use Symfony\Component\Serializer\Annotation\Groups;

    /**
     * Data Transfer Object (DTO) for representing a user's profile.
     */
    class UserProfileDTO {
        /**
         * The unique identifier of the user.
         *
         * @var int
         * @Groups({"user:profile"})
         */
        #[Groups(['user:profile'])]
        public int $id;

        /**
         * The email address of the user.
         *
         * @var string
         * @Groups({"user:profile"})
         */
        #[Groups(['user:profile'])]
        public string $email;

        /**
         * The creation date and time of the user's profile.
         *
         * @var \DateTimeImmutable
         * @Groups({"user:profile"})
         */
        #[Groups(['user:profile'])]
        public \DateTimeImmutable $createdAt;

        /**
         * Constructor to initialize the UserProfileDTO.
         *
         * @param int $id The unique identifier of the user.
         * @param string $email The email address of the user.
         * @param \DateTimeImmutable $createdAt The creation date and time of the user's profile.
         */
        public function __construct(int $id, string $email, \DateTimeImmutable $createdAt) {
            $this->id = $id;
            $this->email = $email;
            $this->createdAt = $createdAt;
        }
    }