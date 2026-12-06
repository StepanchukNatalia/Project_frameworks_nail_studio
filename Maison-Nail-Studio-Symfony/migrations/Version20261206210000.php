<?php
namespace DoctrineMigrations;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;
final class Version20261206210000 extends AbstractMigration {
 public function up(Schema $schema):void {foreach(['gallery_item', 'review', 'studio_faq', 'studio_contact'] as $t) $this->addSql("CREATE TABLE $t (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, body LONGTEXT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4");}
 public function down(Schema $schema):void {foreach(['gallery_item', 'review', 'studio_faq', 'studio_contact'] as $t) $this->addSql("DROP TABLE $t");}
}
