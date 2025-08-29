<?php
namespace App\DataFixtures;

use App\Entity\Touit;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

//Fixtures to load some initial Touit data (fake data) into the database
class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $om): void
    {
        foreach ([
                     ['Bf6 sera meilleur que BO7!','Vérité'],
                     ['Ceci est un touit','John Doe'],
                     ['Dua Lipa > Caca de Armas','Truth']
                 ] as [$contenu,$author]) {
            $t = new Touit(); $t->setContenu($contenu); $t->setAuthor($author);
            $om->persist($t);
        }

        // --- Users (pour JWT)
        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setPassword($this->hasher->hashPassword($admin, 'adminpass'));
        $om->persist($admin);

        $user = new User();
        $user->setEmail('test@example.com');
        $user->setPassword($this->hasher->hashPassword($user, 'testpass'));
        $om->persist($user);

        $om->flush();
    }
}
