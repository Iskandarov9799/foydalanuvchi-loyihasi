<?php

namespace App\Controller;

use ApiPlatform\Validator\ValidatorInterface;
use App\Entity\User;
use App\Factory\UserFactory;
use App\Manager\UserManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class UserCreateAction extends AbstractController
{
    public function __construct(
        private ValidatorInterface $validator,
        private UserFactory $userFactory,
        private UserManager $userManager,
    ) {
    }

    public function __invoke(User $data): User
    {
        // Xato bo'lsa 422 qaytaradi, bazaga hech narsa yozilmaydi
        $this->validator->validate($data, ['groups' => ['Default', 'user:create']]);

        $user = $this->userFactory->create(
            $data->getEmail(),
            $data->getPlainPassword(),
            $data->getFullname(),
            $data->getSurname(),
            $data->getAge(),
        );
        $this->userManager->save($user);

        return $user;
    }
}
