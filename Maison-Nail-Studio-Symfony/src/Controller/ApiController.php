<?php
namespace App\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
class ApiController extends AbstractController {
 #[Route('/api/login',methods:['POST'])] public function login():JsonResponse {return $this->json(['error'=>'Authentication required'],401);}
 #[Route('/api/me',methods:['GET'])] public function me():JsonResponse {return $this->json(['email'=>$this->getUser()->getUserIdentifier(),'roles'=>$this->getUser()->getRoles()]);}
}
