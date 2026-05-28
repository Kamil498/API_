<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Encoder\JWTEncoderInterface;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

#[OA\Tag(name: 'User Security', description: 'Rejestracja, logowanie i lista użytkowników')]
class UserSecurityController extends AbstractController
{
    #[Route('/register', name: 'user_register', methods: ['POST'])]
    #[OA\Post(
        path: '/register',
        summary: 'Rejestracja użytkownika',
        description: 'Tworzy nowego użytkownika z loginem, hasłem i opcjonalną rolą.',
        tags: ['User Security'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['login', 'password'],
                properties: [
                    new OA\Property(property: 'login', type: 'string', example: 'jan.kowalski'),
                    new OA\Property(property: 'password', type: 'string', example: 'Secret123!'),
                    new OA\Property(
                        property: 'role',
                        type: 'string',
                        example: 'ROLE_USER',
                        description: 'Opcjonalnie: ROLE_USER albo ROLE_ADMIN'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Użytkownik utworzony',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'user',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'login', type: 'string', example: 'jan.kowalski'),
                                new OA\Property(
                                    property: 'roles',
                                    type: 'array',
                                    items: new OA\Items(type: 'string'),
                                    example: ['ROLE_USER']
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Nieprawidłowe dane lub użytkownik już istnieje'
            ),
        ]
    )]
    public function register(
        EntityManagerInterface $manager,
        UserPasswordHasherInterface $hasher,
        Request $request
    ) {
        $content = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);

        if (!isset($content['login']) || !isset($content['password'])) {
            throw new BadRequestHttpException("Login or password missing");
        }

        $allowedRoles = [User::ROLE_USER, User::ROLE_ADMIN];
        $requestedRole = $content['role'] ?? User::ROLE_USER;

        if (!in_array($requestedRole, $allowedRoles, true)) {
            throw new BadRequestHttpException("Invalid role, allowed: ROLE_USER, ROLE_ADMIN");
        }

        $user = new User();
        $user->setLogin($content['login']);
        $user->setPassword($hasher->hashPassword($user, $content['password']));
        $user->setRoles([$requestedRole]);

        try {
            $manager->persist($user);
            $manager->flush();
        } catch (UniqueConstraintViolationException) {
            throw new BadRequestHttpException("User already exists");
        }

        return $this->json([
            'success' => true,
            'user' => [
                'id' => $user->getId(),
                'login' => $user->getLogin(),
                'roles' => $user->getRoles(),
            ],
        ], 201, [], ['groups' => ['admin', 'user']]);
    }

    #[Route('/login', name: 'login', methods: ['POST'])]
    #[OA\Post(
        path: '/login',
        summary: 'Logowanie użytkownika',
        description: 'Sprawdza login i hasło, a następnie zwraca JWT.',
        tags: ['User Security'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['login', 'password'],
                properties: [
                    new OA\Property(property: 'login', type: 'string', example: 'jan.kowalski'),
                    new OA\Property(property: 'password', type: 'string', example: 'Secret123!'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Token JWT wygenerowany',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'token', type: 'string', example: 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...')
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Brak danych, użytkownik nie istnieje lub błędne hasło'
            ),
        ]
    )]
    public function login(
        EntityManagerInterface $manager,
        UserPasswordHasherInterface $hasher,
        Request $request,
        JWTEncoderInterface $JWTEncoder
    ) {
        $content = json_decode($request->getContent(), true);

        if (!isset($content['login']) || !isset($content['password'])) {
            throw new BadRequestHttpException("Login or password missing");
        }

        $user = $manager
            ->getRepository(User::class)
            ->findOneBy(['login' => $content['login']]);

        if (!$user) {
            throw new BadRequestHttpException("User not found");
        }

        if (!$hasher->isPasswordValid($user, $content['password'])) {
            throw new BadRequestHttpException("Wrong password");
        }

        $exp = time() + 3600 * 24;

        $token = $JWTEncoder->encode([
            'login' => $user->getLogin(),
            'roles' => $user->getRoles(),
            'exp' => $exp,
        ]);

        return $this->json([
            'success' => true,
            'token' => $token,
        ]);
    }

    #[Route('/user/list', name: 'user_list', methods: ['GET'])]
    #[OA\Get(
        path: '/user/list',
        summary: 'Lista użytkowników',
        description: 'Zwraca listę wszystkich użytkowników.',
        tags: ['User Security'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista użytkowników',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        type: 'object',
                        properties: [
                            new OA\Property(property: 'id', type: 'integer', example: 1),
                            new OA\Property(property: 'login', type: 'string', example: 'jan.kowalski'),
                            new OA\Property(
                                property: 'roles',
                                type: 'array',
                                items: new OA\Items(type: 'string'),
                                example: ['ROLE_USER']
                            ),
                        ]
                    )
                )
            ),
        ]
    )]
    public function userList(EntityManagerInterface $manager)
    {
        $users = $manager->getRepository(User::class)->findAll();

        $data = [];

        foreach ($users as $user) {
            $data[] = [
                'id' => $user->getId(),
                'login' => $user->getLogin(),
                'roles' => $user->getRoles(),
            ];
        }

        return $this->json([$data]);
    }
}
