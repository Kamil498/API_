<?php

namespace App\Controller;

use App\Entity\Team;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Messenger\Transport\Serialization\SerializerInterface;
use Symfony\Component\Routing\Attribute\Route;

class TeamController
{
    #[Route('/api/team', name: 'team', methods: ['POST'])]
    public function team(EntityManagerInterface $manager, Request $request){
        $content=json_decode($request->getContent(),true);

        if(!isset($content->name)){
            throw new BadRequestHttpException('Missing name');
        }

        $team=new Team();
        $team
            ->setName($content->name)
        ;

        $manager->persist($team);
        $manager->flush();

        return $this->json($team);

    }

    #[Route('/api/team/list', name: 'teams', methods: ['GET'])]
    public function list(EntityManagerInterface $manager,SerializerInterface $serializer){

        $teams=$manager->getRepository(Team::class)->findAll();

        $wyswietl=$serializer->serializer($teams);

        return $this->json($wyswietl, 200);
    }

    #[Route('/api/team/{id}', name: 'team', methods: ['DELETE'])]
    public function delete(EntityManagerInterface $manager, int $id){

        $team=$manager->getRepository(Team::class)->find($id);

        $manager->remove($team);
        $manager->flush();

        return $this->json(null, 204);
    }

}
