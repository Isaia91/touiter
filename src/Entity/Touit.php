<?php
    namespace App\Entity;

    use Doctrine\ORM\Mapping as ORM;
    use Symfony\Component\Validator\Constraints as Assert;

    /**
     * Entity class representing a Touit.
     *
     * @ORM\Entity
     */
    #[ORM\Entity]
    class Touit
    {
        /**
         * The unique identifier of the Touit.
         *
         * @var int|null
         * @ORM\Id
         * @ORM\GeneratedValue
         * @ORM\Column(type="integer")
         */
        #[ORM\Id, ORM\GeneratedValue, ORM\Column(type:"integer")]
        private ?int $id = null;

        /**
         * The content of the Touit.
         *
         * @var string
         * @ORM\Column(length=160)
         * @Assert\NotBlank
         * @Assert\Length(max=160)
         */
        #[ORM\Column(length:160)]
        #[Assert\NotBlank, Assert\Length(max:160)]
        private string $contenu;

        /**
         * The author of the Touit.
         *
         * @var string
         * @ORM\Column(length=255)
         * @Assert\NotBlank
         * @Assert\Length(max=255)
         */
        #[ORM\Column(length:255)]
        #[Assert\NotBlank, Assert\Length(max:255)]
        private string $author;

        /**
         * The creation date and time of the Touit.
         *
         * @var \DateTimeImmutable
         * @ORM\Column(type="datetime_immutable")
         */
        #[ORM\Column(type:"datetime_immutable")]
        private \DateTimeImmutable $createdAt;

        /**
         * Constructor to initialize the creation date.
         */
        public function __construct() {
            $this->createdAt = new \DateTimeImmutable();
        }

        /**
         * Gets the ID of the Touit.
         *
         * @return int|null The ID of the Touit.
         */
        public function getId(): ?int
        {
            return $this->id;
        }

        /**
         * Gets the content of the Touit.
         *
         * @return string The content of the Touit.
         */
        public function getContenu(): string
        {
            return $this->contenu;
        }

        /**
         * Sets the content of the Touit.
         *
         * @param string $contenu The content to set.
         * @return self
         */
        public function setContenu(string $contenu): self
        {
            $this->contenu = $contenu;

            return $this;
        }

        /**
         * Gets the author of the Touit.
         *
         * @return string The author of the Touit.
         */
        public function getAuthor(): string
        {
            return $this->author;
        }

        /**
         * Sets the author of the Touit.
         *
         * @param string $author The author to set.
         * @return self
         */
        public function setAuthor(string $author): self
        {
            $this->author = $author;

            return $this;
        }

        /**
         * Gets the creation date and time of the Touit.
         *
         * @return \DateTimeImmutable The creation date and time.
         */
        public function getCreatedAt(): \DateTimeImmutable
        {
            return $this->createdAt;
        }
    }