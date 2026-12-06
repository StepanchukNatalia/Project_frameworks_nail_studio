<?php
namespace App\Service;
use App\Entity as E;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\Extension\Core\Type as T;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
class AdminCatalog {
 public const MAP=['services'=>E\Service::class,'categories'=>E\ServiceCategory::class,'masters'=>E\Master::class,'clients'=>E\Client::class,'appointments'=>E\Appointment::class,'users'=>E\User::class,'gallery'=>E\GalleryItem::class,'reviews'=>E\Review::class,'faq'=>E\StudioFaq::class,'contacts'=>E\StudioContact::class];
 public function __construct(private EntityManagerInterface $em){}
 public function page(string $class,string $q,int $page):array {
 $qb=$this->em->getRepository($class)->createQueryBuilder('e');$meta=$this->em->getClassMetadata($class);$fields=array_filter($meta->getFieldNames(),fn($f)=>in_array($meta->getTypeOfField($f),['string','text'])&&$f!=='password');
 if($q!==''){ $or=$qb->expr()->orX();foreach($fields as $f)$or->add('LOWER(e.'.$f.') LIKE :q');if(count($or))$qb->andWhere($or)->setParameter('q','%'.mb_strtolower($q).'%');elseif(ctype_digit($q))$qb->andWhere('e.id = :id')->setParameter('id',(int)$q);else $qb->andWhere('1=0');}
 $total=(int)(clone $qb)->select('COUNT(e.id)')->getQuery()->getSingleScalarResult();$pages=max(1,(int)ceil($total/10));$page=min($pages,max(1,$page));return [$qb->orderBy('e.id','DESC')->setFirstResult(($page-1)*10)->setMaxResults(10)->getQuery()->getResult(),$pages,$page]; }
 public function fields($builder,string $class):void {
 $meta=$this->em->getClassMetadata($class);foreach($meta->getFieldNames() as $f){if(in_array($f,['id','password','roles']))continue;$type=$meta->getTypeOfField($f);$builder->add($f,match($type){'text'=>T\TextareaType::class,'integer'=>T\IntegerType::class,'decimal'=>T\TextType::class,'date_immutable'=>T\DateType::class,'datetime_immutable'=>T\DateTimeType::class,default=>T\TextType::class},array_merge(['required'=>!$meta->isNullable($f)],in_array($type,['date_immutable','datetime_immutable'])?['widget'=>'single_text','input'=>'datetime_immutable']:[]));}
 foreach($meta->getAssociationNames() as $f){if(!$meta->isSingleValuedAssociation($f))continue;$builder->add($f,EntityType::class,['class'=>$meta->getAssociationTargetClass($f),'choice_label'=>fn($v)=>$this->label($v)]);}
 if($class===E\User::class){$builder->add('roles',T\ChoiceType::class,['choices'=>['Клієнт'=>'ROLE_CLIENT','Майстер'=>'ROLE_MASTER','Адмін'=>'ROLE_ADMIN','Користувач'=>'ROLE_USER'],'multiple'=>true]);$builder->add('newPassword',T\PasswordType::class,['mapped'=>false,'required'=>false]);}
 }
 public function label(object $v):string {foreach(['getName','getTitle','getUser','getStatus'] as $m)if(method_exists($v,$m)){ $x=$v->$m();return is_object($x)?$this->label($x):(string)$x;}return '#'.$v->getId();}
}
