<?php

namespace App\Controller;

use App\Entity\Event;
use App\Repository\EventRepository;
use App\Repository\MatchRepository;
use App\Repository\TeamRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Messenger\Transport\Serialization\SerializerInterface;
use Symfony\Component\Routing\Attribute\Route;

class EventController
{
    #[Route(path:'/api/event',methods:['POST'])]
    public function event(
        Request $request,
        MatchRepository $matchRepository,
        TeamRepository $teamRepository,
        EventRepository $eventRepository,
        EntityManagerInterface $manager): JsonResponse
    {
        $content=json_decode($request->getContent(), true);

        $mecz=$matchRepository->find($content['meczId']);
        $team=$teamRepository->find($content['teamId']);

        if(!$mecz || !$team){
            throw new NotFoundHttpException('mecz or team not found');
        }

        $event= new Event();
        $event
            ->setMatch($mecz)
            ->setTeam($team)
            ->setEventType($content['eventType'])
            ->setMinute($content['minute'])
            ->setPlayer($content['player'])
        ;

        $manager->persist($event);
        $manager->flush();

        return $this->json($event);
    }

    #[Route(path:'/api/event/list',methods:['GET'])]
    public function list(EntityManagerInterface $manager, SerializerInterface $serializer){
        $events=$manager->getRepository(Event::class)->findAll();

        $wyswietl=$serializer->serializer($events);
        return $this->json($wyswietl);

    }

    #[Route(path:'/api/event/delete/{id}',methods:['GET'])]
    public function delete(EntityManagerInterface $manager, int $id){

        $event=$manager->getRepository(Event::class)->find($id);

        $manager->remove($event);
        $manager->flush();
        return $this->json(null, 204);
    }
}
