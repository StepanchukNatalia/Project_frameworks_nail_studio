<?php
namespace App\Command;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
#[AsCommand(name:'app:expire-bookings')]
class ExpireCommand extends Command {
 public function __construct(private EntityManagerInterface $em){parent::__construct();}
 protected function execute(InputInterface $input,OutputInterface $output):int {
 $n=$this->em->createQuery('UPDATE App\\Entity\\Appointment a SET a.status = :cancelled WHERE a.status = :pending AND a.appointmentDate < :now')->setParameters(['cancelled'=>'cancelled','pending'=>'pending','now'=>new \DateTimeImmutable()])->execute();$output->writeln('Expired: '.$n);return Command::SUCCESS;}
}
