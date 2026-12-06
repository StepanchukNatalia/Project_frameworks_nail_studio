<?php
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;
#[ORM\Entity]
#[ORM\Table(name: 'studio_contact')]
class StudioContact {
 #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id=null;
 #[ORM\Column(length:255)] private string $title='';
 #[ORM\Column(type:'text')] private string $body='';
 public function getId():?int{return $this->id;}
 public function getTitle():string{return $this->title;}
 public function setTitle(string $v):static{$this->title=$v;return $this;}
 public function getBody():string{return $this->body;}
 public function setBody(string $v):static{$this->body=$v;return $this;}
}
