<?php

namespace App\Controller;

use App\Entity\Mecz;
use App\Entity\Team;
use App\Repository\TeamRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Messenger\Transport\Serialization\SerializerInterface;
use Symfony\Component\Routing\Attribute\Route;

class MeczController
{

    #[Route('/api/mecz', methods: ['POST'])]
    public function mecz(EntityManagerInterface $manager,Request $request, TeamRepository $teamRepository){

        $content=json_decode($request->getContent(),true);

        $homeTeam=$teamRepository->find($content['homeTeam']);
        $awayTeam=$teamRepository->find($content['awayTeam']);

        if(!$homeTeam || !$awayTeam){
            throw new BadRequestHttpException("home or away team not found");
        }

        $mecz=new Mecz();
        $mecz
            ->setHomeTeam($homeTeam)
            ->setAwayTeam($awayTeam)
            ->setMatchDate(new \DateTimeImmutable($content['matchDate']))
            ->setHomeScore(0)
            ->setAwayScore(0)
        ;

        $manager->persist($mecz);
        $manager->flush();

        return $this->json($mecz);
    }

    #[Route('/api/mecz/list', methods: ['GET'])]
    public function list(EntityManagerInterface $manager, SerializerInterface $serializer){
        $mecz=$manager->getRepository(Mecz::class)->findAll();

        $wyswietl=$serializer->serialize($mecz);

        return $this->json($wyswietl, 200, [], ['groups' => ['mecz']]);
    }

    #[Route('/api/delete/{id}', methods: ['DELETE'])]
    public function delete(EntityManagerInterface $manager , int $id){

        $mecz=$manager->getRepository(Mecz::class)->find($id);

        $manager->remove($mecz);
        $manager->flush();

        return $this->json("deleted mecz");
    }

}
