<?php
namespace App\Controller;
use App\Entity\{User,Client,Master,Service,Appointment};
use Doctrine\ORM\EntityManagerInterface as EM;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request,Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(EM $em): Response { return $this->render('home/index.html.twig',['services'=>$em->getRepository(Service::class)->findAll(),'masters'=>$em->getRepository(Master::class)->findAll(),'gallery'=>$em->getRepository(\App\Entity\GalleryItem::class)->findAll(),'reviews'=>$em->getRepository(\App\Entity\Review::class)->findAll(),'faq'=>$em->getRepository(\App\Entity\StudioFaq::class)->findAll(),'contacts'=>$em->getRepository(\App\Entity\StudioContact::class)->findAll()]); }
    #[Route('/login', name:'app_login')]
    public function login(\Symfony\Component\Security\Http\Authentication\AuthenticationUtils $auth): Response { return $this->render('login.html.twig',['error'=>$auth->getLastAuthenticationError(),'email'=>$auth->getLastUsername()]); }
    #[Route('/logout', name:'app_logout', methods:['POST'])]
    public function logout(): void { throw new \LogicException(); }
    #[Route('/register', name:'app_register', methods:['GET','POST'])]
    public function register(Request $r, EM $em, UserPasswordHasherInterface $hasher): Response {
        if ($r->isMethod('POST')) {
            $this->check($r,'register');
            $name=trim($r->request->getString('name')); $email=strtolower(trim($r->request->getString('email'))); $phone=trim($r->request->getString('phone')); $password=$r->request->getString('password');
            if (!$name || strlen($name)>255 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>180 || !preg_match('/^[+0-9 ()-]{7,25}$/',$phone) || strlen($password)<8 || strlen($password)>72 || $em->getRepository(User::class)->findOneBy(['email'=>$email])) { $this->addFlash('error','Перевірте дані. Пароль: 8–72 символи; email має бути унікальним.'); }
            else { $u=(new User())->setName($name)->setEmail($email)->setRoles(['ROLE_CLIENT']); $u->setPassword($hasher->hashPassword($u,$password)); $c=(new Client())->setUser($u)->setPhone($phone); $em->persist($u); $em->persist($c); $em->flush(); return $this->redirectToRoute('app_login'); }
        } return $this->render('register.html.twig');
    }
    private function check(Request $r,string $id): void { if (!$this->isCsrfTokenValid($id,$r->request->getString('_token'))) throw $this->createAccessDeniedException(); }
    #[Route('/booking', name:'app_booking', methods:['GET','POST'])]
    public function booking(Request $r, EM $em): Response {
        $this->denyAccessUnlessGranted('ROLE_CLIENT'); $client=$em->getRepository(Client::class)->findOneBy(['user'=>$this->getUser()]); if (!$client) throw $this->createAccessDeniedException();
        if ($r->isMethod('POST')) {
            $this->check($r,'booking'); $s=$em->find(Service::class,$r->request->getInt('service')); $m=$em->find(Master::class,$r->request->getInt('master')); $raw=$r->request->getString('date'); $d=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$raw); $comment=trim($r->request->getString('comment'));
            if (!$s || !$m || !$d || $d->format('Y-m-d\TH:i')!==$raw || $d<=new \DateTimeImmutable() || strlen($comment)>2000) { $this->addFlash('error','Оберіть послугу, майстра та майбутню дату.'); }
            else { $end=$d->modify('+'.$s->getDurationMinutes().' minutes'); $ok=$em->wrapInTransaction(function(EM $em) use($m,$s,$d,$end,$client,$comment){ $em->lock($m,\Doctrine\DBAL\LockMode::PESSIMISTIC_WRITE); foreach($em->getRepository(Appointment::class)->findBy(['master'=>$m]) as $a){ if($a->getStatus()==='cancelled') continue; $start=$a->getAppointmentDate(); $finish=$start->modify('+'.$a->getService()->getDurationMinutes().' minutes'); if($d<$finish && $end>$start) return false; } $em->persist((new Appointment())->setClient($client)->setMaster($m)->setService($s)->setAppointmentDate($d)->setStatus('pending')->setComment($comment)); return true; }); if($ok){$this->addFlash('success','Запис створено.');return $this->redirectToRoute('app_profile');} $this->addFlash('error','Цей час зайнятий.'); }
        } return $this->render('booking.html.twig',['services'=>$em->getRepository(Service::class)->findAll(),'masters'=>$em->getRepository(Master::class)->findAll()]);
    }
    #[Route('/profile', name:'app_profile')]
    public function profile(EM $em): Response { $this->denyAccessUnlessGranted('ROLE_USER'); $repo=$em->getRepository(Appointment::class); $client=$em->getRepository(Client::class)->findOneBy(['user'=>$this->getUser()]); $master=$em->getRepository(Master::class)->findOneBy(['user'=>$this->getUser()]); $items=$this->isGranted('ROLE_ADMIN')?$repo->findBy([],['appointmentDate'=>'DESC']):($master?$repo->findBy(['master'=>$master],['appointmentDate'=>'DESC']):($client?$repo->findBy(['client'=>$client],['appointmentDate'=>'DESC']):[])); return $this->render('profile.html.twig',['items'=>$items]); }
    #[Route('/appointment/{id}/status', name:'app_status', methods:['POST'])]
    public function status(Appointment $a,Request $r,EM $em): Response { $this->denyAccessUnlessGranted('ROLE_USER'); $this->check($r,'status'.$a->getId()); $staff=$this->isGranted('ROLE_ADMIN') || $a->getMaster()->getUser()===$this->getUser(); $owner=$a->getClient()->getUser()===$this->getUser(); $next=$r->request->getString('status'); $allowed=match($a->getStatus()){'pending'=>['confirmed','cancelled'],'confirmed'=>['completed','cancelled'],default=>[]}; if(!in_array($next,$allowed,true) || (!$staff && !($owner && $next==='cancelled' && $a->getAppointmentDate()>new \DateTimeImmutable()))) throw $this->createAccessDeniedException(); $a->setStatus($next);$em->flush();return $this->redirectToRoute('app_profile'); }
}
