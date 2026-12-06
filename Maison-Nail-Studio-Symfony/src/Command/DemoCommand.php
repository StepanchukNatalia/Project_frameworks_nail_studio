<?php
namespace App\Command;

use App\Entity\{User, Master, Service, ServiceCategory};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(name: 'app:demo', description: 'Add sample catalog and staff')]
class DemoCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasher
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $q = new Question('Choose a demo staff password (at least 8 characters): ');
        $q->setHidden(true);
        $q->setHiddenFallback(false);

        $password = $this->getHelper('question')->ask($input, $output, $q);

        if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72) {
            $output->writeln('Password must contain 8–72 bytes.');
            return Command::FAILURE;
        }

        // Services and categories
        foreach ([
            ['Манікюр', 'Класичний манікюр', '450', 45],
            ['Педикюр', 'Естетичний педикюр', '700', 60],
            ['Дизайн', 'Манікюр з покриттям', '850', 90],
            ['Манікюр', 'Японський манікюр', '650', 60],
            ['Педикюр', 'Педикюр з покриттям', '950', 90],
            ['Дизайн', 'Френч', '950', 100]
        ] as [$category, $name, $price, $duration]) {

            if ($this->em->getRepository(Service::class)->findOneBy(['name' => $name])) {
                continue;
            }

            $c = $this->em->getRepository(ServiceCategory::class)
                ->findOneBy(['name' => $category])
                ?? (new ServiceCategory())->setName($category);

            $this->em->persist($c);
            $this->em->flush();

            $this->em->persist(
                (new Service())
                    ->setName($name)
                    ->setDescription('Дбайлива обробка, акуратна форма та індивідуальний підхід.')
                    ->setPrice($price)
                    ->setDurationMinutes($duration)
                    ->setCategory($c)
            );
        }

        // Staff accounts
        foreach ([
            ['admin@example.test', 'Адміністратор', 'ROLE_ADMIN'],
            ['master@example.test', 'Олена', 'ROLE_MASTER'],
            ['master2@example.test', 'Анна', 'ROLE_MASTER']
        ] as [$email, $name, $role]) {

            $existingUser = $this->em->getRepository(User::class)
                ->findOneBy(['email' => $email]);

            // Update password for existing staff
            if ($existingUser) {
                $existingUser->setPassword(
                    $this->hasher->hashPassword($existingUser, $password)
                );

                $this->em->persist($existingUser);

                $output->writeln('Password updated: ' . $email);

                continue;
            }

            // Create new staff account
            $u = (new User())
                ->setName($name)
                ->setEmail($email)
                ->setRoles([$role]);

            $u->setPassword(
                $this->hasher->hashPassword($u, $password)
            );

            $this->em->persist($u);

            if ($role === 'ROLE_MASTER') {
                $this->em->persist(
                    (new Master())
                        ->setUser($u)
                        ->setPhone('0000000000')
                        ->setExperienceYears(4)
                        ->setSpecialization('Манікюр та педикюр')
                        ->setBio('Демонстраційний профіль')
                );
            }
        }

        // Website content
        foreach ([
            \App\Entity\GalleryItem::class => [
                ['Нюд', 'Молочні відтінки'],
                ['Френч', 'Лаконічна класика'],
                ['Теракота', 'Теплі акценти']
            ],
            \App\Entity\Review::class => [
                ['Демо-відгук', 'Приємна атмосфера та уважний сервіс.']
            ],
            \App\Entity\StudioFaq::class => [
                ['Як записатися?', 'Створіть акаунт та оберіть послугу, майстра і час.'],
                ['Як скасувати запис?', 'В особистому кабінеті до початку процедури.']
            ],
            \App\Entity\StudioContact::class => [
                ['Графік', 'Щодня 09:00–19:00 (демонстраційний графік)'],
                ['Контакт', 'studio@example.test (демонстраційна адреса)']
            ]
        ] as $class => $rows) {

            foreach ($rows as [$title, $body]) {
                if (!$this->em->getRepository($class)->findOneBy(['title' => $title])) {
                    $this->em->persist(
                        (new $class())
                            ->setTitle($title)
                            ->setBody($body)
                    );
                }
            }
        }

        $this->em->flush();

        $output->writeln('Demo data ready.');

        return Command::SUCCESS;
    }
}
