/*
SQLyog Community v13.2.0 (64 bit)
MySQL - 10.11.8-MariaDB-log : Database - dvelopers_facilitrip
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`dvelopers_facilitrip` /*!40100 DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci */;

USE `dvelopers_facilitrip`;

/*Table structure for table `avaliacoes` */

DROP TABLE IF EXISTS `avaliacoes`;

CREATE TABLE `avaliacoes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pedido` int(11) NOT NULL,
  `id_produto` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_franqueado` int(11) NOT NULL,
  `classificacao` int(11) DEFAULT NULL,
  `descricao` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `avaliacoes` */

/*Table structure for table `banners` */

DROP TABLE IF EXISTS `banners`;

CREATE TABLE `banners` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) NOT NULL,
  `ordem` int(11) DEFAULT NULL,
  `id_media_desktop` int(11) DEFAULT NULL,
  `id_media_mobile` int(11) DEFAULT NULL,
  `url` varchar(255) NOT NULL,
  `new_window` enum('sim','nao') NOT NULL DEFAULT 'nao',
  `tipo` enum('banner','pop-up') DEFAULT NULL,
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'inativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `banners` */

insert  into `banners`(`id`,`titulo`,`ordem`,`id_media_desktop`,`id_media_mobile`,`url`,`new_window`,`tipo`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(2,'01',1,226,20,'https://facilitrip.dvelopers.com.br','nao','banner','ativo','2024-06-18 14:23:41','2024-07-22 20:24:52',NULL),
(3,'02',2,227,NULL,'https://facilitrip.dvelopers.com.br/','nao','banner','ativo','2024-07-22 20:26:08','2024-07-22 20:26:19',NULL);

/*Table structure for table `base_conhecimento_categorias` */

DROP TABLE IF EXISTS `base_conhecimento_categorias`;

CREATE TABLE `base_conhecimento_categorias` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) DEFAULT NULL,
  `tipo` enum('toy','trip') NOT NULL DEFAULT 'trip',
  `status` enum('ativo','inativo') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `base_conhecimento_categorias` */

/*Table structure for table `base_conhecimentos` */

DROP TABLE IF EXISTS `base_conhecimentos`;

CREATE TABLE `base_conhecimentos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_categoria` int(11) NOT NULL,
  `titulo` varchar(255) DEFAULT NULL,
  `descricao` longtext DEFAULT NULL,
  `tipo` enum('toy','trip') NOT NULL,
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `base_conhecimentos` */

/*Table structure for table `base_status_pedidos` */

DROP TABLE IF EXISTS `base_status_pedidos`;

CREATE TABLE `base_status_pedidos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `status` enum('ativo','inativo') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `base_status_pedidos` */

insert  into `base_status_pedidos`(`id`,`nome`,`descricao`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(1,'Em Andamento',NULL,'ativo',NULL,NULL,NULL),
(2,'Aguardando Pagamento',NULL,'ativo',NULL,NULL,NULL),
(3,'Pago',NULL,'ativo',NULL,NULL,NULL),
(4,'Transportadora',NULL,'ativo',NULL,NULL,NULL),
(5,'Transito',NULL,'ativo',NULL,NULL,NULL),
(6,'Entregue',NULL,'ativo',NULL,NULL,NULL),
(7,'Devolvido',NULL,'ativo',NULL,NULL,NULL),
(8,'Avaliado',NULL,'ativo',NULL,NULL,NULL),
(9,'Cancelado',NULL,'ativo',NULL,NULL,NULL);

/*Table structure for table `carrinhos` */

DROP TABLE IF EXISTS `carrinhos`;

CREATE TABLE `carrinhos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `session_id` varchar(255) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `id_produto` int(11) DEFAULT NULL,
  `valor_unitario` decimal(10,2) DEFAULT NULL,
  `qtd` int(11) DEFAULT NULL,
  `valor_total` decimal(10,2) DEFAULT NULL,
  `data_entrega` date DEFAULT NULL,
  `data_devolucao` date DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=312 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `carrinhos` */

insert  into `carrinhos`(`id`,`session_id`,`id_cliente`,`id_produto`,`valor_unitario`,`qtd`,`valor_total`,`data_entrega`,`data_devolucao`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(296,'Y63RVKN9rTJAN28L6erKDp7zrIQpjHH2iCtr0Zu1',10,12,100.00,1,100.00,'2024-06-20','2024-06-27','ativo','2024-06-19 14:09:16','2024-06-19 14:11:50',NULL),
(297,'eU2Wda1FnVxYRhUWOFyyvMfDF2LpXNAWtLXAG3Oq',NULL,12,100.00,1,100.00,'2024-06-19','2024-06-26','ativo','2024-06-19 14:30:50','2024-06-19 14:30:50',NULL),
(298,'5Zbbg06DskeC1BKyVdOTyERKEZcOY5xIGkyQI3w1',1,12,100.00,1,100.00,'2024-06-19','2024-06-26','ativo','2024-06-19 16:54:35','2024-06-19 16:55:26','2024-06-19 16:55:26'),
(299,'5Zbbg06DskeC1BKyVdOTyERKEZcOY5xIGkyQI3w1',1,12,100.00,1,100.00,'2024-06-19','2024-06-26','ativo','2024-06-19 16:55:50','2024-06-19 16:55:50',NULL),
(300,'juLGqtsiyFbPpflCEvrE7u3EoMGbCAvBRxi86PpF',10,12,100.00,1,100.00,'2024-06-19','2024-06-26','ativo','2024-06-19 16:58:18','2024-06-19 17:01:16',NULL),
(301,'eoeZBYeVOhP9e62h8p8Mma8pxRK8gUuptuzu5htU',11,12,100.00,1,100.00,'2024-06-19','2024-06-26','ativo','2024-06-19 18:45:06','2024-06-19 18:45:06',NULL),
(302,'QORmvj1buA1rMoY3fVooDIZgMsMbnRm1ATUYQQ9d',11,14,1050.00,5,5250.00,'2024-06-19','2024-06-26','ativo','2024-06-19 19:57:48','2024-06-19 19:57:48',NULL),
(303,'XvcrGsE5yP2GLQhBIc9cAdBF1jcI51t6eOJ77XIk',11,12,100.00,1,100.00,'2024-06-20','2024-06-27','ativo','2024-06-20 14:49:41','2024-06-20 14:50:09',NULL),
(304,'5wg7WpQyOkczrP6S1anymcFV7gY0qdTG1E3xlBgx',NULL,12,100.00,1,100.00,'2024-06-21','2024-06-28','ativo','2024-06-21 13:25:17','2024-06-21 13:25:17',NULL),
(305,'5wg7WpQyOkczrP6S1anymcFV7gY0qdTG1E3xlBgx',NULL,12,700.00,1,700.00,'2024-06-22','2024-06-29','ativo','2024-06-21 13:36:21','2024-06-21 13:36:21',NULL),
(306,'IsYtUIGFJdLqROnLogPHQ7lQKCowHvrHPxxAhLRH',NULL,20,700.00,1,700.00,'2024-07-03','2024-07-10','ativo','2024-07-01 17:49:05','2024-07-01 17:49:05',NULL),
(307,'BA3RiUGXjactKQyEN2Ltu5tk2lNNDpBjpu5uF0A2',1,14,1400.00,1,1400.00,'2024-07-11','2024-07-25','ativo','2024-07-03 20:40:46','2024-07-03 20:40:46',NULL),
(308,'n3Mqr0qC8qXdrp4KFc6tB55BPJQp9uV2Si4793Om',NULL,14,600.00,1,600.00,'2024-07-17','2024-07-23','ativo','2024-07-12 15:27:07','2024-07-12 15:27:07',NULL),
(309,'xcvRHOr31SPgfvuYU1dDhCztJB84KrzHrV66GiB2',NULL,51,0.00,1,0.00,'2024-07-16','2024-07-16','ativo','2024-07-16 20:36:31','2024-07-16 20:36:31',NULL),
(310,'us44omfw2BBdMcXQc0L8EWy0F2ZTjCfHUu5w2yNj',NULL,51,0.00,1,0.00,'2024-07-17','2024-07-17','ativo','2024-07-17 11:53:56','2024-07-17 12:22:10','2024-07-17 12:22:10'),
(311,'us44omfw2BBdMcXQc0L8EWy0F2ZTjCfHUu5w2yNj',NULL,41,700.00,1,700.00,'2024-07-17','2024-07-24','ativo','2024-07-17 12:21:56','2024-07-17 12:21:56',NULL);

/*Table structure for table `cep_bloqueados` */

DROP TABLE IF EXISTS `cep_bloqueados`;

CREATE TABLE `cep_bloqueados` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `id_franquia` bigint(20) NOT NULL,
  `cep` varchar(255) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `bairro` varchar(255) DEFAULT NULL,
  `cidade` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `pais` varchar(255) DEFAULT NULL,
  `status` enum('ativo','inativo') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Data for the table `cep_bloqueados` */

/*Table structure for table `configuracoes` */

DROP TABLE IF EXISTS `configuracoes`;

CREATE TABLE `configuracoes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_franqueado` int(11) NOT NULL,
  `value` int(11) NOT NULL,
  `param` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `configuracoes` */

/*Table structure for table `cupons` */

DROP TABLE IF EXISTS `cupons`;

CREATE TABLE `cupons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(255) NOT NULL,
  `tipo` enum('porcentagem','real') NOT NULL,
  `modalidade` enum('frete','produtos') NOT NULL,
  `qtd` int(11) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `valor_minimo` decimal(10,2) NOT NULL,
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'inativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cupons` */

/*Table structure for table `dados_clientes` */

DROP TABLE IF EXISTS `dados_clientes`;

CREATE TABLE `dados_clientes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint(20) unsigned NOT NULL,
  `cpf` varchar(255) DEFAULT NULL,
  `cnpj` varchar(255) DEFAULT NULL,
  `data_nascimento` date DEFAULT NULL,
  `celular` varchar(255) DEFAULT NULL,
  `telefone` varchar(255) DEFAULT NULL,
  `cep` varchar(255) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `numero` int(11) DEFAULT NULL,
  `complemento` varchar(255) DEFAULT NULL,
  `bairro` varchar(255) DEFAULT NULL,
  `cidade` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `pais` varchar(255) DEFAULT NULL,
  `status` enum('ativo','inativo','removido') NOT NULL DEFAULT 'ativo',
  `id_gateway` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dados_clientes_id_user_foreign` (`id_user`),
  CONSTRAINT `dados_clientes_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `dados_clientes` */

insert  into `dados_clientes`(`id`,`id_user`,`cpf`,`cnpj`,`data_nascimento`,`celular`,`telefone`,`cep`,`endereco`,`numero`,`complemento`,`bairro`,`cidade`,`estado`,`pais`,`status`,`id_gateway`,`created_at`,`updated_at`,`deleted_at`) values 
(8,10,'936.128.704-40',NULL,'1982-01-04','(71) 98285-4874',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','cus_gd0N00UJaFgON9XW','2024-06-19 14:11:50','2024-06-19 14:11:50',NULL),
(9,11,'230.204.958-65',NULL,'2002-11-14','(12) 99605-9443',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ativo',NULL,'2024-06-19 18:42:50','2024-06-19 18:42:50',NULL),
(10,13,'111.111.111-11',NULL,'2004-07-08','(12) 22222-2222','(12) 22222-2222',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ativo',NULL,'2024-07-03 20:45:28','2024-07-03 20:45:28',NULL);

/*Table structure for table `depoimentos` */

DROP TABLE IF EXISTS `depoimentos`;

CREATE TABLE `depoimentos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_foto` int(11) DEFAULT NULL,
  `texto` longtext NOT NULL,
  `tipo_franqueado` enum('toy','trip') NOT NULL DEFAULT 'trip',
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'inativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `depoimentos` */

insert  into `depoimentos`(`id`,`id_foto`,`texto`,`tipo_franqueado`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(1,NULL,'<p>\"A minha melhor escolha foi alugar o carrinho e bebê para minha viagem, com a Facilitrip tudo se tornou mais simples. O carrinho de bebê que alugamos era leve e fácil de manusear, e nossa filha adorou!\"</p><p><b>- Carolina M.</b></p>','trip','ativo','2024-06-14 17:06:31','2024-06-14 17:06:31',NULL),
(2,NULL,'<p>\"Aluguei um berço portátil para o meu bebe e além de economizar espaço na bagagem o meu bebê teve mais conforto no hotel.\"</p><p><b>- Vanessa L.</b><br><br></p>','trip','ativo','2024-06-14 17:12:08','2024-06-14 17:12:08',NULL),
(3,NULL,'<p>\"Foi a primeira vez que aluguei brinquedos para uma viagem, e foi uma escolha incrível.\"</p><p><b>- Sandra B</b></p>','toy','ativo','2024-06-14 17:13:21','2024-06-14 17:13:21',NULL),
(4,NULL,'<p>\"Super recomendo a Facilitrip, alugamos um carrinho de bebê e uma cadeirinha de carro para nossa viagem e ficamos muito satisfeitos com a qualidade e o atendimento. Excelente serviço!\"</p><p><b>- Beatriz K.</b></p>','trip','ativo','2024-06-14 17:14:21','2024-06-14 17:14:21',NULL),
(5,NULL,'<p>\"Aluguei brinquedos para meus filhos e eles se divertiram o tempo todo, e isso tornou nossa viagem muito mais agradável.\"</p><p><b>- Mariana S.</b></p>','toy','ativo','2024-06-14 17:15:57','2024-06-14 17:15:57',NULL);

/*Table structure for table `duvidas_frequentes` */

DROP TABLE IF EXISTS `duvidas_frequentes`;

CREATE TABLE `duvidas_frequentes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pergunta` varchar(255) NOT NULL,
  `resposta` longtext NOT NULL,
  `tipo_franqueado` enum('toy','trip') NOT NULL DEFAULT 'trip',
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'inativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `duvidas_frequentes` */

insert  into `duvidas_frequentes`(`id`,`pergunta`,`resposta`,`tipo_franqueado`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(3,'Vocês fazem entrega e retirada?','<p>Fazemos sim, entre em contato conosco para verificarmos se atendemos sua região.<br></p>','trip','ativo','2024-06-14 17:19:25','2024-06-14 17:19:25',NULL),
(4,'Vocês possuem loja física?','<p>Sim, possuímos uma loja física, em São Paulo, e pontos de distribuição ao longo do país.<br></p>','trip','ativo','2024-06-14 17:22:05','2024-06-14 17:22:05',NULL),
(5,'O que acontece se algum item quebrar?','<p>Selecionamos as melhores marcas, que oferecem assistência técnica, para garantir a melhor durabilidade e experiência para nossos clientes. Entretanto, imprevistos acontecem, e na maior parte das vezes conseguimos solucionar realizando pequenos reparos.<br></p>','trip','ativo','2024-06-14 17:27:06','2024-06-14 17:27:06',NULL),
(6,'Posso alugar somente por um dia?','<p>Sim, é possível porém cobramos o valor mínimo de 3 diárias para que nós possamos cobrir custos com\r\nmanutenção e higienização.\r\n<br></p>','trip','ativo','2024-06-14 17:27:30','2024-07-22 20:28:48',NULL),
(7,'E como funciona a entrega?','<p>Cobramos uma taxa de entrega de acordo com a sua localização. Para saber valores e prazos, entre agora em contato conosco!<br></p>','trip','ativo','2024-06-14 17:28:59','2024-06-14 17:28:59',NULL);

/*Table structure for table `enderecos` */

DROP TABLE IF EXISTS `enderecos`;

CREATE TABLE `enderecos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint(20) DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `apelido` varchar(255) DEFAULT NULL,
  `cep` varchar(255) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `numero` int(11) DEFAULT NULL,
  `complemento` varchar(255) DEFAULT NULL,
  `bairro` varchar(255) DEFAULT NULL,
  `cidade` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `pais` varchar(255) DEFAULT NULL,
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `tipo` enum('temporario','fixo') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `enderecos` */

insert  into `enderecos`(`id`,`id_user`,`session_id`,`apelido`,`cep`,`endereco`,`numero`,`complemento`,`bairro`,`cidade`,`estado`,`pais`,`status`,`tipo`,`created_at`,`updated_at`,`deleted_at`) values 
(9,1,'BA3RiUGXjactKQyEN2Ltu5tk2lNNDpBjpu5uF0A2','trabalho','12227-853','Rua Paulo Liberato Cursino',44,NULL,'Residencial São Francisco','São José dos Campos','SP','BR','ativo','temporario','2024-07-03 20:42:29','2024-07-03 20:42:59',NULL),
(10,13,NULL,'Casa','12227-853','Rua Paulo Liberato Cursino',44,NULL,'Residencial São Francisco','São José dos Campos','SP','BR','ativo',NULL,'2024-07-03 20:45:41','2024-07-03 20:45:41',NULL),
(11,NULL,'xcvRHOr31SPgfvuYU1dDhCztJB84KrzHrV66GiB2',NULL,'01002-020','Viaduto do Chá',NULL,NULL,'Centro','São Paulo','SP','BR','ativo','temporario','2024-07-16 20:36:44','2024-07-16 20:36:44',NULL);

/*Table structure for table `entrega_pedido` */

DROP TABLE IF EXISTS `entrega_pedido`;

CREATE TABLE `entrega_pedido` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pedido` bigint(20) unsigned NOT NULL,
  `id_itens_pedido` bigint(20) unsigned NOT NULL,
  `id_item_estoque` bigint(20) DEFAULT NULL,
  `data_entrega` date NOT NULL,
  `data_devolucao` date NOT NULL,
  `hora_entrega_de` time DEFAULT NULL,
  `hora_entrega_ate` time DEFAULT NULL,
  `hora_devolucao_de` time DEFAULT NULL,
  `hora_devolucao_ate` time DEFAULT NULL,
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `entrega_pedido_id_pedido_foreign` (`id_pedido`),
  KEY `entrega_pedido_id_itens_pedido_foreign` (`id_itens_pedido`),
  CONSTRAINT `entrega_pedido_id_itens_pedido_foreign` FOREIGN KEY (`id_itens_pedido`) REFERENCES `itens_pedido` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `entrega_pedido_id_pedido_foreign` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `entrega_pedido` */

/*Table structure for table `estoques` */

DROP TABLE IF EXISTS `estoques`;

CREATE TABLE `estoques` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_produto` int(11) NOT NULL,
  `id_franqueado` varchar(255) NOT NULL,
  `qtd` int(11) DEFAULT NULL,
  `codigo` varchar(255) DEFAULT NULL,
  `status` enum('Indisponível','Disponível','Manutenção') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `estoques` */

insert  into `estoques`(`id`,`id_produto`,`id_franqueado`,`qtd`,`codigo`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(7,14,'1',NULL,'CBL_001','Disponível',NULL,'2024-06-26 19:32:46','2024-06-26 19:32:46'),
(8,12,'1',NULL,'CBL_002','Disponível',NULL,'2024-06-26 19:32:49','2024-06-26 19:32:49'),
(9,13,'1',NULL,'ABC_001','Disponível',NULL,'2024-06-26 19:32:52','2024-06-26 19:32:52'),
(10,13,'1',NULL,'ABC_002','Disponível',NULL,'2024-06-26 19:32:54','2024-06-26 19:32:54'),
(11,13,'1',NULL,'ABC_003','Disponível',NULL,'2024-06-26 19:32:56','2024-06-26 19:32:56'),
(12,13,'1',NULL,'ABC_004','Disponível',NULL,'2024-06-26 19:32:59','2024-06-26 19:32:59'),
(13,13,'1',NULL,'ABC_005','Disponível',NULL,'2024-06-26 19:33:02','2024-06-26 19:33:02'),
(14,14,'1',NULL,'ABC_006_001','Disponível',NULL,'2024-06-19 19:51:35','2024-06-19 19:51:35'),
(15,14,'1',NULL,'ABC_006_002','Disponível',NULL,'2024-06-19 19:51:39','2024-06-19 19:51:39'),
(16,14,'1',NULL,'ABC_006_003','Disponível',NULL,'2024-06-19 19:51:42','2024-06-19 19:51:42'),
(17,14,'1',NULL,'ABC_006_004','Disponível',NULL,'2024-06-19 19:51:46','2024-06-19 19:51:46'),
(18,14,'1',NULL,'ABC_006_005','Disponível',NULL,'2024-06-19 19:51:49','2024-06-19 19:51:49'),
(19,14,'1',NULL,'AAA_001','Disponível',NULL,'2024-06-21 19:19:36','2024-06-21 19:19:36'),
(20,14,'1',NULL,'AAA_002','Disponível',NULL,'2024-06-21 19:19:39','2024-06-21 19:19:39'),
(21,14,'1',NULL,'AAA_003','Disponível',NULL,'2024-06-21 19:19:43','2024-06-21 19:19:43'),
(22,14,'1',NULL,'BAN_001','Disponível',NULL,'2024-07-19 18:28:22','2024-07-19 18:28:22'),
(23,14,'1',NULL,'BAN_002','Disponível',NULL,'2024-07-19 18:28:43','2024-07-19 18:28:43'),
(24,14,'1',NULL,'BAN_003','Disponível',NULL,'2024-07-19 18:28:48','2024-07-19 18:28:48'),
(25,15,'1',NULL,'BAN2_001','Disponível',NULL,'2024-07-19 18:28:51','2024-07-19 18:28:51'),
(26,19,'1',NULL,'BAN3_001','Disponível',NULL,'2024-07-19 18:28:55','2024-07-19 18:28:55'),
(27,20,'1',NULL,'SAF_001','Disponível',NULL,'2024-07-19 18:28:59','2024-07-19 18:28:59'),
(28,21,'1',NULL,'CONEC_001','Disponível',NULL,'2024-07-19 18:29:03','2024-07-19 18:29:03'),
(29,22,'1',NULL,'STR_001','Disponível',NULL,'2024-07-19 18:29:06','2024-07-19 18:29:06'),
(30,25,'1',NULL,'CB_001','Disponível',NULL,'2024-07-19 18:29:20','2024-07-19 18:29:20'),
(31,26,'1',NULL,'CNP_001','Disponível',NULL,'2024-07-19 18:29:24','2024-07-19 18:29:24'),
(32,27,'1',NULL,'CTS_001','Disponível',NULL,'2024-07-19 18:29:27','2024-07-19 18:29:27'),
(33,28,'1',NULL,'CBG_001','Disponível',NULL,'2024-07-19 18:29:30','2024-07-19 18:29:30'),
(34,29,'1',NULL,'IMA_001','Disponível',NULL,'2024-07-19 18:29:34','2024-07-19 18:29:34'),
(35,32,'1',NULL,'CAB_001','Disponível',NULL,'2024-07-19 18:29:37','2024-07-19 18:29:37'),
(36,33,'1',NULL,'CAS_001','Disponível',NULL,'2024-07-19 18:29:40','2024-07-19 18:29:40'),
(37,34,'1',NULL,'CAT_001','Disponível',NULL,'2024-07-19 18:29:43','2024-07-19 18:29:43'),
(38,35,'1',NULL,'BCC_001','Disponível',NULL,'2024-07-19 18:29:47','2024-07-19 18:29:47'),
(39,36,'1',NULL,'CAV_001','Disponível',NULL,'2024-07-19 18:31:08','2024-07-19 18:31:08'),
(40,37,'1',NULL,'BCG_001','Disponível',NULL,'2024-07-19 18:31:12','2024-07-19 18:31:12'),
(41,38,'1',NULL,'BCI_001','Disponível',NULL,'2024-07-19 18:31:15','2024-07-19 18:31:15'),
(42,39,'1',NULL,'CTC_001','Disponível',NULL,'2024-07-19 18:31:20','2024-07-19 18:31:20'),
(43,40,'1',NULL,'CAI_001','Disponível',NULL,'2024-07-19 18:31:24','2024-07-19 18:31:24'),
(44,41,'1',NULL,'BPC_001','Disponível',NULL,'2024-07-19 18:31:27','2024-07-19 18:31:27'),
(45,42,'1',NULL,'CPI_001','Disponível',NULL,'2024-07-19 18:31:31','2024-07-19 18:31:31'),
(46,43,'1',NULL,'CSB_001','Disponível',NULL,'2024-07-19 18:31:35','2024-07-19 18:31:35'),
(47,44,'1',NULL,'BPM_001','Disponível',NULL,'2024-07-19 18:31:42','2024-07-19 18:31:42'),
(48,45,'1',NULL,'BPV_001','Disponível',NULL,'2024-07-19 18:31:45','2024-07-19 18:31:45'),
(49,46,'1',NULL,'BPB_001','Disponível',NULL,'2024-07-19 18:31:49','2024-07-19 18:31:49'),
(50,47,'1',NULL,'MBP_001','Disponível',NULL,'2024-07-19 18:31:53','2024-07-19 18:31:53'),
(51,48,'1',NULL,'BTP_001','Disponível',NULL,'2024-07-19 18:31:57','2024-07-19 18:31:57'),
(52,50,'1',NULL,'CBE_001','Disponível',NULL,'2024-07-19 18:32:00','2024-07-19 18:32:00'),
(53,51,'2',NULL,'001_001','Disponível',NULL,'2024-07-19 18:32:04','2024-07-19 18:32:04'),
(54,51,'1',NULL,'0001_001','Disponível',NULL,'2024-07-19 18:32:07','2024-07-19 18:32:07'),
(55,56,'2',NULL,'SP.CP.01','Disponível',NULL,'2024-07-24 13:14:33','2024-07-24 13:14:33'),
(56,61,'2',NULL,'SP.CP.02','Disponível',NULL,'2024-07-24 13:14:39','2024-07-24 13:14:39'),
(57,62,'2',NULL,'SP.CP.03','Disponível',NULL,'2024-07-24 13:14:45','2024-07-24 13:14:45'),
(58,56,'2',NULL,'SP.CP.01_001','Disponível',NULL,NULL,NULL),
(59,61,'2',NULL,'SP.CP.02_001','Disponível',NULL,NULL,NULL),
(60,62,'2',NULL,'SP.CA.03_001','Disponível',NULL,'2024-07-24 13:21:18','2024-07-24 13:21:18'),
(61,63,'2',NULL,'SP.CA.04_001','Disponível',NULL,'2024-07-24 13:21:14','2024-07-24 13:21:14'),
(62,64,'2',NULL,'SP.CA.05_001','Disponível',NULL,'2024-07-24 13:21:11','2024-07-24 13:21:11'),
(63,65,'2',NULL,'SP.CP.06_001','Disponível',NULL,'2024-07-24 13:21:05','2024-07-24 13:21:05'),
(64,65,'2',NULL,'SP.CP.03_001','Disponível',NULL,NULL,NULL),
(65,75,'2',NULL,'SP.CP.04_001','Disponível',NULL,NULL,NULL),
(66,62,'2',NULL,'SP.CA.05_001','Disponível',NULL,NULL,NULL),
(67,63,'2',NULL,'SP.CA.06_001','Disponível',NULL,NULL,NULL),
(68,64,'2',NULL,'SP.CA.07_001','Disponível',NULL,NULL,NULL),
(69,66,'2',NULL,'SP.BD.08_001','Disponível',NULL,NULL,NULL),
(70,68,'2',NULL,'SP.B.09_001','Disponível',NULL,NULL,NULL),
(71,69,'2',NULL,'SP.B.10_001','Disponível',NULL,NULL,NULL),
(72,67,'2',NULL,'SP.AB.11_001','Disponível',NULL,NULL,NULL),
(73,70,'2',NULL,'SP.AD.12_001','Disponível',NULL,NULL,NULL),
(74,72,'2',NULL,'SP.AD.13_001','Disponível',NULL,NULL,NULL),
(75,74,'2',NULL,'SP.AD.14_001','Disponível',NULL,NULL,NULL),
(76,76,'2',NULL,'SP.AD.15_001','Disponível',NULL,NULL,NULL);

/*Table structure for table `failed_jobs` */

DROP TABLE IF EXISTS `failed_jobs`;

CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `failed_jobs` */

/*Table structure for table `favoritos` */

DROP TABLE IF EXISTS `favoritos`;

CREATE TABLE `favoritos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `id_produto` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `favoritos` */

insert  into `favoritos`(`id`,`id_user`,`id_produto`,`created_at`,`updated_at`,`deleted_at`) values 
(52,11,12,'2024-06-19 18:43:03','2024-06-19 18:59:40','2024-06-19 18:59:40');

/*Table structure for table `forma_pagamento` */

DROP TABLE IF EXISTS `forma_pagamento`;

CREATE TABLE `forma_pagamento` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `status` enum('ativo','inativo') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `forma_pagamento` */

insert  into `forma_pagamento`(`id`,`nome`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(1,'PIX','ativo',NULL,NULL,NULL),
(2,'Cartão de Crédito','ativo',NULL,NULL,NULL);

/*Table structure for table `formulario_franquias` */

DROP TABLE IF EXISTS `formulario_franquias`;

CREATE TABLE `formulario_franquias` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefone` varchar(255) NOT NULL,
  `cidade` varchar(255) NOT NULL,
  `estado` varchar(255) NOT NULL,
  `capital` enum('nao','parte','sim') NOT NULL DEFAULT 'nao',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `formulario_franquias_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `formulario_franquias` */

insert  into `formulario_franquias`(`id`,`nome`,`email`,`telefone`,`cidade`,`estado`,`capital`,`created_at`,`updated_at`) values 
(10,'teste','nicolly@dvelopers.com.br','(12) 99605-9443','São José dos Campos','São Paulo','sim','2024-06-19 19:08:16','2024-06-19 19:08:16');

/*Table structure for table `franquias` */

DROP TABLE IF EXISTS `franquias`;

CREATE TABLE `franquias` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome_responsavel` varchar(255) NOT NULL,
  `nome_franquia` varchar(255) NOT NULL,
  `prefix` varchar(255) DEFAULT NULL,
  `cpf` varchar(255) DEFAULT NULL,
  `cnpj` varchar(255) DEFAULT NULL,
  `celular` varchar(255) DEFAULT NULL,
  `telefone` varchar(255) DEFAULT NULL,
  `cep` varchar(255) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `numero` int(11) DEFAULT NULL,
  `complemento` varchar(255) DEFAULT NULL,
  `bairro` varchar(255) DEFAULT NULL,
  `cidade` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `pais` varchar(255) DEFAULT NULL,
  `tipo_franqueado` enum('toy','trip') NOT NULL DEFAULT 'trip',
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `franquias` */

insert  into `franquias`(`id`,`nome_responsavel`,`nome_franquia`,`prefix`,`cpf`,`cnpj`,`celular`,`telefone`,`cep`,`endereco`,`numero`,`complemento`,`bairro`,`cidade`,`estado`,`pais`,`tipo_franqueado`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(1,'teste','teste','tes','14544444','444444444',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'trip','ativo',NULL,'2024-06-03 14:53:35',NULL),
(2,'SELMA SANTOS  ROCHA','FACILITRIP ADMINISTRAÇÃO E LOCAÇÃO E ITENS DE VIAGEM E AFINS LTDA','55','279.365.658-50','54.331.423/0001-13','(11) 91602-1020',NULL,'04016-032','Rua França Pinto',619,NULL,'Vila Mariana','São Paulo','SP','Brasil','trip','ativo','2024-07-12 19:31:07','2024-07-12 19:31:07',NULL);

/*Table structure for table `itens_pedido` */

DROP TABLE IF EXISTS `itens_pedido`;

CREATE TABLE `itens_pedido` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pedido` bigint(20) unsigned NOT NULL,
  `id_produto` bigint(20) unsigned NOT NULL,
  `id_item_estoque` bigint(20) DEFAULT NULL,
  `qtd` int(11) NOT NULL,
  `valor_unitario` decimal(10,2) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `id_entrega_pedido` bigint(20) DEFAULT NULL,
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `itens_pedido_id_pedido_foreign` (`id_pedido`),
  KEY `itens_pedido_id_produto_foreign` (`id_produto`),
  CONSTRAINT `itens_pedido_id_pedido_foreign` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `itens_pedido_id_produto_foreign` FOREIGN KEY (`id_produto`) REFERENCES `produtos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `itens_pedido` */

/*Table structure for table `localizacao` */

DROP TABLE IF EXISTS `localizacao`;

CREATE TABLE `localizacao` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `session_id` varchar(255) NOT NULL,
  `franquia_id` int(11) DEFAULT NULL,
  `cep` varchar(255) DEFAULT NULL,
  `bairro` varchar(255) DEFAULT NULL,
  `cidade` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `regiao_atendida` enum('sim','nao') DEFAULT NULL,
  `data_inicio` timestamp NULL DEFAULT NULL,
  `data_fim` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=223 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `localizacao` */

insert  into `localizacao`(`id`,`session_id`,`franquia_id`,`cep`,`bairro`,`cidade`,`estado`,`regiao_atendida`,`data_inicio`,`data_fim`,`created_at`,`updated_at`,`deleted_at`) values 
(81,'8sHfXOS4hw5PCr5l1sUE8dDvzyAXKsHIf7iZ13UW',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-14 15:08:37','2024-06-14 15:08:37',NULL),
(82,'Lylyzf87P0qBXKWMxlAKVBsQwO4Ev0mMuSxBNfH4',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-14 15:10:16','2024-06-14 15:10:16',NULL),
(83,'o1eGM0IlcvBWu2XVOVG1yPpEkL8jZbksOsWycR8Z',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-14 16:36:37','2024-06-14 16:36:37',NULL),
(84,'Yf3bix9QeiXwobJYeySirGaOkkaBAo6nG9JiutkN',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-14 16:56:00','2024-06-14 16:56:00',NULL),
(85,'-',NULL,'12235-750','Parque Industrial','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-14 17:20:29','2024-06-14 17:21:52',NULL),
(86,'-',NULL,'12235-750','Parque Industrial','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-14 17:23:01','2024-06-14 17:23:05',NULL),
(87,'R3yEb4ahAAG7EHeGHboZuJBxrxPnVyhPE15Cse7m',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,NULL,NULL,'2024-06-14 17:23:09','2024-06-14 17:23:09',NULL),
(88,'UMD3qXeMyY9YPkHQttHtF8H9YDJxtlVHQ48ROAct',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-14 17:39:49','2024-06-14 17:39:49',NULL),
(89,'-',NULL,'12237-876','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-17 21:01:39','2024-06-17 21:01:48',NULL),
(90,'kHbQ4VRCuD5RW7c9Q7YO9KcpgrDp5XirXI2aejYS',1,NULL,'Centro',NULL,' SP',NULL,NULL,NULL,'2024-06-17 21:01:55','2024-06-17 21:01:55',NULL),
(91,'JR9ufTISaKjZnF5JzDsoNTVwNfjPR5HxRVm1ntKw',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-18 13:58:45','2024-06-18 13:58:45',NULL),
(92,'7ZdPgEboFQDwXsionwSCwWGU0rmXaRyptZDp7BY3',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-18 14:22:09','2024-06-18 14:22:09',NULL),
(93,'-',NULL,'12237-875','Residencial de Ville','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-18 14:23:57','2024-06-18 14:24:35',NULL),
(94,'-',NULL,'12237-876','Parque Industrial','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-18 14:25:25','2024-06-18 14:25:33',NULL),
(95,'-',NULL,'12237-876','Parque Industrial','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-18 14:25:50','2024-06-18 14:26:21',NULL),
(96,'Rh3g0WbTvcdtwF1ymbiaZNadjXDYeMb3EBS0agFr',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,NULL,NULL,'2024-06-18 14:26:24','2024-06-18 14:26:24',NULL),
(97,'-',NULL,'Brasil','Rua Icatu','Residencial de Ville','São José dos Campos','nao',NULL,NULL,'2024-06-19 13:15:54','2024-06-19 13:16:01',NULL),
(98,'AOLNhR1EOCvozSlP01kEpJCagVQiMylWzvMSJhhd',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,NULL,NULL,'2024-06-19 13:16:10','2024-06-19 13:16:10',NULL),
(99,'-',NULL,'12235-750','Parque Industrial','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-19 13:59:42','2024-06-19 13:59:44',NULL),
(100,'ctVMdhMT04B6L9Ggm4pKrmcoEKVZjLEGAYvyaVw7',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,NULL,NULL,'2024-06-19 13:59:47','2024-06-19 13:59:47',NULL),
(101,'-',NULL,'12235-750','Parque Industrial','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-19 14:00:10','2024-06-19 14:00:16',NULL),
(102,'Y63RVKN9rTJAN28L6erKDp7zrIQpjHH2iCtr0Zu1',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-19 00:00:00','2024-06-27 00:00:00','2024-06-19 14:00:19','2024-06-19 14:11:50',NULL),
(103,'-',NULL,'12237-876','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-19 14:17:54','2024-06-19 14:21:20',NULL),
(104,'-',NULL,'12237-876','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-19 14:21:22','2024-06-19 14:21:24',NULL),
(105,'eU2Wda1FnVxYRhUWOFyyvMfDF2LpXNAWtLXAG3Oq',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-19 00:00:00','2024-06-26 00:00:00','2024-06-19 14:21:48','2024-06-19 14:27:24',NULL),
(106,'-',NULL,'12237-876','Parque Industrial','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-19 14:35:16','2024-06-19 14:35:40',NULL),
(107,'L4JPwoqgyaVryNxh1Y7933EIbe45t4XOelzu86nK',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-19 00:00:00','2024-06-26 00:00:00','2024-06-19 14:35:43','2024-06-19 14:47:39',NULL),
(108,'zCO3MuipIAs3skghXld0LPeZ7uGH04GMPnmZuWbC',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-19 14:40:37','2024-06-19 14:40:37',NULL),
(109,'-',NULL,'08592-460','Parque Recanto Monica','Itaquaquecetuba','São Paulo','nao',NULL,NULL,'2024-06-19 14:40:58','2024-06-19 14:41:05',NULL),
(110,'3timoIfARu2ktLB7VWUmt7btJfamZl5Oz9Ea5yaq',1,NULL,'Centro',NULL,' SP',NULL,'2024-06-19 00:00:00','2024-06-26 00:00:00','2024-06-19 14:41:09','2024-06-19 14:41:47',NULL),
(111,'HtIWNP2rEQVohw26ePheHY834ulNM8UiHt0XHWz4',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-19 14:42:41','2024-06-19 14:42:41',NULL),
(112,'-',NULL,'27923-215','Cavaleiros','Macaé','Rio de Janeiro','nao',NULL,NULL,'2024-06-19 14:45:30','2024-06-19 14:45:35',NULL),
(113,'Q5vqbjY3DHwXCyQVB52HEETsUQIBHnV7Orl8eyAo',1,NULL,'Centro',NULL,' RJ',NULL,'2024-06-19 00:00:00','2024-06-26 00:00:00','2024-06-19 14:45:52','2024-06-19 14:54:35',NULL),
(114,'-',NULL,'12233-593','Bosque dos Eucaliptos','São José dos Campos','SP','nao',NULL,NULL,'2024-06-19 15:19:33','2024-06-19 16:47:31',NULL),
(115,'Xo4dg9ixwOukZ6A5Svl8dth9t6V6Fn4RH7yPT8P2',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,NULL,NULL,'2024-06-19 16:47:38','2024-06-19 16:47:43',NULL),
(116,'-',NULL,'12237-876','Parque Industrial','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-19 16:53:20','2024-06-19 16:53:30',NULL),
(117,'5Zbbg06DskeC1BKyVdOTyERKEZcOY5xIGkyQI3w1',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-19 00:00:00','2024-06-26 00:00:00','2024-06-19 16:53:35','2024-06-19 16:55:46',NULL),
(118,'-',NULL,'12237-876','Parque Industrial','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-19 16:56:51','2024-06-19 16:57:04',NULL),
(119,'dL5NVcjZAWPMPkso96SbUxQbWYvNq4nshmteXA6R',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,NULL,NULL,'2024-06-19 16:57:07','2024-06-19 16:57:07',NULL),
(120,'-',NULL,'12237-876','Parque Industrial','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-19 16:57:59','2024-06-19 16:58:04',NULL),
(121,'juLGqtsiyFbPpflCEvrE7u3EoMGbCAvBRxi86PpF',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-19 00:00:00','2024-06-26 00:00:00','2024-06-19 16:58:07','2024-06-19 17:01:16',NULL),
(122,'hAEt7nsXLj5UE0MoiFyzNR5WXCAIWeX2k6c7APnD',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-19 17:25:30','2024-06-19 17:25:30',NULL),
(123,'-',NULL,'12227-853','Residencial São Francisco','São José dos Campos','SP','nao',NULL,NULL,'2024-06-19 18:34:06','2024-06-19 18:34:55',NULL),
(124,'eoeZBYeVOhP9e62h8p8Mma8pxRK8gUuptuzu5htU',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-19 00:00:00','2024-06-26 00:00:00','2024-06-19 18:35:04','2024-06-19 18:45:04',NULL),
(125,'TBzArUXsXTmQh01T0r0UbkjIKa2S3xiB6c2l5sDb',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-19 18:55:14','2024-06-19 18:55:14',NULL),
(126,'-',NULL,'12235-750','Parque Industrial','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-19 19:14:33','2024-06-19 19:14:38',NULL),
(127,'QORmvj1buA1rMoY3fVooDIZgMsMbnRm1ATUYQQ9d',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-19 00:00:00','2024-06-26 00:00:00','2024-06-19 19:14:48','2024-06-19 20:02:01',NULL),
(128,'-',NULL,'12227-853','Residencial Sao Francisco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-20 14:48:31','2024-06-20 14:49:19',NULL),
(129,'XvcrGsE5yP2GLQhBIc9cAdBF1jcI51t6eOJ77XIk',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-20 00:00:00','2024-06-27 00:00:00','2024-06-20 14:49:26','2024-06-20 14:50:09',NULL),
(130,'d9mtslRuLljgijGdYvNRucszEnpTGND2ec4zypeX',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-21 11:56:57','2024-06-21 11:56:57',NULL),
(131,'-',NULL,'27964-041','Jardim Carioca','Macaé','Rio de Janeiro','nao',NULL,NULL,'2024-06-21 11:57:13','2024-06-21 11:57:17',NULL),
(132,'jzE8dmrEeD6epoiXUGMzEsuxkxyzck7ufG6aHiGz',1,NULL,'Centro',NULL,' RJ',NULL,NULL,NULL,'2024-06-21 11:57:25','2024-06-21 11:57:25',NULL),
(133,'-',NULL,'12237-875','Residencial de Ville','São José dos Campos','SP','nao',NULL,NULL,'2024-06-21 12:07:22','2024-06-21 12:07:41',NULL),
(134,'teJzXlcP3UTDq2TWk3wHmegnXV2WAcsa1wq6UUpX',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,NULL,NULL,'2024-06-21 12:07:45','2024-06-21 12:07:45',NULL),
(135,'lWwGq3373vUMN5BTRIWHAOjKKvUQqNnVwjau9r2X',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-21 12:08:04','2024-06-21 12:08:04',NULL),
(136,'rmYkNfaM1IiMWlKfrWln6uPmageO0t65BEATFDAW',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-21 12:21:42','2024-06-21 12:21:42',NULL),
(137,'-',NULL,'12237-876','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-21 13:19:10','2024-06-21 13:19:14',NULL),
(138,'xqwo4aIlchlcnn7Gh9IXtiR4m2KyCDlEfVugytU9',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,NULL,NULL,'2024-06-21 13:19:19','2024-06-21 13:19:19',NULL),
(139,'-',NULL,'12237-020','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-21 13:24:32','2024-06-21 13:24:34',NULL),
(140,'5wg7WpQyOkczrP6S1anymcFV7gY0qdTG1E3xlBgx',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-21 00:00:00','2024-06-29 00:00:00','2024-06-21 13:24:37','2024-06-21 13:36:19',NULL),
(141,'-',NULL,NULL,NULL,NULL,NULL,'nao',NULL,NULL,'2024-06-21 18:45:54','2024-06-21 19:18:30',NULL),
(142,'-',NULL,'12237-020','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-21 18:49:40','2024-06-21 19:00:02',NULL),
(143,'4gJaTjjy1YZ8RsfC4wxnImX8orQdXpALagmbV84s',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,NULL,NULL,'2024-06-21 19:00:05','2024-06-21 19:00:05',NULL),
(144,'FJpWGS8wtOK3eBRV04cf1uDGXgl4lhgZaZNmmEJi',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-21 00:00:00','2024-07-04 00:00:00','2024-06-21 19:18:33','2024-06-21 19:22:37',NULL),
(145,'-',NULL,'12237-020','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao','2024-06-21 00:00:00','2024-06-21 00:00:00','2024-06-21 19:18:43','2024-06-21 19:18:47',NULL),
(146,'8Xa2bkD0tj4VeaxNVYfGXUAgJrpH1NO3RPJBmqv3',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-21 00:00:00','2024-06-21 00:00:00','2024-06-21 19:18:51','2024-06-21 19:19:54',NULL),
(147,'-',NULL,'12237-876','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-26 13:25:23','2024-06-26 13:25:28',NULL),
(148,'czthcBOllc9Zv7fbleHaj70OG30ZJwVp5FTedIRP',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-26 00:00:00','2024-06-26 00:00:00','2024-06-26 13:25:30','2024-06-26 13:25:39',NULL),
(149,'dh0uyOehuVUWlnTerXaPTNgHCYLtwGeikXfpcKxj',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-26 16:54:20','2024-06-26 16:54:20',NULL),
(150,'mav9c3VGbBZf00uEkUKT4FODI1vsNZMCxhjKWf5t',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-26 18:09:35','2024-06-26 18:09:35',NULL),
(151,'-',NULL,'12237-875','Residencial de Ville','São José dos Campos','SP','nao',NULL,NULL,'2024-06-26 19:30:29','2024-06-26 19:31:46',NULL),
(152,'KmDt9vb6V0BcX47Q069Pp2XWHSVQWAMylbiBWFHb',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-26 00:00:00','2024-06-26 00:00:00','2024-06-26 19:31:48','2024-06-26 19:32:15',NULL),
(153,'-',NULL,'12237-876','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-26 19:34:17','2024-06-26 19:34:30',NULL),
(154,'H1o3xbyOmxJ1blagofk2L38kJDoENFswq3qbnYWA',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-26 00:00:00','2024-07-25 00:00:00','2024-06-26 19:34:32','2024-06-26 19:39:04',NULL),
(155,'rNtT8dUwz3QU7nWeO7QA8I2e1pPjqo6fuujvDflV',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-27 15:56:00','2024-06-27 15:56:00',NULL),
(156,'ZkAJWVmbUW5HfnYYL0umD8wRQMjZP7NpS8dVsCxK',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-06-28 12:43:54','2024-06-28 12:43:54',NULL),
(157,'-',NULL,'12237-821','Parque Industrial','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-06-28 14:19:45','2024-06-28 14:21:55',NULL),
(158,'P66DEpmniQfw57NDWmw0eadyW6ln4fXhKTH3tTHw',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-06-28 00:00:00','2024-06-28 00:00:00','2024-06-28 14:21:59','2024-06-28 19:18:41',NULL),
(159,'reP3xxsQ06CdfxTDXPH46VXh3iKFx7QCB7E2NvsN',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-01 16:22:03','2024-07-01 16:22:03',NULL),
(160,'-',NULL,NULL,NULL,NULL,NULL,'nao',NULL,NULL,'2024-07-01 17:08:44','2024-07-01 17:09:29',NULL),
(161,'IsYtUIGFJdLqROnLogPHQ7lQKCowHvrHPxxAhLRH',1,NULL,'Centro',NULL,' SP',NULL,'2024-07-01 00:00:00','2024-07-10 00:00:00','2024-07-01 17:09:36','2024-07-01 17:49:04',NULL),
(162,'KeZCBc6echArnwCjjjGjG5N74njMO4HgPAEjlVkq',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-03 18:56:59','2024-07-03 18:56:59',NULL),
(163,'-',NULL,NULL,NULL,NULL,NULL,'nao',NULL,NULL,'2024-07-03 20:31:56','2024-07-03 20:40:26',NULL),
(164,'BA3RiUGXjactKQyEN2Ltu5tk2lNNDpBjpu5uF0A2',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-07-03 00:00:00','2024-07-25 00:00:00','2024-07-03 20:40:29','2024-07-03 20:40:44',NULL),
(165,'-',NULL,NULL,NULL,NULL,NULL,'nao',NULL,NULL,'2024-07-03 20:44:37','2024-07-03 20:44:54',NULL),
(166,'SUrFNKhmjaE4owJUTlcmCE1SZIPVK2mLvQCiVk7L',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,NULL,NULL,'2024-07-03 20:44:57','2024-07-03 20:45:28',NULL),
(167,'ONCNzoCYLTefOhwvpZ2Udh6qGBButAZWUWoYtHxF',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-03 20:46:11','2024-07-03 20:46:11',NULL),
(168,'ypsoZZgza1MiAee01cv7WJ4Gp6cWo3Izz75A14EP',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-03 21:15:23','2024-07-03 21:15:23',NULL),
(169,'-',NULL,'04048-060','Mirandópolis','São Paulo','São Paulo','nao',NULL,NULL,'2024-07-04 19:46:54','2024-07-04 19:47:23',NULL),
(170,'Z0aOyuKDoqLNSv0wc0Fm3BUGqlYZF0tbu2ii7h7b',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,NULL,NULL,'2024-07-04 19:47:26','2024-07-04 19:47:26',NULL),
(171,'-',NULL,'12311-140','Parque California','Jacareí','São Paulo','nao','2024-07-11 00:00:00','2024-07-11 00:00:00','2024-07-11 17:06:32','2024-07-11 17:08:47',NULL),
(172,'t3f6KzJIFjcZdH9fn61yPq34TXS6N3m1k2c8JMb1',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-07-11 00:00:00','2024-07-11 00:00:00','2024-07-11 17:08:53','2024-07-11 17:09:34',NULL),
(173,'-',NULL,'12237-876','Parque Industrial','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-07-12 12:00:47','2024-07-12 12:00:59',NULL),
(174,'xru1NLsrho8uxAIUosM6TvzKz1ZRk5a0rlwEjJhg',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,NULL,NULL,'2024-07-12 12:01:06','2024-07-12 12:01:06',NULL),
(175,'-',NULL,'12237-876','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-07-12 12:49:20','2024-07-12 12:49:38',NULL),
(176,'MD0ieFat48ByPpWFHV566v8rW13WmxBLqrVuH3Cv',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-07-12 00:00:00','2024-07-12 00:00:00','2024-07-12 12:53:08','2024-07-12 14:16:11',NULL),
(177,'pi6P4AkZQzBeSVvCuGVCiPBnYY6B9og3NVxgmTcu',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-12 14:16:07','2024-07-12 14:16:07',NULL),
(178,'-',NULL,'04016-032','Ipiranga','São Paulo','SP','nao',NULL,NULL,'2024-07-12 14:28:39','2024-07-12 14:33:54',NULL),
(179,'n3Mqr0qC8qXdrp4KFc6tB55BPJQp9uV2Si4793Om',1,NULL,'Centro',NULL,' SP',NULL,'2024-07-12 00:00:00','2024-07-23 00:00:00','2024-07-12 14:40:54','2024-07-12 15:21:44',NULL),
(180,'-',NULL,NULL,NULL,NULL,NULL,'nao',NULL,NULL,'2024-07-12 15:10:32','2024-07-12 15:10:38',NULL),
(181,'t2lSd4CTldNOZ8Lx5pLgkubAEr0aGvdSD411u918',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-12 17:18:25','2024-07-12 17:18:25',NULL),
(182,'-',NULL,'08594-200',NULL,NULL,NULL,'nao',NULL,NULL,'2024-07-12 17:44:55','2024-07-12 17:45:38',NULL),
(183,'avNywqvp9e2q6GFBZFionvmvouJK3QnOCHavVG4h',1,NULL,'Centro',NULL,' SP',NULL,'2024-07-12 00:00:00','2024-07-12 00:00:00','2024-07-12 17:45:55','2024-07-12 17:48:25',NULL),
(184,'uQtQ4W4Gmugfhjl1YuankiPVHLVCWlGv0AyLe14Q',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-15 13:53:55','2024-07-15 13:53:55',NULL),
(185,'2JrzWoDxvE9ZvhUQacYqv44q3I9nItLryUXtX8fY',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-15 14:14:59','2024-07-15 14:14:59',NULL),
(186,'K2SNJqWYyTkX448GSEdLwYgNNWcgv4gEm1uVwC6z',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-15 18:54:13','2024-07-15 18:54:13',NULL),
(187,'1N9n0hznRRnjC1Jlt7vmRHWu3yKMqviB8P26wTY6',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-16 19:05:58','2024-07-16 19:05:58',NULL),
(188,'-',NULL,NULL,NULL,NULL,NULL,'nao',NULL,NULL,'2024-07-16 19:06:26','2024-07-16 19:06:28',NULL),
(189,'Sh37T0cgHMNg6fpC79ExAgQxdG4oLgUIECNlrOGn',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,NULL,NULL,'2024-07-16 19:06:31','2024-07-16 19:06:31',NULL),
(190,'X2y6OgvfUiTExbHFzqwGfSR4kOfkGDcvLsKc06IB',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-16 19:06:33','2024-07-16 19:06:33',NULL),
(191,'vwef6jzMzJpnNwJAeoa7fzgTZ1y0rtTHwVtoewUC',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-16 19:26:52','2024-07-16 19:26:52',NULL),
(192,'-',NULL,'01002-020','Centro','São Paulo','SP','nao',NULL,NULL,'2024-07-16 20:16:37','2024-07-16 20:17:13',NULL),
(193,'-',1,'01002-020','Centro','São Paulo','SP','nao','2024-07-16 00:00:00','2024-07-16 00:00:00','2024-07-16 20:17:20','2024-07-16 20:22:27',NULL),
(194,'dxN9wHww0p7qqaLEr6xHDYNc8azTi18eB4vhFJuG',1,NULL,'Águas de Lindóia',NULL,NULL,NULL,NULL,NULL,'2024-07-16 20:22:36','2024-07-16 20:22:36',NULL),
(195,'-',NULL,'01002-020','Centro','São Paulo','SP','nao',NULL,NULL,'2024-07-16 20:32:33','2024-07-16 20:32:41',NULL),
(196,'xcvRHOr31SPgfvuYU1dDhCztJB84KrzHrV66GiB2',1,NULL,'Centro',NULL,' SP',NULL,'2024-07-16 00:00:00','2024-07-16 00:00:00','2024-07-16 20:32:47','2024-07-16 20:33:10',NULL),
(197,'-',NULL,'01002-020','Centro','São Paulo','SP','nao',NULL,NULL,'2024-07-17 11:52:35','2024-07-17 11:52:47',NULL),
(198,'-',1,'01002-020','Centro','São Paulo','SP','nao','2024-07-17 00:00:00','2024-07-17 00:00:00','2024-07-17 11:52:52','2024-07-17 11:54:20',NULL),
(199,'us44omfw2BBdMcXQc0L8EWy0F2ZTjCfHUu5w2yNj',1,NULL,'Centro',NULL,' SP',NULL,'2024-07-17 00:00:00','2024-07-24 00:00:00','2024-07-17 11:54:28','2024-07-17 13:07:58',NULL),
(200,'-',NULL,'01002-020','Centro','São Paulo','SP','nao',NULL,NULL,'2024-07-17 17:21:10','2024-07-17 17:21:18',NULL),
(201,'ZJU2Xyu3n3JTGtsbuHWYYMpE1Wii3iY1stwK0MaX',1,NULL,'Centro',NULL,' SP',NULL,'2024-07-17 00:00:00','2024-07-17 00:00:00','2024-07-17 17:21:22','2024-07-17 17:21:55',NULL),
(202,'lVVErMmh5iIAK3GKUF9YvAl4aWZrCZmgoRtHT3OC',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-17 20:48:48','2024-07-17 20:48:48',NULL),
(203,'-',NULL,'12237-875','Residencial de Ville','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-07-17 21:46:49','2024-07-17 21:47:00',NULL),
(204,'W3vaiwBy4SF3MLjHoNYb21JMQbZHQlC6JubEWW51',1,NULL,'Residencial Sao Francisco',NULL,' SP',NULL,'2024-07-17 00:00:00','2024-07-17 00:00:00','2024-07-17 21:47:02','2024-07-17 21:47:11',NULL),
(205,'3ektzrclxMIeMhLUuhl1RjJJl41ALTx55mnSFUCJ',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-18 16:53:10','2024-07-18 16:53:10',NULL),
(206,'-',NULL,'12237-876','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-07-18 16:54:27','2024-07-18 16:57:25',NULL),
(207,'-',1,'12237-876','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-07-18 16:57:28','2024-07-18 18:06:49',NULL),
(208,'KdmbyhvKLDbi9oA2GCOUSYajLli5U3yskXfbxyFj',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-18 18:55:30','2024-07-18 18:55:30',NULL),
(209,'-',NULL,'08594-200','Parque Residencial Marengo','Itaquaquecetuba','SP','nao',NULL,NULL,'2024-07-19 12:47:41','2024-07-19 12:47:54',NULL),
(210,'sslDFsZ1Iijd7yhuZfo5KYH59vNAYYJtVo7iTAwi',1,NULL,'Centro',NULL,' SP',NULL,'2024-07-19 00:00:00','2024-07-19 00:00:00','2024-07-19 12:47:59','2024-07-19 12:49:19',NULL),
(211,'a43FRYsGAyj1MtYbMiLMKOv6pmJ1K2wPCd0VxrZa',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-19 18:53:45','2024-07-19 18:53:45',NULL),
(212,'YLFNo2mJYQo0lgfDEWsc93m7ymyNMyQuIukhSV8d',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-19 19:21:47','2024-07-19 19:21:47',NULL),
(213,'YscRRnjnSYKuiwOu26LyDOHdE9f3RJ4l9HIQ1d2z',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-19 19:26:59','2024-07-19 19:26:59',NULL),
(214,'YOrS59BmVc9n8KKkImIQDLaAEGowiFAi573nZPeE',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-22 13:58:52','2024-07-22 13:58:52',NULL),
(215,'-',NULL,'12237-872','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-07-22 14:06:25','2024-07-22 14:32:20',NULL),
(216,'-',NULL,'12237-872','Conjunto Residencial Trinta e Um de Marco','São José dos Campos','São Paulo','nao',NULL,NULL,'2024-07-22 14:38:02','2024-07-22 14:38:04',NULL),
(217,'WI3fFpUZVQkczv3Y0CZrhAM7MAaoQp7zfcCWBeu0',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-22 17:53:31','2024-07-22 17:53:31',NULL),
(218,'0aUU5EBoEkEF24vYPboSRuoqvr6s0e52L6442i9s',NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-22 00:00:00','2024-07-22 00:00:00','2024-07-22 19:22:44','2024-07-22 20:33:56',NULL),
(219,'6YOf3zdesp2enDj2MbgYEDelOSvgAsFqPkccxdrf',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-23 18:03:24','2024-07-23 18:03:24',NULL),
(220,'2nheF6kSzSQO2tFa3BPixGwvCgqSm6uDR7uFT60A',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-23 18:29:28','2024-07-23 18:29:28',NULL),
(221,'2UxPQaQbAGr9cHng8J5GVCbjB2lLseM6uSP43ykh',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-07-23 19:26:54','2024-07-23 19:26:54',NULL),
(222,'-',NULL,'01002-020','Centro','São Paulo','SP','nao',NULL,NULL,'2024-07-24 13:04:59','2024-07-24 13:05:18',NULL);

/*Table structure for table `media` */

DROP TABLE IF EXISTS `media`;

CREATE TABLE `media` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_franquia` varchar(255) DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `folder_parent` varchar(255) DEFAULT NULL,
  `folder` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=243 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `media` */

insert  into `media`(`id`,`id_franquia`,`file`,`type`,`alt`,`folder_parent`,`folder`,`created_at`,`updated_at`) values 
(20,NULL,'1718720577-banner-facilitrip-1.png','png',NULL,NULL,'uploads/','2024-06-18 14:22:58','2024-06-18 14:22:58'),
(21,NULL,'1718804672-carrnho.png','png',NULL,NULL,'uploads/','2024-06-19 13:44:32','2024-06-19 13:44:32'),
(22,NULL,'1718805454-carrinho-legend-7.png','png',NULL,NULL,'uploads/','2024-06-19 13:57:37','2024-06-19 13:57:37'),
(23,NULL,'1718805457-carrinho-legend-6.png','png',NULL,NULL,'uploads/','2024-06-19 13:57:39','2024-06-19 13:57:39'),
(24,NULL,'1718805475-carrinho-legend-2.png','png',NULL,NULL,'uploads/','2024-06-19 13:57:55','2024-06-19 13:57:55'),
(25,NULL,'1718805475-carrinho-legend-18.png','png',NULL,NULL,'uploads/','2024-06-19 13:57:55','2024-06-19 13:57:55'),
(26,NULL,'1718825537-banheira.png','png',NULL,NULL,'uploads/','2024-06-19 19:32:32','2024-06-19 19:32:32'),
(27,NULL,'1718826344-image-1.png','png',NULL,NULL,'uploads/','2024-06-19 19:45:47','2024-06-19 19:45:47'),
(28,NULL,'1718826361-image-2.png','png',NULL,NULL,'uploads/','2024-06-19 19:46:16','2024-06-19 19:46:16'),
(29,NULL,'1719421156-4-cadeirinhajpg.png','png',NULL,NULL,'uploads/','2024-06-26 16:59:16','2024-06-26 16:59:16'),
(30,NULL,'1719421242-4-bercojpg.png','png',NULL,NULL,'uploads/','2024-06-26 17:00:43','2024-06-26 17:00:43'),
(31,NULL,'1719421416-5-confortojpg.png','png',NULL,NULL,'uploads/','2024-06-26 17:03:36','2024-06-26 17:03:36'),
(32,NULL,'1719421870-d-nq-np-934654-mlu69790711120-062023-o.png','png',NULL,NULL,'uploads/','2024-06-26 17:11:10','2024-06-26 17:11:10'),
(33,NULL,'1719421992-captura-de-tela-2024-06-26-141257.png','png',NULL,NULL,'uploads/','2024-06-26 17:13:12','2024-06-26 17:13:12'),
(34,NULL,'1719423116-captura-de-tela-2024-06-26-143139.png','png',NULL,NULL,'uploads/','2024-06-26 17:31:56','2024-06-26 17:31:56'),
(35,NULL,'1719424535-1280-banheira-dobravel-comfy-safe-acqua-green-safety-1st-s3-637479570398628565.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 17:55:35','2024-06-26 17:55:35'),
(36,NULL,'1719424538-1280-banheira-dobravel-comfy-safe-acqua-green-safety-1st-s2-637479570390571911.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 17:55:38','2024-06-26 17:55:38'),
(37,NULL,'1719424540-1280-banheira-dobravel-comfy-safe-acqua-green-safety-1st-m1-637479570382905694.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 17:55:40','2024-06-26 17:55:40'),
(38,NULL,'1719424543-1280-banheira-dobravel-comfy-safe-acqua-green-safety-1st-m1-637479570382908248.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 17:55:43','2024-06-26 17:55:43'),
(39,NULL,'1719424860-17005780522409796-jpg-gallerybig-iext140530568.png','png',NULL,NULL,'uploads/','2024-06-26 18:01:00','2024-06-26 18:01:00'),
(40,NULL,'1719424862-17005780522509797-jpg-gallerybig-iext140530569.png','png',NULL,NULL,'uploads/','2024-06-26 18:01:02','2024-06-26 18:01:02'),
(41,NULL,'1719424864-17005780522609798-jpg-gallerybig-iext140530570.png','png',NULL,NULL,'uploads/','2024-06-26 18:01:04','2024-06-26 18:01:04'),
(42,NULL,'1719424866-17005780522719799-jpg-gallerybig-iext140530571.png','png',NULL,NULL,'uploads/','2024-06-26 18:01:06','2024-06-26 18:01:06'),
(43,NULL,'1719425495-73d9dfd6-6b98-4171-86fd-8ddb030df3ae56987326banheiradobraveleportatilmediarosababypilbnmr48041600x600.png','png',NULL,NULL,'uploads/','2024-06-26 18:11:35','2024-06-26 18:11:35'),
(44,NULL,'1719425497-aec00a5f-902a-40da-b0f4-fea9c545dc8129988060banheiradobraveleportatilmediarosababypilbnmr48042600x426.png','png',NULL,NULL,'uploads/','2024-06-26 18:11:38','2024-06-26 18:11:38'),
(45,NULL,'1719426578-captura-de-tela-2024-06-26-152623.png','png',NULL,NULL,'uploads/','2024-06-26 18:29:39','2024-06-26 18:29:39'),
(46,NULL,'1719426579-captura-de-tela-2024-06-26-152649.png','png',NULL,NULL,'uploads/','2024-06-26 18:29:39','2024-06-26 18:29:39'),
(47,NULL,'1719426579-captura-de-tela-2024-06-26-152718.png','png',NULL,NULL,'uploads/','2024-06-26 18:29:39','2024-06-26 18:29:39'),
(48,NULL,'1719426579-captura-de-tela-2024-06-26-152744.png','png',NULL,NULL,'uploads/','2024-06-26 18:29:39','2024-06-26 18:29:39'),
(49,NULL,'1719426933-conectores-para-carrinhos-double-kiddo-889-2-45e5dcdec7e812efbb4d225e94e945de.png','png',NULL,NULL,'uploads/','2024-06-26 18:35:33','2024-06-26 18:35:33'),
(50,NULL,'1719426936-conectores-para-carrinhos-double-kiddo-889-4-c3c12ed6bcd3ab895d043c9cd3075c8a.png','png',NULL,NULL,'uploads/','2024-06-26 18:35:36','2024-06-26 18:35:36'),
(51,NULL,'1719427374-captura-de-tela-2024-06-26-154140.png','png',NULL,NULL,'uploads/','2024-06-26 18:42:54','2024-06-26 18:42:54'),
(52,NULL,'1719427374-captura-de-tela-2024-06-26-154200.png','png',NULL,NULL,'uploads/','2024-06-26 18:42:55','2024-06-26 18:42:55'),
(53,NULL,'1719427375-captura-de-tela-2024-06-26-154224.png','png',NULL,NULL,'uploads/','2024-06-26 18:42:55','2024-06-26 18:42:55'),
(54,NULL,'1719428117-captura-de-tela-2024-06-26-155355.png','png',NULL,NULL,'uploads/','2024-06-26 18:55:17','2024-06-26 18:55:17'),
(55,NULL,'1719428117-captura-de-tela-2024-06-26-155415.png','png',NULL,NULL,'uploads/','2024-06-26 18:55:17','2024-06-26 18:55:17'),
(56,NULL,'1719428117-captura-de-tela-2024-06-26-155444.png','png',NULL,NULL,'uploads/','2024-06-26 18:55:17','2024-06-26 18:55:17'),
(57,NULL,'1719428720-03.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 19:05:20','2024-06-26 19:05:20'),
(58,NULL,'1719428720-04.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 19:05:20','2024-06-26 19:05:20'),
(59,NULL,'1719428720-01.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 19:05:20','2024-06-26 19:05:20'),
(60,NULL,'1719428720-02.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 19:05:20','2024-06-26 19:05:20'),
(61,NULL,'1719429287-02.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 19:14:47','2024-06-26 19:14:47'),
(62,NULL,'1719429287-03.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 19:14:47','2024-06-26 19:14:47'),
(63,NULL,'1719429287-04.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 19:14:47','2024-06-26 19:14:47'),
(64,NULL,'1719429287-05.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 19:14:47','2024-06-26 19:14:47'),
(65,NULL,'1719429287-06.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 19:14:47','2024-06-26 19:14:47'),
(66,NULL,'1719429287-01.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 19:14:47','2024-06-26 19:14:47'),
(67,NULL,'1719430889-01.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 19:41:29','2024-06-26 19:41:29'),
(68,NULL,'1719430889-02.jpg','jpg',NULL,NULL,'uploads/','2024-06-26 19:41:29','2024-06-26 19:41:29'),
(69,NULL,'1719582817-02.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 13:53:37','2024-06-28 13:53:37'),
(70,NULL,'1719582817-03.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 13:53:37','2024-06-28 13:53:37'),
(71,NULL,'1719582817-04.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 13:53:38','2024-06-28 13:53:38'),
(72,NULL,'1719582818-01.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 13:53:38','2024-06-28 13:53:38'),
(73,NULL,'1719582913-01.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 13:55:13','2024-06-28 13:55:13'),
(74,NULL,'1719582913-02.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 13:55:13','2024-06-28 13:55:13'),
(75,NULL,'1719583394-03.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 14:03:14','2024-06-28 14:03:14'),
(76,NULL,'1719583394-04.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 14:03:14','2024-06-28 14:03:14'),
(77,NULL,'1719583394-05.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 14:03:14','2024-06-28 14:03:14'),
(78,NULL,'1719583394-01.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 14:03:14','2024-06-28 14:03:14'),
(79,NULL,'1719583394-02.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 14:03:14','2024-06-28 14:03:14'),
(80,NULL,'1719584324-02.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 14:18:44','2024-06-28 14:18:44'),
(81,NULL,'1719584324-03.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 14:18:44','2024-06-28 14:18:44'),
(82,NULL,'1719584324-04.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 14:18:44','2024-06-28 14:18:44'),
(83,NULL,'1719584324-01.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 14:18:44','2024-06-28 14:18:44'),
(84,NULL,'1719584727-01.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 14:25:27','2024-06-28 14:25:27'),
(85,NULL,'1719586534-03.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 14:55:34','2024-06-28 14:55:34'),
(86,NULL,'1719587021-01.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 15:03:41','2024-06-28 15:03:41'),
(87,NULL,'1719587021-02.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 15:03:41','2024-06-28 15:03:41'),
(88,NULL,'1719587283-02.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 15:08:03','2024-06-28 15:08:03'),
(89,NULL,'1719587283-03.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 15:08:03','2024-06-28 15:08:03'),
(90,NULL,'1719587283-04.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 15:08:03','2024-06-28 15:08:03'),
(91,NULL,'1719587283-01.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 15:08:03','2024-06-28 15:08:03'),
(92,NULL,'1719588875-02.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 15:34:35','2024-06-28 15:34:35'),
(93,NULL,'1719588875-03.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 15:34:35','2024-06-28 15:34:35'),
(94,NULL,'1719588875-01.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 15:34:35','2024-06-28 15:34:35'),
(95,NULL,'1719592205-01.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 16:30:06','2024-06-28 16:30:06'),
(96,NULL,'1719593316-01.jpg','jpg',NULL,NULL,'uploads/','2024-06-28 16:48:36','2024-06-28 16:48:36'),
(97,NULL,'1719597193-2.png','png',NULL,NULL,'uploads/','2024-06-28 17:53:13','2024-06-28 17:53:13'),
(98,NULL,'1719597193-3.png','png',NULL,NULL,'uploads/','2024-06-28 17:53:14','2024-06-28 17:53:14'),
(99,NULL,'1719597194-4.png','png',NULL,NULL,'uploads/','2024-06-28 17:53:14','2024-06-28 17:53:14'),
(100,NULL,'1719597194-1.png','png',NULL,NULL,'uploads/','2024-06-28 17:53:14','2024-06-28 17:53:14'),
(101,NULL,'1719597276-2.png','png',NULL,NULL,'uploads/','2024-06-28 17:54:36','2024-06-28 17:54:36'),
(102,NULL,'1719597276-1.png','png',NULL,NULL,'uploads/','2024-06-28 17:54:36','2024-06-28 17:54:36'),
(103,NULL,'1719597342-3.png','png',NULL,NULL,'uploads/','2024-06-28 17:55:42','2024-06-28 17:55:42'),
(104,NULL,'1719597342-4.png','png',NULL,NULL,'uploads/','2024-06-28 17:55:42','2024-06-28 17:55:42'),
(105,NULL,'1719597342-1.png','png',NULL,NULL,'uploads/','2024-06-28 17:55:42','2024-06-28 17:55:42'),
(106,NULL,'1719597342-2.png','png',NULL,NULL,'uploads/','2024-06-28 17:55:42','2024-06-28 17:55:42'),
(107,NULL,'1719597487-2.png','png',NULL,NULL,'uploads/','2024-06-28 17:58:08','2024-06-28 17:58:08'),
(108,NULL,'1719597488-3.png','png',NULL,NULL,'uploads/','2024-06-28 17:58:08','2024-06-28 17:58:08'),
(109,NULL,'1719597488-1.png','png',NULL,NULL,'uploads/','2024-06-28 17:58:08','2024-06-28 17:58:08'),
(110,NULL,'1719597586-2.png','png',NULL,NULL,'uploads/','2024-06-28 17:59:47','2024-06-28 17:59:47'),
(111,NULL,'1719597587-3.png','png',NULL,NULL,'uploads/','2024-06-28 17:59:47','2024-06-28 17:59:47'),
(112,NULL,'1719597587-1.png','png',NULL,NULL,'uploads/','2024-06-28 17:59:47','2024-06-28 17:59:47'),
(113,NULL,'1719597953-4.png','png',NULL,NULL,'uploads/','2024-06-28 18:05:53','2024-06-28 18:05:53'),
(114,NULL,'1719597953-5.png','png',NULL,NULL,'uploads/','2024-06-28 18:05:53','2024-06-28 18:05:53'),
(115,NULL,'1719597953-1.png','png',NULL,NULL,'uploads/','2024-06-28 18:05:53','2024-06-28 18:05:53'),
(116,NULL,'1719597953-2.png','png',NULL,NULL,'uploads/','2024-06-28 18:05:53','2024-06-28 18:05:53'),
(117,NULL,'1719597953-3.png','png',NULL,NULL,'uploads/','2024-06-28 18:05:54','2024-06-28 18:05:54'),
(118,NULL,'1719598055-2.png','png',NULL,NULL,'uploads/','2024-06-28 18:07:35','2024-06-28 18:07:35'),
(119,NULL,'1719598055-3.png','png',NULL,NULL,'uploads/','2024-06-28 18:07:35','2024-06-28 18:07:35'),
(120,NULL,'1719598055-1.png','png',NULL,NULL,'uploads/','2024-06-28 18:07:35','2024-06-28 18:07:35'),
(121,NULL,'1719598128-untitled-design.png','png',NULL,NULL,'uploads/','2024-06-28 18:08:48','2024-06-28 18:08:48'),
(122,NULL,'1719598194-2.png','png',NULL,NULL,'uploads/','2024-06-28 18:09:54','2024-06-28 18:09:54'),
(123,NULL,'1719598194-3.png','png',NULL,NULL,'uploads/','2024-06-28 18:09:54','2024-06-28 18:09:54'),
(124,NULL,'1719598194-4.png','png',NULL,NULL,'uploads/','2024-06-28 18:09:55','2024-06-28 18:09:55'),
(125,NULL,'1719598195-1.png','png',NULL,NULL,'uploads/','2024-06-28 18:09:55','2024-06-28 18:09:55'),
(126,NULL,'1719598592-2.png','png',NULL,NULL,'uploads/','2024-06-28 18:16:32','2024-06-28 18:16:32'),
(127,NULL,'1719598592-3.png','png',NULL,NULL,'uploads/','2024-06-28 18:16:32','2024-06-28 18:16:32'),
(129,NULL,'1721055087-relacao-equipamentos-facilitrip-5.png','png',NULL,NULL,'uploads/','2024-07-15 14:51:27','2024-07-15 14:51:27'),
(130,NULL,'1721055087-relacao-equipamentos-facilitrip-4.png','png',NULL,NULL,'uploads/','2024-07-15 14:51:27','2024-07-15 14:51:27'),
(131,NULL,'1721055087-relacao-equipamentos-facilitrip-3.png','png',NULL,NULL,'uploads/','2024-07-15 14:51:27','2024-07-15 14:51:27'),
(132,NULL,'1721055087-relacao-equipamentos-facilitrip-2.png','png',NULL,NULL,'uploads/','2024-07-15 14:51:28','2024-07-15 14:51:28'),
(133,NULL,'1721055088-relacao-equipamentos-facilitrip-1.png','png',NULL,NULL,'uploads/','2024-07-15 14:51:28','2024-07-15 14:51:28'),
(135,NULL,'1721156895-carrinho-legend-7.png','png',NULL,NULL,'uploads/','2024-07-16 19:08:18','2024-07-16 19:08:18'),
(136,NULL,'1721157360-carrnho.png','png',NULL,NULL,'uploads/','2024-07-16 19:16:00','2024-07-16 19:16:00'),
(137,NULL,'1721237282-carrinho-de-bebe-eva-maxi-cosi-facilitrip-9.png','png',NULL,NULL,'uploads/','2024-07-17 17:28:02','2024-07-17 17:28:02'),
(138,NULL,'1721238589-carrinho-de-bebe-eva-maxi-cosi-facilitrip-9.png','png',NULL,NULL,'uploads/','2024-07-17 17:49:49','2024-07-17 17:49:49'),
(139,NULL,'1721238589-carrinho-de-bebe-eva-maxi-cosi-facilitrip-8.png','png',NULL,NULL,'uploads/','2024-07-17 17:49:49','2024-07-17 17:49:49'),
(140,NULL,'1721238589-carrinho-de-bebe-eva-maxi-cosi-facilitrip-7.png','png',NULL,NULL,'uploads/','2024-07-17 17:49:49','2024-07-17 17:49:49'),
(141,NULL,'1721238589-carrinho-de-bebe-eva-maxi-cosi-facilitrip-6.png','png',NULL,NULL,'uploads/','2024-07-17 17:49:49','2024-07-17 17:49:49'),
(142,NULL,'1721238589-carrinho-de-bebe-eva-maxi-cosi-facilitrip-5.png','png',NULL,NULL,'uploads/','2024-07-17 17:49:49','2024-07-17 17:49:49'),
(143,NULL,'1721238589-carrinho-de-bebe-eva-maxi-cosi-facilitrip-4.png','png',NULL,NULL,'uploads/','2024-07-17 17:49:49','2024-07-17 17:49:49'),
(144,NULL,'1721238589-carrinho-de-bebe-eva-maxi-cosi-facilitrip-3.png','png',NULL,NULL,'uploads/','2024-07-17 17:49:49','2024-07-17 17:49:49'),
(145,NULL,'1721238589-carrinho-de-bebe-eva-maxi-cosi-facilitrip-2.png','png',NULL,NULL,'uploads/','2024-07-17 17:49:49','2024-07-17 17:49:49'),
(146,NULL,'1721238589-carrinho-de-bebe-eva-maxi-cosi-facilitrip-1.png','png',NULL,NULL,'uploads/','2024-07-17 17:49:49','2024-07-17 17:49:49'),
(147,NULL,'1721238589-carrinho-de-bebe-eva-maxi-cosi-facilitrip.png','png',NULL,NULL,'uploads/','2024-07-17 17:49:49','2024-07-17 17:49:49'),
(148,NULL,'1721307470-equipamentos-facilitrip-para-arte.png','png',NULL,NULL,'uploads/','2024-07-18 12:57:50','2024-07-18 12:57:50'),
(149,NULL,'1721307490-37.png','png',NULL,NULL,'uploads/','2024-07-18 12:58:15','2024-07-18 12:58:15'),
(151,NULL,'1721415320-equipamentos-facilitrip.png','png',NULL,NULL,'uploads/','2024-07-19 18:55:20','2024-07-19 18:55:20'),
(152,NULL,'1721415524-copia-de-equipamentos-facilitrip.png','png',NULL,NULL,'uploads/','2024-07-19 18:58:48','2024-07-19 18:58:48'),
(153,NULL,'1721415570-equipamentos-facilitrip-1.png','png',NULL,NULL,'uploads/','2024-07-19 18:59:34','2024-07-19 18:59:34'),
(154,NULL,'1721416693-aviao.png','png',NULL,NULL,'uploads/','2024-07-19 19:18:13','2024-07-19 19:18:13'),
(156,NULL,'1721649287-13.png','png',NULL,NULL,'uploads/','2024-07-22 11:54:47','2024-07-22 11:54:47'),
(157,NULL,'1721649287-14.png','png',NULL,NULL,'uploads/','2024-07-22 11:54:47','2024-07-22 11:54:47'),
(158,NULL,'1721649287-15.png','png',NULL,NULL,'uploads/','2024-07-22 11:54:47','2024-07-22 11:54:47'),
(159,NULL,'1721649287-16.png','png',NULL,NULL,'uploads/','2024-07-22 11:54:47','2024-07-22 11:54:47'),
(160,NULL,'1721649287-17.png','png',NULL,NULL,'uploads/','2024-07-22 11:54:48','2024-07-22 11:54:48'),
(161,NULL,'1721649288-18.png','png',NULL,NULL,'uploads/','2024-07-22 11:54:48','2024-07-22 11:54:48'),
(164,NULL,'1721658128-exemplo5.png','png',NULL,NULL,'uploads/','2024-07-22 14:22:08','2024-07-22 14:22:08'),
(165,NULL,'1721658128-exemplo3.png','png',NULL,NULL,'uploads/','2024-07-22 14:22:08','2024-07-22 14:22:08'),
(166,NULL,'1721658128-exemplo4.png','png',NULL,NULL,'uploads/','2024-07-22 14:22:08','2024-07-22 14:22:08'),
(167,NULL,'1721658128-exemplo1.png','png',NULL,NULL,'uploads/','2024-07-22 14:22:11','2024-07-22 14:22:11'),
(168,NULL,'1721658131-exemplo2.png','png',NULL,NULL,'uploads/','2024-07-22 14:22:11','2024-07-22 14:22:11'),
(169,NULL,'1721660262-13.png','png',NULL,NULL,'uploads/','2024-07-22 14:57:42','2024-07-22 14:57:42'),
(170,NULL,'1721660262-14.png','png',NULL,NULL,'uploads/','2024-07-22 14:57:42','2024-07-22 14:57:42'),
(171,NULL,'1721660262-15.png','png',NULL,NULL,'uploads/','2024-07-22 14:57:42','2024-07-22 14:57:42'),
(172,NULL,'1721660262-16.png','png',NULL,NULL,'uploads/','2024-07-22 14:57:42','2024-07-22 14:57:42'),
(173,NULL,'1721660262-17.png','png',NULL,NULL,'uploads/','2024-07-22 14:57:42','2024-07-22 14:57:42'),
(174,NULL,'1721660262-18.png','png',NULL,NULL,'uploads/','2024-07-22 14:57:42','2024-07-22 14:57:42'),
(175,NULL,'1721660767-20.png','png',NULL,NULL,'uploads/','2024-07-22 15:06:07','2024-07-22 15:06:07'),
(176,NULL,'1721660767-21.png','png',NULL,NULL,'uploads/','2024-07-22 15:06:07','2024-07-22 15:06:07'),
(177,NULL,'1721660767-22.png','png',NULL,NULL,'uploads/','2024-07-22 15:06:07','2024-07-22 15:06:07'),
(178,NULL,'1721660767-23.png','png',NULL,NULL,'uploads/','2024-07-22 15:06:07','2024-07-22 15:06:07'),
(179,NULL,'1721665836-25.png','png',NULL,NULL,'uploads/','2024-07-22 16:30:36','2024-07-22 16:30:36'),
(180,NULL,'1721665836-26.png','png',NULL,NULL,'uploads/','2024-07-22 16:30:36','2024-07-22 16:30:36'),
(181,NULL,'1721665836-27.png','png',NULL,NULL,'uploads/','2024-07-22 16:30:36','2024-07-22 16:30:36'),
(182,NULL,'1721665836-28.png','png',NULL,NULL,'uploads/','2024-07-22 16:30:36','2024-07-22 16:30:36'),
(183,NULL,'1721665836-29.png','png',NULL,NULL,'uploads/','2024-07-22 16:30:36','2024-07-22 16:30:36'),
(184,NULL,'1721665836-30.png','png',NULL,NULL,'uploads/','2024-07-22 16:30:36','2024-07-22 16:30:36'),
(185,NULL,'1721666563-34.png','png',NULL,NULL,'uploads/','2024-07-22 16:42:43','2024-07-22 16:42:43'),
(186,NULL,'1721666563-35.png','png',NULL,NULL,'uploads/','2024-07-22 16:42:43','2024-07-22 16:42:43'),
(187,NULL,'1721666563-36.png','png',NULL,NULL,'uploads/','2024-07-22 16:42:43','2024-07-22 16:42:43'),
(188,NULL,'1721666563-37.png','png',NULL,NULL,'uploads/','2024-07-22 16:42:43','2024-07-22 16:42:43'),
(189,NULL,'1721666563-38.png','png',NULL,NULL,'uploads/','2024-07-22 16:42:43','2024-07-22 16:42:43'),
(190,NULL,'1721667066-40.png','png',NULL,NULL,'uploads/','2024-07-22 16:51:06','2024-07-22 16:51:06'),
(191,NULL,'1721667066-41.png','png',NULL,NULL,'uploads/','2024-07-22 16:51:06','2024-07-22 16:51:06'),
(192,NULL,'1721667066-42.png','png',NULL,NULL,'uploads/','2024-07-22 16:51:06','2024-07-22 16:51:06'),
(193,NULL,'1721667066-43.png','png',NULL,NULL,'uploads/','2024-07-22 16:51:06','2024-07-22 16:51:06'),
(194,NULL,'1721667066-44.png','png',NULL,NULL,'uploads/','2024-07-22 16:51:06','2024-07-22 16:51:06'),
(195,NULL,'1721667066-45.png','png',NULL,NULL,'uploads/','2024-07-22 16:51:06','2024-07-22 16:51:06'),
(196,NULL,'1721667066-46.png','png',NULL,NULL,'uploads/','2024-07-22 16:51:06','2024-07-22 16:51:06'),
(197,NULL,'1721667066-47.png','png',NULL,NULL,'uploads/','2024-07-22 16:51:06','2024-07-22 16:51:06'),
(198,NULL,'1721668529-49.png','png',NULL,NULL,'uploads/','2024-07-22 17:15:32','2024-07-22 17:15:32'),
(199,NULL,'1721668532-50.png','png',NULL,NULL,'uploads/','2024-07-22 17:15:34','2024-07-22 17:15:34'),
(200,NULL,'1721668534-51.png','png',NULL,NULL,'uploads/','2024-07-22 17:15:37','2024-07-22 17:15:37'),
(201,NULL,'1721668537-52.png','png',NULL,NULL,'uploads/','2024-07-22 17:15:40','2024-07-22 17:15:40'),
(202,NULL,'1721668540-53.png','png',NULL,NULL,'uploads/','2024-07-22 17:15:43','2024-07-22 17:15:43'),
(203,NULL,'1721668543-54.png','png',NULL,NULL,'uploads/','2024-07-22 17:15:46','2024-07-22 17:15:46'),
(206,NULL,'1721671299-foto5.jpeg','jpeg',NULL,NULL,'uploads/','2024-07-22 18:01:40','2024-07-22 18:01:40'),
(207,NULL,'1721671300-fotoc4.jpeg','jpeg',NULL,NULL,'uploads/','2024-07-22 18:01:41','2024-07-22 18:01:41'),
(208,NULL,'1721671301-fotoc3.jpeg','jpeg',NULL,NULL,'uploads/','2024-07-22 18:01:42','2024-07-22 18:01:42'),
(209,NULL,'1721671302-fotoc2.jpeg','jpeg',NULL,NULL,'uploads/','2024-07-22 18:01:42','2024-07-22 18:01:42'),
(210,NULL,'1721671302-fotoc1.jpeg','jpeg',NULL,NULL,'uploads/','2024-07-22 18:01:43','2024-07-22 18:01:43'),
(211,NULL,'1721673546-63.png','png',NULL,NULL,'uploads/','2024-07-22 18:39:06','2024-07-22 18:39:06'),
(212,NULL,'1721673546-64.png','png',NULL,NULL,'uploads/','2024-07-22 18:39:06','2024-07-22 18:39:06'),
(213,NULL,'1721673546-65.png','png',NULL,NULL,'uploads/','2024-07-22 18:39:06','2024-07-22 18:39:06'),
(214,NULL,'1721673546-66.png','png',NULL,NULL,'uploads/','2024-07-22 18:39:06','2024-07-22 18:39:06'),
(215,NULL,'1721673546-67.png','png',NULL,NULL,'uploads/','2024-07-22 18:39:06','2024-07-22 18:39:06'),
(216,NULL,'1721673546-68.png','png',NULL,NULL,'uploads/','2024-07-22 18:39:06','2024-07-22 18:39:06'),
(217,NULL,'1721673947-75.png','png',NULL,NULL,'uploads/','2024-07-22 18:45:47','2024-07-22 18:45:47'),
(218,NULL,'1721673947-76.png','png',NULL,NULL,'uploads/','2024-07-22 18:45:47','2024-07-22 18:45:47'),
(219,NULL,'1721677836-78.png','png',NULL,NULL,'uploads/','2024-07-22 19:50:39','2024-07-22 19:50:39'),
(220,NULL,'1721677839-79.png','png',NULL,NULL,'uploads/','2024-07-22 19:50:43','2024-07-22 19:50:43'),
(221,NULL,'1721677843-80.png','png',NULL,NULL,'uploads/','2024-07-22 19:50:46','2024-07-22 19:50:46'),
(222,NULL,'1721677846-81.png','png',NULL,NULL,'uploads/','2024-07-22 19:50:50','2024-07-22 19:50:50'),
(223,NULL,'1721678457-87.png','png',NULL,NULL,'uploads/','2024-07-22 20:00:58','2024-07-22 20:00:58'),
(224,NULL,'1721678675-81.png','png',NULL,NULL,'uploads/','2024-07-22 20:04:35','2024-07-22 20:04:35'),
(225,NULL,'1721678675-82.png','png',NULL,NULL,'uploads/','2024-07-22 20:04:35','2024-07-22 20:04:35'),
(226,NULL,'1721679866-banner2.jpeg','jpeg',NULL,NULL,'uploads/','2024-07-22 20:24:26','2024-07-22 20:24:26'),
(227,NULL,'1721679932-banner1.jpeg','jpeg',NULL,NULL,'uploads/','2024-07-22 20:25:33','2024-07-22 20:25:33'),
(228,NULL,'1721757884-81.png','png',NULL,NULL,'uploads/','2024-07-23 18:04:49','2024-07-23 18:04:49'),
(229,NULL,'1721757889-82.png','png',NULL,NULL,'uploads/','2024-07-23 18:04:56','2024-07-23 18:04:56'),
(230,NULL,'1721758476-84.png','png',NULL,NULL,'uploads/','2024-07-23 18:14:40','2024-07-23 18:14:40'),
(231,NULL,'1721758480-85.png','png',NULL,NULL,'uploads/','2024-07-23 18:14:43','2024-07-23 18:14:43'),
(232,NULL,'1721758483-86.png','png',NULL,NULL,'uploads/','2024-07-23 18:14:47','2024-07-23 18:14:47'),
(233,NULL,'1721763255-fotoprod10.jpg','jpg',NULL,NULL,'uploads/','2024-07-23 19:34:16','2024-07-23 19:34:16'),
(234,NULL,'1721763256-fotoprod9.jpg','jpg',NULL,NULL,'uploads/','2024-07-23 19:34:17','2024-07-23 19:34:17'),
(235,NULL,'1721763257-fotoprod8.jpg','jpg',NULL,NULL,'uploads/','2024-07-23 19:34:18','2024-07-23 19:34:18'),
(236,NULL,'1721763258-fotoprod7.jpg','jpg',NULL,NULL,'uploads/','2024-07-23 19:34:19','2024-07-23 19:34:19'),
(237,NULL,'1721763259-fotoprod6.jpg','jpg',NULL,NULL,'uploads/','2024-07-23 19:34:20','2024-07-23 19:34:20'),
(238,NULL,'1721763260-fotoprod5.jpg','jpg',NULL,NULL,'uploads/','2024-07-23 19:34:21','2024-07-23 19:34:21'),
(239,NULL,'1721763261-fotoprod4.jpg','jpg',NULL,NULL,'uploads/','2024-07-23 19:34:22','2024-07-23 19:34:22'),
(240,NULL,'1721763262-fotoprod3.jpg','jpg',NULL,NULL,'uploads/','2024-07-23 19:34:23','2024-07-23 19:34:23'),
(241,NULL,'1721763263-fotoprod2.jpg','jpg',NULL,NULL,'uploads/','2024-07-23 19:34:24','2024-07-23 19:34:24'),
(242,NULL,'1721763264-fotoprod1.jpg','jpg',NULL,NULL,'uploads/','2024-07-23 19:34:24','2024-07-23 19:34:24');

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`migration`,`batch`) values 
(1,'2014_10_12_0000014_create_users_table',1),
(2,'2014_10_12_100003_create_password_reset_tokens_table',1),
(3,'2019_08_19_000003_create_failed_jobs_table',1),
(4,'2019_12_14_000001_create_personal_access_tokens_table',1),
(5,'2024_03_23_142146_create_dados_clientes_table',1),
(6,'2024_03_23_142420_create_franquias_table',1),
(7,'2024_03_23_143018_create_media_table',1),
(8,'2024_03_23_143250_create_cupons_table',1),
(9,'2024_03_23_143903_create_pedidos_table',1),
(10,'2024_04_22_161549_create_base_conhecimentos_table',1),
(11,'2024_04_22_162714_create_base_conhecimento_categorias_table',1),
(12,'2024_04_22_165403_create_configuracoes_table',1),
(13,'2024_04_22_171259_create_banners_table',1),
(14,'2024_04_22_171952_create_regiao_atendidas_table',1),
(15,'2024_04_22_173102_create_avaliacoes_table',1),
(16,'2024_04_22_175433_create_produto_categorias_table',1),
(17,'2024_04_22_180454_create_produtos_table',1),
(18,'2024_04_22_181955_create_produtos_caracteristicas_table',1),
(19,'2024_04_22_183048_create_produtos_videos_table',1),
(20,'2024_04_22_183536_create_produtos_fotos_table',1),
(21,'2024_04_22_184542_create_estoques_table',1),
(22,'2024_05_08_145856_create_itens_pedido_table',1),
(23,'2024_05_08_152123_create_entrega_pedido_table',1);

/*Table structure for table `password_reset_tokens` */

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `password_reset_tokens` */

/*Table structure for table `pedidos` */

DROP TABLE IF EXISTS `pedidos`;

CREATE TABLE `pedidos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `numero` varchar(255) NOT NULL,
  `id_franquia` bigint(20) DEFAULT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `id_endereco_entrega` bigint(20) DEFAULT NULL,
  `id_endereco_devolucao` bigint(20) DEFAULT NULL,
  `id_forma_pagamento` bigint(20) DEFAULT NULL,
  `gateway_pagamento` varchar(255) DEFAULT NULL,
  `id_transacao` varchar(255) DEFAULT NULL,
  `valor_taxa` decimal(10,2) DEFAULT NULL,
  `valor_frete` decimal(10,2) DEFAULT NULL,
  `tipo_frete` enum('economico','expresso') DEFAULT NULL,
  `valor_desconto` decimal(10,2) DEFAULT NULL,
  `valor_liquido` decimal(10,2) DEFAULT NULL,
  `valor_total_produtos` decimal(10,2) DEFAULT NULL,
  `valor_total` decimal(10,2) DEFAULT NULL,
  `id_cupom` bigint(20) DEFAULT NULL,
  `observacoes` varchar(255) DEFAULT NULL,
  `nome_receber` varchar(255) DEFAULT NULL,
  `telefone_receber` varchar(255) DEFAULT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `qr_code_url` varchar(255) DEFAULT NULL,
  `id_status` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `pedidos` */

/*Table structure for table `perguntas_frequentes` */

DROP TABLE IF EXISTS `perguntas_frequentes`;

CREATE TABLE `perguntas_frequentes` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `id_produto` bigint(20) DEFAULT NULL,
  `id_cliente` bigint(20) DEFAULT NULL,
  `pergunta` longtext DEFAULT NULL,
  `resposta` longtext DEFAULT NULL,
  `status` enum('ativo','inativo') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Data for the table `perguntas_frequentes` */

insert  into `perguntas_frequentes`(`id`,`id_produto`,`id_cliente`,`pergunta`,`resposta`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(4,12,NULL,'dfhhfghgfh',NULL,'ativo','2024-06-19 14:32:07','2024-06-19 14:32:07',NULL),
(5,12,11,'teste',NULL,'ativo','2024-06-19 18:53:57','2024-06-19 18:53:57',NULL),
(6,12,11,'teste',NULL,'ativo','2024-06-19 18:54:21','2024-06-19 18:54:21',NULL),
(7,12,NULL,'teste','teste','ativo','2024-06-21 19:00:21','2024-06-21 19:01:25',NULL);

/*Table structure for table `personal_access_tokens` */

DROP TABLE IF EXISTS `personal_access_tokens`;

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `personal_access_tokens` */

/*Table structure for table `produto_categorias` */

DROP TABLE IF EXISTS `produto_categorias`;

CREATE TABLE `produto_categorias` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `descricao` longtext NOT NULL,
  `id_parent` int(11) DEFAULT NULL,
  `id_media` int(11) DEFAULT NULL,
  `status` enum('ativo','inativo') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `produto_categorias` */

insert  into `produto_categorias`(`id`,`nome`,`slug`,`descricao`,`id_parent`,`id_media`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(7,'Carrinho de Passeio','carrinho-de-passeio-7','Carrinho de Passeio',NULL,21,'ativo','2024-06-19 13:44:57','2024-06-19 13:44:57',NULL),
(8,'Banheiras','banheiras-8','Banheiras',NULL,35,'ativo','2024-06-19 19:35:16','2024-06-28 14:21:43',NULL),
(9,'Cadeirinha para carro','cadeirinha-para-carro-9','Cadeirinha para carro',NULL,29,'ativo','2024-06-26 16:59:37','2024-06-26 16:59:37',NULL),
(10,'Berço','berco-10','Berço',NULL,30,'ativo','2024-06-26 17:02:19','2024-06-26 17:02:19',NULL),
(11,'Bebê conforto','bebe-conforto-11','Bebê conforto',NULL,31,'ativo','2024-06-26 17:04:09','2024-06-26 17:04:09',NULL),
(12,'Cadeira de alimentação','cadeira-de-alimentacao-12','Cadeira de alimentação',NULL,32,'ativo','2024-06-26 17:11:57','2024-06-26 17:11:57',NULL),
(13,'Outros','outros-13','Outros',NULL,33,'ativo','2024-06-26 17:15:07','2024-06-26 17:15:07',NULL),
(14,'teste','teste-14','aaaaaa',NULL,218,'ativo','2024-07-22 19:25:18','2024-07-22 19:25:25','2024-07-22 19:25:25'),
(15,'Acessórios Adicionais','acessorios-adicionais-15','Acessórios Adicionais  para viagem',NULL,217,'ativo','2024-07-22 19:37:48','2024-07-22 19:37:48',NULL);

/*Table structure for table `produtos` */

DROP TABLE IF EXISTS `produtos`;

CREATE TABLE `produtos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `id_categoria` int(11) DEFAULT NULL,
  `marca` varchar(255) DEFAULT NULL,
  `descricao` longtext DEFAULT NULL,
  `idade` varchar(255) DEFAULT NULL,
  `valor_base_diaria` decimal(10,2) DEFAULT NULL,
  `peso_maximo` varchar(255) DEFAULT NULL,
  `tempo_entrega` varchar(255) DEFAULT NULL,
  `orientacoes` longtext DEFAULT NULL,
  `tipo` enum('aluguel','venda') DEFAULT NULL,
  `id_produto_relacionado` int(20) DEFAULT NULL,
  `id_produto_recomendado` bigint(20) DEFAULT NULL,
  `status` enum('ativo','inativo') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `produtos` */

insert  into `produtos`(`id`,`nome`,`slug`,`id_categoria`,`marca`,`descricao`,`idade`,`valor_base_diaria`,`peso_maximo`,`tempo_entrega`,`orientacoes`,`tipo`,`id_produto_relacionado`,`id_produto_recomendado`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(12,'Carrinho de Bebê Legend','carrinho-de-bebe-legend-12',7,'Infanti','O carrinho Legend da Infanti possui estrutura leve de\r\nalumínio, com acabamento cromado, para um visual\r\nmoderno e tecidos macios com toque diferenciado. O\r\nfechamento é compacto e rápido, feito com apenas uma das\r\nmãos e possui também alça para carregar. Toda a praticidade\r\nque desejamos com o conforto que o bebê merece.\r\nFechamento compacto com alça para carregar. Capota ampla\r\ncom aba de sol, visor de imã e proteção UV50+. Abertura\r\ntraseira super ampla com zíper e tela de proteção.\r\nAcompanha mosquiteiro para proteção contra insetos e que\r\nbarra luz excessiva. Barra frontal com abertura central.\r\nAcopla ao Bebê Conforto Fly Infanti.','36',100.00,'15',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-19 13:59:07','2024-06-26 18:12:58','2024-06-26 18:12:58'),
(13,'Carrinho de Bebê Lucca','carrinho-de-bebe-lucca-13',7,'Infanti','O carrinho Lucca é um companheiro versátil e confortável para pais e bebês.\r\nProjetado para uso desde o nascimento até por volta dos 4 anos, oferece um\r\nencosto reclinável em múltiplas posições para acompanhar o crescimento do\r\nbebê. Com rodas dianteiras e traseiras com suspensão, proporciona um passeio\r\nsuave em qualquer fase. A capota com proteção UV50+ e janela de ventilação\r\nmantém o bebê protegido e confortável, enquanto os pais podem ficar de olho\r\natravés do visor na capota. Com um porta-copos conveniente para os adultos e\r\num freio de único ponto de acionamento, oferece praticidade no dia a dia. Além\r\ndisso, possui uma barra frontal forrada e removível para maior conforto das\r\nmãos do bebê, e uma bolsa de transporte para facilitar o transporte. O carrinho\r\nLucca é uma escolha inteligente e confortável para famílias em movimento.',NULL,120.00,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-19 14:49:17','2024-06-26 18:13:02','2024-06-26 18:12:58'),
(14,'Banheira Rosa P - Baby Pil','banheira-rosa-p-baby-pil-14',8,'Baby pil','<div>A banheira dobrável da Baby Pil possui dreno duplo tornando o esvaziamento rápido e fácil. Conta com um plug de sílica gel sensível que muda de cor conforme a temperatura da água, evitando que fique muito quente ou fria [Acima de 37 graus fica vermelho e abaixo de 37 fica azul]. A banheira possui pé dobrável antiderrapante e suporta até 20 litros de água. É maleável e resistente. Possui 2 regulagens de altura. A primeira para ser utilizada desde recém-nascido até os 10 meses e a segunda mais funda a partir de 10 meses recomendado até os 03 anos de idade.&nbsp;<br></div><div><br></div>','0 a 3 anos',100.00,'80',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-19 19:46:39','2024-07-19 18:33:51','2024-07-19 18:33:51'),
(15,'Banheira do bebê dobrável Banheira turística Dreno','banheira-do-bebe-dobravel-banheira-turistica-dreno-15',8,'Ecotoys','Dedicado às crianças desde os primeiros dias de vida Construção estável (plástico, silicone) Tampa de drenagem que muda de cor quando a água está muito quente&nbsp;','0 a 12 meses',100.00,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 17:31:10','2024-07-19 18:33:55','2024-07-19 18:33:55'),
(16,'Banheira do bebê dobrável Banheira turística Dreno','banheira-do-bebe-dobravel-banheira-turistica-dreno-16',8,'Ecotoys','Dedicado às crianças desde os primeiros dias de vida Construção estável (plástico, silicone) Tampa de drenagem que muda de cor quando a água está muito quente&nbsp;','0 a 12 meses',100.00,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 17:31:14','2024-06-26 17:50:06','2024-06-26 17:50:06'),
(17,'Banheira do bebê dobrável Banheira turística Dreno','banheira-do-bebe-dobravel-banheira-turistica-dreno-17',8,'Ecotoys','Dedicado às crianças desde os primeiros dias de vida Construção estável (plástico, silicone) Tampa de drenagem que muda de cor quando a água está muito quente&nbsp;','0 a 12 meses',100.00,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 17:31:15','2024-06-26 17:49:53','2024-06-26 17:49:53'),
(18,'Banheira do bebê dobrável Banheira turística Dreno','banheira-do-bebe-dobravel-banheira-turistica-dreno-18',8,'Ecotoys','Dedicado às crianças desde os primeiros dias de vida Construção estável (plástico, silicone) Tampa de drenagem que muda de cor quando a água está muito quente&nbsp;','0 a 12 meses',100.00,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 17:32:18','2024-06-26 17:49:56','2024-06-26 17:49:56'),
(19,'Banheira dobrável Comfy & Safe Acqua Green - Safety 1st','banheira-dobravel-comfy-safe-acqua-green-safety-1st-19',8,'Safety 1st','Seu tamanho é ideal para deixá-la atrás da porta sem ocupar muito espação e seus pezinhos dobráveis são práticos e a deixa fixa no chão com segurança. Ela já acompanha um suporte para recém nascidos e é indicada para bebês de até 30kg, ou seja, irá acompanhar o crescimento do seu filho. A banheira Comfy and Safe ainda possui uma válvula de escoamento, porta objetos e porta chuveirinho, na cor verde ela é perfeita para deixar o banho do bebê seguro e confortável.',NULL,100.00,'30',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 17:56:39','2024-07-19 18:33:58','2024-07-19 18:33:58'),
(20,'Safety Smart Vision 110V/220V branco 3.2 polegadas','safety-smart-vision-110v220v-branco-32-polegadas-20',13,'Safety 1st','Desenvolvida com todo cuidado para seu pequeno(a)!\r\nTela de 3.2’’, alcance de até 260m, visão noturna, tecnologia Talk Back, bateria de longa duração e\r\nmuito mais!\r\nA Smart Vision da Safety 1st é a babá eletrônica para quem procura tranquilidade e segurança, dia\r\ne noite. Foi pensada para ter seu filho(a) sempre\r\ncom você, independente do ambiente da casa em que esteja. Possui um alcance de até 260m,\r\nconexão Wireless de 2.4G, bateria recarregável de longa\r\nduração, visão noturna e a tecnologia Talk Back, que permite que você fale com seu bebê à\r\ndistância.\r\nFocada em cuidar do seu bebê, ela possui sensor de temperatura que mede quantos graus está no\r\nambiente, 8 canções de ninar para deixar o soninho\r\nmais gostoso e acionamento por voz, que liga o monitor ao menor ruído. Tudo isso em seu monitor\r\ncolorido de 3.2’’.\r\nSeu design é clean e moderno , e vai bem com qualquer ambiente. Possui suporte para vários\r\nidiomas e ainda é possível ajustar o alarme para um alerta\r\nem horários específicos.',NULL,100.00,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 18:25:10','2024-07-19 18:34:01','2024-07-19 18:34:01'),
(21,'Conectores para carrinhos - Double (Kiddo)','conectores-para-carrinhos-double-kiddo-21',7,'Kiddo','transforma dois carrinhos individuais em carrinho duplo.\r\nfacilita o manuseio de dois carrinhos ao mesmo tempo. para fechar os carrinhos, não precisa\r\ndesconectar',NULL,100.00,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 18:36:09','2024-07-19 18:34:04','2024-07-19 18:34:04'),
(22,'Stroller Ride Board Universal Standing Removível Multi','stroller-ride-board-universal-standing-removivel-multi-22',7,'Generic','<div>: A prancha planadora Rider é projetada com um sistema de encaixe universal</div><div>que se adapta a quase todos os carrinhos de bebê, eliminando questões de compatibilidade.</div><div>Ampla faixa etária: a prancha planadora de carrinho é adequada para crianças de 2 a 7 anos,</div><div>pesando até 25 kg (55 libras). A prancha se adapta perfeitamente a crianças de várias faixas</div><div>etárias. Vários modos: o assento removível permite que as crianças se sentem ou fiquem em pé.</div><div>Quando não estiver em uso, a prancha pode ser convenientemente armazenada usando a alça de</div><div>armazenamento embutida. Versátil em vários cenários: seja fazendo compras, indo ao</div><div>supermercado, passeando no parque ou viajando, a instalação da prancha de carrinho permite que</div><div>seu filho se mova com mais liberdade e se divirta mais. ABS: cuidadosamente projetado e feito</div><div>com materiais ABS, garantindo uma experiência de usuário segura, estável e confortável. Oferecer</div><div>o melhor para seu filho significa proporcionar a ele um ambiente feliz para crescer.</div><div><br></div>','2 a 7 anos',100.00,'25',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 18:40:24','2024-07-19 18:34:07','2024-07-19 18:34:07'),
(23,'Stroller Ride Board Universal Standing Removível Multi','stroller-ride-board-universal-standing-removivel-multi-23',7,'Generic','<div>: A prancha planadora Rider é projetada com um sistema de encaixe universal</div><div>que se adapta a quase todos os carrinhos de bebê, eliminando questões de compatibilidade.</div><div>Ampla faixa etária: a prancha planadora de carrinho é adequada para crianças de 2 a 7 anos,</div><div>pesando até 25 kg (55 libras). A prancha se adapta perfeitamente a crianças de várias faixas</div><div>etárias. Vários modos: o assento removível permite que as crianças se sentem ou fiquem em pé.</div><div>Quando não estiver em uso, a prancha pode ser convenientemente armazenada usando a alça de</div><div>armazenamento embutida. Versátil em vários cenários: seja fazendo compras, indo ao</div><div>supermercado, passeando no parque ou viajando, a instalação da prancha de carrinho permite que</div><div>seu filho se mova com mais liberdade e se divirta mais. ABS: cuidadosamente projetado e feito</div><div>com materiais ABS, garantindo uma experiência de usuário segura, estável e confortável. Oferecer</div><div>o melhor para seu filho significa proporcionar a ele um ambiente feliz para crescer.</div><div><br></div>','2 a 7 anos',100.00,'25',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 18:43:29','2024-06-28 18:02:06','2024-06-28 18:02:06'),
(24,'Carrinho De Bebê De Passeio Maxi-cosi Eva Ts Trio','carrinho-de-bebe-de-passeio-maxi-cosi-eva-ts-trio-24',7,'Maxi-Cosi','<div>A cor principal é cinza.</div><div>Carrinho de bebê e base para o carro.</div><div>Com 3 posições para reclinar.</div><div>Com freios, capota retrátil e sistema de suspensão.</div><div>Possui capota com visor.</div><div>Possui tecido removível.</div><div>Possui tiras ajustáveis.</div><div>Acessórios incluídos: almofadas</div><div><br></div>',NULL,100.00,'15',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 18:52:09','2024-06-26 19:19:41','2024-06-26 19:19:41'),
(25,'Carrinho De Bebê De Paseio Maxi-cosi Eva Ts Trio','carrinho-de-bebe-de-paseio-maxi-cosi-eva-ts-trio-25',7,'Maxi-Cosi','<div>A cor principal é cinza.</div><div>Carrinho de bebê e base para o carro.</div><div>Com 3 posições para reclinar.</div><div>Dimensões do carrinho aberto: 49 cm de largura x 106 cm de altura.</div><div>Com freios, capota retrátil e sistema de suspensão.</div><div>Possui capota com visor.</div><div>Possui tecido removível.</div><div>Possui tiras ajustáveis.</div><div>Acessórios incluídos: almofadas</div><div><br></div>',NULL,100.00,'15',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 18:56:23','2024-07-19 18:34:11','2024-07-19 18:34:11'),
(26,'Carrinho Nuna Pepp Luxx','carrinho-nuna-pepp-luxx-26',7,'Luxx','<font style=\"box-sizing: inherit; color: rgb(68, 68, 68); font-family: Lato, sans-serif; font-size: 17.28px; text-align: justify; vertical-align: inherit;\">O famoso empurrão com uma mão da linha Pepp é conseguido graças ao seu formato particular com centro de gravidade mais baixo. As rodas mais largas são equipadas com suspensão e boas até para as calçadas irregulares da cidade, são dobradas na frente para melhor estabilidade. O próprio sistema de suspensão também é complementado com a flexibilidade natural do chassi em forma de L.</font>','0 a 30 meses',100.00,'18',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 19:06:51','2024-07-19 18:34:15','2024-07-19 18:34:15'),
(27,'Conjunto Travel System Legend Trio Fly Cinza - Infanti','conjunto-travel-system-legend-trio-fly-cinza-infanti-27',7,'Infanti','<span style=\"color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\">O conjunto Travel System Legend Ts Trio Fly da Infanti é composto pelo bebê conforto Fly, base veicular Elos e o carrinho Legend, com estrutura leve de alumínio, acabamento cromado, para um visual moderno e tecidos macios com toque diferenciado. O fechamento é compacto e rápido, feito com apenas uma das mãos e possui também alça para carregar. Toda a praticidade que desejamos com o conforto que o bebê merece. O conforto extra é garantido pela forração do assento, em tecido com espuma, macio e respirável, e 3 posições de inclinação para os bebês recém-nascidos e maiores. A capota com proteção UV50+, é bem ampla, com quebra-sol e tem visor com fechamento em imã, confeccionada em tecido esportivo, que não amassa e é muito macio ao toque, tem bolso com zíper para pequenos objetos, com capacidade para 2 kg e mais uma abertura gigante, com zíper e tela, na parte traseira, para visualizar facilmente todo o interior do carrinho, além de deixar mais arejado e fresquinho para o bebê quando necessário.</span>',NULL,100.00,'13',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 19:16:42','2024-07-19 18:34:37','2024-07-19 18:34:37'),
(28,'Carrinho de Bebê DuoLee Galzerano','carrinho-de-bebe-duolee-galzerano-28',7,'Galzerano','<div>O Duolee é um carrinho para gêmeos ou crianças de idades diferentes prático, moderno, sofisticado e fácil de transportar. Oferece conforto, segurança e a qualidade que o seu bebê merece.<br></div>',NULL,100.00,'15',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 19:42:05','2024-07-19 18:34:41','2024-07-19 18:34:41'),
(29,'Ingenuity Multi Assento Baby Base 2 Em 1','ingenuity-multi-assento-baby-base-2-em-1-29',12,'Ingenuity','<p>A Cadeira de Alimentação Baby Base 2 em 1 da Ingenuity é ideal para os momentos de refeição&nbsp;<span style=\"font-size: 1rem; background-color: var(--bs-card-bg); text-align: var(--bs-body-text-align);\">e também para os momentos de atividades, mantendo o bebê sempre seguro e confortável.</span></p><p>Recomendado para uso a partir de 6 meses até 36 meses ou 15Kg.</p><p>O produto possui 2 modos de uso: no chão ou encaixado em uma cadeira de jantar para uso&nbsp;<span style=\"font-size: 1rem; background-color: var(--bs-card-bg); text-align: var(--bs-body-text-align);\">como assento de elevação.</span></p><p>A base para bebês da Ingenuity pode ser facilmente acoplada às cadeiras para que seu bebê&nbsp;<span style=\"font-size: 1rem; background-color: var(--bs-card-bg); text-align: var(--bs-body-text-align);\">possa sentar-se mais alto e participar dos momentos das refeições em família, ou também&nbsp;</span><span style=\"font-size: 1rem; background-color: var(--bs-card-bg); text-align: var(--bs-body-text-align);\">funciona como uma cadeira no chão durante as brincadeiras. Mantendo o bebê confortável e&nbsp;</span><span style=\"font-size: 1rem; background-color: var(--bs-card-bg); text-align: var(--bs-body-text-align);\">seguro!</span></p><p>Além disso, acompanha sua própria bandeja, que pode ser removida quando não está em uso e&nbsp;<span style=\"font-size: 1rem; background-color: var(--bs-card-bg); text-align: var(--bs-body-text-align);\">facilmente encaixada abaixo do assento, facilitando o armazenamento e transporte.</span></p><p>A inserção de espuma oferece amortecimento e conforto extra para o bebê e pode ser removida&nbsp;<span style=\"font-size: 1rem; background-color: var(--bs-card-bg); text-align: var(--bs-body-text-align);\">para que o assento permaneça confortável e se ajuste à medida que a criança cresce.</span></p><p>            \r\n        </p>','6 meses a 4 anos',100.00,'15',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 20:03:11','2024-07-19 18:34:44','2024-07-19 18:34:44'),
(30,'Cadeira Alimentação Multi Assento Bumbo','cadeira-alimentacao-multi-assento-bumbo-30',12,'Bumbo','<div>O multi assento possui altura ajustável, almofada de espuma macia removível&nbsp;<span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">que pode ser armazenada dentro do assento, cinto de segurança de 3 pontas&nbsp;</span><span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">que DEVE ser sempre usado, cinto retrátil para fixar o assento na cadeira,</span></div><div>bandeja removível que pode ser guardada no próprio multi assento e com 2&nbsp;<span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">ajustes de altura para acomodar seu filho em crescimento.</span></div><div>Com 3 opções de uso de acordo com a idade da criança.</div><div>1) assento de chão, para crianças que já sentam eretas, com uso da bandeja ou&nbsp;<span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">não.</span></div><div>2) assento de alimentação com a bandeja.</div><div>3) cadeira de alimentação, fixo em cadeira comum que adapta crianças&nbsp;<span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">maiores à mesa sendo que a almofada poderá ser removida ou como booster.</span></div>','6 meses a 3 anos',100.00,'15',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 20:10:56','2024-06-26 20:12:49','2024-06-26 20:12:49'),
(31,'Cadeira Alimentação Multi Assento Bumbo','cadeira-alimentacao-multi-assento-bumbo-31',12,'Bumbo','<div>O multi assento possui altura ajustável, almofada de espuma macia removível&nbsp;<span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">que pode ser armazenada dentro do assento, cinto de segurança de 3 pontas&nbsp;</span><span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">que DEVE ser sempre usado, cinto retrátil para fixar o assento na cadeira,</span></div><div>bandeja removível que pode ser guardada no próprio multi assento e com 2&nbsp;<span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">ajustes de altura para acomodar seu filho em crescimento.</span></div><div>Com 3 opções de uso de acordo com a idade da criança.</div><div>1) assento de chão, para crianças que já sentam eretas, com uso da bandeja ou&nbsp;<span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">não.</span></div><div>2) assento de alimentação com a bandeja.</div><div>3) cadeira de alimentação, fixo em cadeira comum que adapta crianças&nbsp;<span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">maiores à mesa sendo que a almofada poderá ser removida ou como booster.</span></div>','6 meses a 3 anos',100.00,'15',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 20:10:56','2024-06-26 20:12:41','2024-06-26 20:12:41'),
(32,'Cadeira Alimentação Multi Assento Bumbo','cadeira-alimentacao-multi-assento-bumbo-32',12,'Bumbo','<div>O multi assento possui altura ajustável, almofada de espuma macia removível&nbsp;<span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">que pode ser armazenada dentro do assento, cinto de segurança de 3 pontas&nbsp;</span><span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">que DEVE ser sempre usado, cinto retrátil para fixar o assento na cadeira,</span></div><div>bandeja removível que pode ser guardada no próprio multi assento e com 2&nbsp;<span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">ajustes de altura para acomodar seu filho em crescimento.</span></div><div>Com 3 opções de uso de acordo com a idade da criança.</div><div>1) assento de chão, para crianças que já sentam eretas, com uso da bandeja ou&nbsp;<span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">não.</span></div><div>2) assento de alimentação com a bandeja.</div><div>3) cadeira de alimentação, fixo em cadeira comum que adapta crianças&nbsp;<span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">maiores à mesa sendo que a almofada poderá ser removida ou como booster.</span></div>','6 meses a 3 anos',100.00,'15',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-26 20:12:24','2024-07-19 18:34:23','2024-07-19 18:34:23'),
(33,'Cadeirinha de Assento - Bumbo','cadeirinha-de-assento-bumbo-33',13,'Bumbo','O Bumbo é uma inovadora cadeirinha para bebês, proporcionando uma posição sentada segura para os pequenos que ainda não conseguem fazê-lo sozinhos. Com um design que abraça a criança de forma confortável, permite movimento livre para os braços e pernas, estimulando sua curiosidade e desenvolvimento. Feito de espuma leve e antialérgica, é fácil de transportar e limpar, ideal para alimentação e viagens. Projetado por especialistas para garantir o posicionamento adequado da coluna do bebê. Importante ressaltar que não deve ser colocado em superfícies elevadas, como cadeiras, sofás ou mesas.','6 a 12 meses',100.00,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 13:50:18','2024-07-19 18:34:19','2024-07-19 18:34:19'),
(34,'Cadeira de Alimentação Portátil Toast','cadeira-de-alimentacao-portatil-toast-34',12,'Infanti','Portátil e ultracompacta, pode ser levada em viagens ou passeios e acoplada em cadeiras comuns de adulto. Regulagem de altura e capa protetora para maior conforto. Adapta-se facilmente as cadeiras comuns de adulto, com tiras de fixação para maior segurança, ajustável em 3 posições de altura, cintos de segurança para o bebê, bandeja removível e fechamento muito fácil e ultra-compacto com alça para transporte. Capa protetora do assento, acolchoada para maior conforto, impermeável, facilmente removível e lavável.',NULL,100.00,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 13:54:25','2024-07-19 18:34:33','2024-07-19 18:34:33'),
(35,'Bebê conforto Citi com Base Máxi Cosi','bebe-conforto-citi-com-base-maxi-cosi-35',11,'Maxi-Cosi','O Bebê conforto com base Citi é um produto que preza pela proteção e bem-estar do bebê. Leve e fácil de carregar, ele possui cinto de segurança de 3 pontos, protetores de ombros e é regulável em duas alturas. Ele também possui redutor de assento e cabeça macios e acolchoados, com capota removível e em tecido esportivo que não amassa. Este bebê conforto Maxi-Cosi Citi suporta até 13 kg, permitindo que seu bebê use mesmo vestindo roupas mais densas. É um equipamento muito seguro, que conta, ainda, com manual de instruções, para que não haja dúvidas na hora de utilizá-lo e mesmo incluindo a base para bebê conforto, ele pode ser utilizado sozinho. Mas saiba que a base garante mais estabilidade e segurança durante o deslocamento, principalmente em carros grandes, e não ocupa muito espaço.',NULL,100.00,'13',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 14:04:26','2024-07-19 18:34:26','2024-07-19 18:34:26'),
(36,'Cadeirinha de automóvel Alfa Voyage','cadeirinha-de-automovel-alfa-voyage-36',9,'Voyage','<p class=\"MsoNormal\">A Cadeira para Auto Alfa da Voyage é versátil e acompanha o\r\ncrescimento da criança. Possui almofadas redutoras removíveis para os menores e\r\nopção de assento de elevação (booster) para os maiores. Conta também com apoio\r\nde cabeça ajustável em altura, protetores de ombro e apoios para os braços. Sua\r\ncapa pode ser facilmente removida e lavada na máquina, enquanto as partes\r\nplásticas podem ser limpas com esponja e detergente neutro, facilitando a\r\nhigienização. Pode ser utilizada em três estágios diferentes: para crianças até\r\n10 kg ou 70 cm ou 9 meses de idade, recomendando-se a instalação voltada para\r\ntrás no banco traseiro do automóvel; para crianças até 13 kg ou 80 cm ou 1 ano\r\nde idade, também com instalação voltada para trás no banco traseiro; e para\r\ncrianças de 9 a 18 kg ou até 1,6 ano de idade, instalada somente no banco\r\ntraseiro, sempre com a criança presa pelos cintos da cadeirinha e do automóvel.<o:p></o:p></p>','0 a 24 meses',100.00,'36',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 14:19:28','2024-07-19 18:34:29','2024-07-19 18:34:29'),
(37,'Bebê Conforto Grid Galzerano','bebe-conforto-grid-galzerano-37',11,'Galzerano','O Bebê Conforto Grid da Galzerano é o item ideal para o transporte do bebê. De fácil instalação, o Grid é indicado para crianças do grupo 0+, do nascimento até 13 kg. Prático e confortável para o dia a dia, ele possui o melhor custo benefício e, além disso, acopla nos carrinhos com facilidade.',NULL,100.00,'13',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 14:27:08','2024-07-19 18:34:47','2024-07-19 18:34:47'),
(38,'Bebê Conforto Fly Infanti','bebe-conforto-fly-infanti-38',11,'Infanti','O Bebê conforto Fly Infanti é extremamente confortável, feito em tecidos especiais e com toque muito mais macio. A Alça possui 4 posições de ajuste para 5 modos de uso: para transportar, instalar no veículo, modo fixo, balanço ou acoplar no carrinho. O seu modo de ajuste para as posições fixo ou balanço permite o uso como uma cadeira de descanso ou bouncer dentro de casa.','0 a 1 ano',100.00,'13',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 14:39:30','2024-07-19 18:34:51','2024-07-19 18:34:51'),
(39,'Cadeirinha Automóvel Tour Cosco','cadeirinha-automovel-tour-cosco-39',9,'Cosco','<p class=\"MsoNormal\">Cadeirinha que acompanha o crescimento da criança, redutores\r\nreposicionáveis para os menores, apoio de cabeça ajustável em altura e assento\r\nde elevação para os maiores. Capa da cadeira lavável. A cadeirinha Tour da\r\nCosco atende crianças dos 9 aos 36 kg, aproximadamente de 1 aos 10 anos de\r\nidade. Com almofadas redutoras para acomodar melhor as crianças menores,\r\nreposicionáveis e removíveis acompanhando o crescimento, juntamente com o apoio\r\nde cabeça ajustável em altura, cinto de 5 pontos com protetores acolchoados e\r\napoio de braços, transforma-se em assento de elevação para os maiores a partir\r\ndo grupo 3.<o:p></o:p></p>','1 a 10 anos',100.00,'36',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 14:56:07','2024-07-19 18:35:04','2024-07-19 18:35:04'),
(40,'Cadeirinha de Automóvel Holiday FX Black Intense Infanti','cadeirinha-de-automovel-holiday-fx-black-intense-infanti-40',9,'Infanti','<p class=\"MsoNormal\">Almofadas internas para reduzir o espaço, aumentam o\r\nconforto e segurança no posicionamento das crianças menores, com espuma extra\r\nremovível na região do assento, permitindo um ajuste que acompanhe o\r\ncrescimento do seu filho. Conforme o tempo passa, além de reverter o assento, o\r\najuste da altura do apoio de cabeça em conjunto com os cintos internos da\r\nHoliday, torna esta tarefa muito mais simples, até o momento em que seu filho\r\ncomece a usar os cintos do carro sobre a cadeirinha, isso significa um longo\r\ntempo de uso para este produto. Vamos lá sair de casa - passeios, viagens,\r\nférias e todos os momentos em que seja necessário se deslocar, serão mais\r\nagradáveis e seguros com a escolha da cadeirinha certa para todas as fases do\r\nseu filho. Aprovada pelo Inmetro para uso do nascimento aos 36 kg!<o:p></o:p></p>',NULL,100.00,'36',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 15:05:10','2024-07-19 18:35:47','2024-07-19 18:35:47'),
(41,'Berço Next2Me Pearl - Chicco','berco-next2me-pearl-chicco-41',10,'Chicco','<p class=\"MsoNormal\">O Berço Portátil - Next2Me - Pearl - Chicco oferece uma\r\ntransição suave do útero para o ambiente externo, promovendo conforto e\r\nsegurança desde os primeiros meses. Projetado para fortalecer o vínculo entre\r\npais e bebê, facilita a amamentação e promove noites tranquilas. Sua instalação\r\njunto à cama dos pais é simples e segura, permitindo fácil acesso para cuidados\r\nnoturnos. Com colchão macio e janela em rede para circulação de ar, é indicado\r\npara bebês até 9 kg. Possui rodas giratórias com freios, facilitando o\r\ntransporte e pode ser inclinado em até duas posições para maior conforto,\r\nreduzindo refluxo e congestão nasal. Após a utilização, pode ser facilmente\r\nmovido para outros ambientes, garantindo o conforto ideal em todos os momentos\r\ndo dia.<o:p></o:p></p>',NULL,100.00,'9',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 15:19:00','2024-07-19 18:35:51','2024-07-19 18:35:51'),
(42,'Colchão Berço Portátil Impermeável','colchao-berco-portatil-impermeavel-42',10,'Luckspuma','<p>Possui tecido anti-alérgico, tratamento anti-ácaro e bactérias. Espuema com densidade 18, á mais recomendada para colchões de berço, proporcionando suporte ideal para o sono do seu bebê. Possui revestimento plástico em uma face para proteção anti-vazamento.</p><p>Compativel com os Berços:</p><p>- Berço Portátil Angel | Burigotto</p><p>- Berço DayDream | MultiKids</p><p>- Berço Fit | Voyage</p><p>Construído com espuma de poliuretano. Este tipo de material faz com que a posição adotada pelo corpo seja ergonômica e permite que o peso seja distribuído sobre a superfície de forma equilibrada. Sua composição de anti-ácaros, o tecido grosso deste produto evita que os ácaros da poeira entrem em contato com a pele.            \r\n        </p>',NULL,100.00,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 15:35:21','2024-07-19 18:35:54','2024-07-19 18:35:54'),
(43,'Colchão Berço Portátil Soneca Bee','colchao-berco-portatil-soneca-bee-43',10,'Bee','<p>Colchonete composto em material 100% espuma de poliuretano de alta performance que traz muito conforto para o seu bebê. Sua capa é composta em malha 100% algodão para maior conforto e aconchego do seu bebê.</p><p>- Compatível com Berço: Mini Play | Safety 1st.            \r\n        </p>',NULL,100.00,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 16:12:42','2024-07-19 18:34:59','2024-07-19 18:34:59'),
(44,'Berço Portátil Mini Play Grey','berco-portatil-mini-play-grey-44',10,'Safety 1st','Leve, compacto e confortável para o bebê. Com rodas para movimentação laterais, com tela arejada, bolsa de transporte com alça e mosquiteiro. Bolso porta-objetos removível e reposicionável. Colchonete macio e com 2 posições de altura preso com zíper conforme os padrões de segurança mais modernos, que elimina espaços indesejados, evita acidentes e protege o bebê.','0 a 2 anos',100.00,'15',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 16:30:57','2024-07-19 18:35:57','2024-07-19 18:35:57'),
(45,'Berço Portátil Fit - Voyage','berco-portatil-fit-voyage-45',10,'Voyage','Prático para o dia a dia dos pais, possui colchonete com regulagem de 2 alturas para ser usado como berço ou cercadinho, acompanhando mosquiteiro. Leve, compacto e seguro para o bebê, com rodas para movimentação, laterais com tela e bolsa de transporte com alça, excelente para viagens. Aprovado pelo INMETRO conforme a norma ABNT NBR 15.860 para crianças do nascimento aos 15kg.',NULL,100.00,'15',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 16:49:03','2024-07-19 18:35:41','2024-07-19 18:35:41'),
(46,'Berço Portátil Cercadinho Preto Serenata Burigotto','berco-portatil-cercadinho-preto-serenata-burigotto-46',10,'Burigotto','<div>Garanta o máximo de conforto e segurança para o seu bebê com o Berço Serenata da Burigotto. Projetado com excelência, esse berço é o sonho de qualquer mãe preocupada com o bem-estar do seu pequeno. Com design moderno e elegante, o Serenata se destaca pela sua durabilidade e praticidade.</div><div>Com uma base regulável em duas alturas, adaptável ao crescimento do seu bebê, você poderá ajustar a altura do colchão de acordo com a idade e as necessidades dele. Além disso, o berço possui um espaçoso compartimento de armazenamento na parte inferior, perfeito para guardar os itens essenciais do seu bebê, mantendo tudo organizado e ao alcance das mãos.</div>',NULL,100.00,'15',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 17:08:26','2024-07-19 18:35:33','2024-07-19 18:35:33'),
(47,'Moisés Berço Portátil Com Balanço Comfy Maxi Baby','moises-berco-portatil-com-balanco-comfy-maxi-baby-47',10,'Maxi Baby','<div>O berço moisés portátil Comfy da Maxi Baby Feito em estrutura de alumínio leve, porém resistente. Fácil de montar e desmontar. A soneca do seu bebê com conforto onde você estiver!</div><div><br></div><div>Ideal para crianças de 0 à 9 meses, 2 funções (fixa ou balanço), com fechamento compacto que cabe em todos os cômodos da casa.</div><div>Laterais com tela arejada para evitar sufocamento do bebê, e um colchoado macio removível que facilita na limpeza.</div>','0 a 9 meses',100.00,'9',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 17:15:20','2024-07-19 18:35:30','2024-07-19 18:35:30'),
(48,'Berço Techno Portátil 4 Em 1 Com Bluetooth Mastela','berco-techno-portatil-4-em-1-com-bluetooth-mastela-48',10,'Mastela','<div>O Berço Techno Bluetooth é o mais completo do mercado com sua função automática, opção de acoplar na cama e muito mais. Ele é recomendado desde RN até 13,600Kg. Possui 5 velocidades de balanço, timer de 15, 30 e 45 minutos e após inatividade por 60 minutos ele desliga automaticamente. O BerçoTechno é versátil, possui duas alturas reguláveis, o cesto pode ser removido, transformando-o em um Moisés. A lateral abaixa possibilitando que o berço seja acoplado à cama dos pais. A capota acompanha móbile de brinquedos em plush e mosquiteiro acoplado. A base possui rodinhas com trava de segurança e pés antiderrapantes.</div><div><br></div><div>Possui painel de controle Touch Screen, interação por controle remoto e bluetooth dando a opção de colocar uma playlist personalizada para o bebê. Possui 15 melodias.</div>','o a 2 anos',100.00,'14',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 17:23:59','2024-07-19 18:35:26','2024-07-19 18:35:26'),
(49,'Berço Techno Portátil 4 Em 1 Com Bluetooth Mastela','berco-techno-portatil-4-em-1-com-bluetooth-mastela-49',10,'Mastela','<div>O Berço Techno Bluetooth é o mais completo do mercado com sua função automática, opção de acoplar na cama e muito mais. Ele é recomendado desde RN até 13,600Kg. Possui 5 velocidades de balanço, timer de 15, 30 e 45 minutos e após inatividade por 60 minutos ele desliga automaticamente. O BerçoTechno é versátil, possui duas alturas reguláveis, o cesto pode ser removido, transformando-o em um Moisés. A lateral abaixa possibilitando que o berço seja acoplado à cama dos pais. A capota acompanha móbile de brinquedos em plush e mosquiteiro acoplado. A base possui rodinhas com trava de segurança e pés antiderrapantes.</div><div><br></div><div>Possui painel de controle Touch Screen, interação por controle remoto e bluetooth dando a opção de colocar uma playlist personalizada para o bebê. Possui 15 melodias.</div>','o a 2 anos',100.00,'14',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 17:24:03','2024-06-28 17:24:13','2024-06-28 17:24:13'),
(50,'Carrinho de Bebê Essential Eva - Maxi Cosi','carrinho-de-bebe-essential-eva-maxi-cosi-50',7,'Maxi-Cosi','<div>Suspensão nas 4 rodas. Fechamento prático, com apenas uma mão. Rodas com amortecedores, freio e giro 360° com trava de movimento nas rodas dianteiras. Capota com visor magnético, aba de sol rebatível e proteção UV50+. Aceito como bagagem de mão na maioria das companhias aéreas (*consulte a cia aérea antes de embarcar).<br></div>',NULL,100.00,'22',NULL,NULL,NULL,NULL,NULL,'ativo','2024-06-28 18:06:48','2024-07-19 18:35:22','2024-07-19 18:35:22'),
(51,'Berço Side By Side Bed Link Cinza','berco-side-by-side-bed-link-cinza-51',10,'Voyage','<p><span style=\"color: rgb(51, 51, 51); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: small;\">Co-bed com abertura lateral e tiras para acoplar à cama também pode ser usado com a lateral fechada, em qualquer lugar.</span></p><p><span style=\"color: rgb(51, 51, 51); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: small;\"> O Co-bed Link da Voyage possui colchonete macio e confortável, laterais com zíper para abertura fácil e tiras de segurança para se acoplar à cama, 7 posições de regulagem de altura e pés retráteis, com rodinhas e freio para deslocar o berço para outros lugares da casa com facilidade, quando estiver usando fechado. </span></p><p><span style=\"color: rgb(51, 51, 51); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: small;\">P</span><span style=\"color: rgb(51, 51, 51); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: small; background-color: var(--bs-card-bg); text-align: var(--bs-body-text-align);\">raticidade também na limpeza com a capa que poder ser removida para lavar.&nbsp;</span></p>','0 a 2 anos',0.00,'15',NULL,'<div>O Berço garante noites mais confortáveis para toda a família!</div><div><br></div><div>O design versátil permite que ele seja facilmente acoplado na cama dos adultos através de tiras que envolvem o colchão e mantém o berço fixo e seguro. </div><div><br></div><div>Além de promover a convivência de pais e filhos com mais segurança no conceito de cama compartilhada (co-beding), também traz maior facilidade para a amamentação noturna, melhora a qualidade do sono e possibilita tranquilizar rapidamente o bebê durante a noite.</div><div><br></div><div>É muito fácil de montar e desmontar, por isso, pode ser usado como um prático berço portátil em qualquer ambiente. </div><div><br></div><div>Oferece&nbsp; ajustes de altura e ajuste de inclinação antirrefluxo.</div><div><br></div><div> Ainda acompanha bolsa para transporte, mosquiteiro e colchonete macio.</div>',NULL,NULL,NULL,'ativo','2024-07-16 20:08:43','2024-07-19 18:35:17','2024-07-19 18:35:17'),
(55,'teste','teste-55',7,NULL,NULL,NULL,112.22,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-07-19 19:49:38','2024-07-19 20:31:38','2024-07-19 20:31:38'),
(56,'Carrinho de bebê Eva Maxi Cosi','carrinho-de-bebe-eva-maxi-cosi-56',7,'Maxi - Cosi','<div>O Carrinho Eva da Maxi Cosi é compacto e com fechamento automático rápido com apenas uma das mãos,&nbsp;<span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\">garantindo</span></div><div><span style=\"background-color: var(--bs-card-bg); font-size: var(--bs-body-font-size); text-align: var(--bs-body-text-align);\"> toda praticidade que a vida moderna e agitada exige.</span></div><div><br></div><div>Para os Pais que precisam de praticidade sem abrir mão do conforto do bebê.</div><div><br></div><div>O carrinho Eva foi desenvolvido para acompanhar o seu bebê perfeitamente em todas as fases, sendo também um excelente carrinho de passeio para as crianças maiores, para ser usado por longos anos já que suporta até 22kg.</div>','0 - 24 meses',35.00,'22kg.',NULL,'<div>Principais Características do Carrinho Eva:</div><div><br></div><div>- Leve e com alça de ombro para carregar;</div><div>- Fechamento automático, com apenas 1 mão;</div><div>- Assento com múltiplas posições de inclinação;</div><div>- Capota com visor, aba de sol rebatível e proteção UV50+;</div><div>- Assento com inclinação total para uso desde recém nascido;</div><div>- Cesto porta objetos espaçoso com capacidade para 5kg extras;</div><div>- Amortecedores nas 4 rodas, freios, e rodas dianteiras com giro 360°;</div>',NULL,NULL,70,'ativo','2024-07-19 20:30:56','2024-07-24 12:40:16',NULL),
(57,'aaaaaaa','aaaaaaa-57',NULL,NULL,NULL,NULL,112.22,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-07-22 14:04:57','2024-07-22 14:07:50','2024-07-22 14:07:50'),
(58,'aaaaaaaa','aaaaaaaa-58',NULL,NULL,NULL,NULL,112.22,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-07-22 14:05:45','2024-07-22 14:07:54','2024-07-22 14:07:54'),
(59,'aaaaa','aaaaa-59',NULL,NULL,NULL,NULL,112.22,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-07-22 14:10:12','2024-07-22 14:24:36','2024-07-22 14:24:36'),
(60,'Berço e Chiqueirinho Portátil Sereno + Colchonete Extra','berco-e-chiqueirinho-portatil-sereno-colchonete-extra-60',10,'Infanti','<span style=\"color: rgb(69, 43, 122); font-family: Kanit, sans-serif;\">Berço portátil prático para levar onde quiser. Com 2 opções de altura, acompanha a criança antes e depois de conseguir sentar sozinha. Tem ainda mosquiteiro e trocador.</span><br style=\"border: 0px; margin: 0px; padding: 0px; outline: none; color: rgb(69, 43, 122); clear: right; font-family: Kanit, sans-serif;\"><br style=\"border: 0px; margin: 0px; padding: 0px; outline: none; color: rgb(69, 43, 122); clear: right; font-family: Kanit, sans-serif;\"><span style=\"color: rgb(69, 43, 122); font-family: Kanit, sans-serif;\">O berço portátil Sereno é perfeito para transportar e ser utilizado em qualquer lugar.</span><br style=\"border: 0px; margin: 0px; padding: 0px; outline: none; color: rgb(69, 43, 122); clear: right; font-family: Kanit, sans-serif;\"><br style=\"border: 0px; margin: 0px; padding: 0px; outline: none; color: rgb(69, 43, 122); clear: right; font-family: Kanit, sans-serif;\"><span style=\"color: rgb(69, 43, 122); font-family: Kanit, sans-serif;\">Possui duas opções de altura, que contemplam as diferentes fases da criança (quando consegue e quando não consegue sentar-se sozinha). Possui bolso porta-trecos, mosquiteiro arcado e trocador, sendo completo para atender as diferentes necessidades.</span><br style=\"border: 0px; margin: 0px; padding: 0px; outline: none; color: rgb(69, 43, 122); clear: right; font-family: Kanit, sans-serif;\"><br style=\"border: 0px; margin: 0px; padding: 0px; outline: none; color: rgb(69, 43, 122); clear: right; font-family: Kanit, sans-serif;\"><span style=\"color: rgb(69, 43, 122); font-family: Kanit, sans-serif;\">O colchão é confortável e possui zíper e trava que impedem que ele se movimente, sendo super seguro, dando tranquilidade aos pais.</span><br style=\"border: 0px; margin: 0px; padding: 0px; outline: none; color: rgb(69, 43, 122); clear: right; font-family: Kanit, sans-serif;\"><br style=\"border: 0px; margin: 0px; padding: 0px; outline: none; color: rgb(69, 43, 122); clear: right; font-family: Kanit, sans-serif;\"><span style=\"color: rgb(69, 43, 122); font-family: Kanit, sans-serif;\">Peso do Produto 10,9 Kg</span><br style=\"border: 0px; margin: 0px; padding: 0px; outline: none; color: rgb(69, 43, 122); clear: right; font-family: Kanit, sans-serif;\"><span style=\"color: rgb(69, 43, 122); font-family: Kanit, sans-serif;\">Dimensões Externa do Produto (A x L x P | cm) 76 x 70 x 100 cm</span>','36 meses',35.90,'10,9',NULL,NULL,NULL,NULL,NULL,'ativo','2024-07-22 14:23:58','2024-07-22 14:24:40','2024-07-22 14:24:40'),
(61,'Carrinho De Bebê Lucca','carrinho-de-bebe-lucca-61',7,'Infanti','<p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px; background-color: var(--bs-card-bg); text-align: var(--bs-body-text-align);\">O carrinho de passeio serve para bebês a partir dos 6 meses, quando as suas costas e pescoço já estão mais rígidos. </span></p><p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px; background-color: var(--bs-card-bg); text-align: var(--bs-body-text-align);\">Reclina-se horizontalmente, permitindo um descanso seguro e confortável.</span></p><p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Reclina-se facilmente em diferentes posições, permitindo que você acompanhe seu bebê nas diferentes etapas do dia a dia.</span>            \r\n        </p>','3 Anos',29.00,'15 kg',NULL,NULL,NULL,NULL,70,'ativo','2024-07-22 15:00:27','2024-07-24 12:42:12',NULL),
(62,'Cadeira de Auto Alfa Voyage','cadeira-de-auto-alfa-voyage-62',9,'Voyage','<p>Para crianças de 9kg até os 36kg, a cadeira Voyage Alfa é completa em todos os sentidos!</p><p> Para mantê-la bem acomodada, o equipamento vem com assento de elevação (booster), ajuste de altura do apoio de cabeça, para mudar de acordo com o crescimento do bebê, protetores de ombro, apoio para os braços, além de posições de inclinação.&nbsp; </p><p>Produto certificado pelo Inmetro!</p>','ate 9 anos',25.00,'36 Kilos',NULL,'<p>Seja para pequenas ou longas viagens, garantir a segurança da criança no carro é essencial.</p><p> Com a Cadeira para Automóvel Voyage Alfa, você não só atende às exigências da lei de trânsito, como também proporciona o máximo conforto para seu pequeno!</p><p><strong>Segurança Completa:</strong> Totalmente em conformidade com as normas de trânsito.</p><p><strong>Conforto Premium:</strong> Design ergonômico para o bem-estar do bebê.</p><p><strong>Praticidade:</strong> Fácil instalação e ajuste para viagens tranquilas.</p>',NULL,NULL,72,'ativo','2024-07-22 15:10:13','2024-07-24 12:46:04',NULL),
(63,'Cadeira de auto Mundi  360 Infanti','cadeira-de-auto-mundi-360-infanti-63',9,'Infanti','<p><span style=\"color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\">&nbsp;A cadeira para Auto Infanti Mia 360 de 0 a 36kg é um super lançamento que une segurança e tecnologia em prol de um crescimento mais saudável para os pequenos. </span></p><p><span style=\"color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\">Possui giro 360 que facilita para colocar ou retirar a criança do carro, podendo ser feita livremente quando ela está instalada de costas ao movimento e, quando está de frente, tem um diferencial: uma fivela no Top Tether permite uma desconexão temporária para que o giro seja feito.</span></p><p><span style=\"color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\"> A instalação feita com o isofix evita erros e garante 100% de segurança, exibindo sinalização verde ou vermelha como orientação. Possui 5 posições de inclinação e ajuste de altura simultâneo do apoio de cabeça e cinto de segurança, este que possui 5 pontos e protetores acolchoados. </span></p><p><span style=\"color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\">Além disso, a Mia possui um alarme sonoro que avisa quando é necessário que algum ajuste seja feito: apita quando os cintos de segurança são abertos e quando a fivela top tether não está devidamente fixada, facilitando o manuseio dos pais e prezando pela máxima segurança dos pequenos.&nbsp;</span>            \r\n        </p>','Crianças até  a 150cm',29.00,'36kg',NULL,NULL,NULL,NULL,72,'ativo','2024-07-22 16:32:21','2024-07-24 12:45:31',NULL),
(64,'Booster Starfix Infanti Preto','booster-starfix-infanti-preto-64',9,'Infanti','<p><span style=\"color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\">Com o Booster Starfix Infanti, você tem a combinação perfeita de segurança, conforto e diversão. </span></p><p><span style=\"color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\">Muito mais moderno, possui detalhes diferenciados, tecido especial e mais espaço no assento, feito para acomodar super bem as crianças até os 10 anos de idade.</span><br style=\"border-width: 0px; border-style: solid; border-color: rgb(231, 231, 231); color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\"><br style=\"border-width: 0px; border-style: solid; border-color: rgb(231, 231, 231); color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\"><span style=\"color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\">A instalação pode ser feita apenas com os cintos do veículo ou em conjunto com os ganchos Isofix, possui apoio de braços elevado e guia de segurança para auxiliar no posicionamento correto dos cintos do carro, dando tranquilidade aos pais de que seus filhos estão confortáveis e seguros durante todo o passeio.</span>            \r\n        </p>','crianças até os 10 anos de idade.',19.00,'36 kg',NULL,'<p><span style=\"color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\">Por que escolher o Assento de elevação Starfix?</span></p><p><span style=\"color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\">- Tecidos premium: Agradam os pais além de aumentar o conforto;</span><br style=\"border-width: 0px; border-style: solid; border-color: rgb(231, 231, 231); color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\"><span style=\"color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\">- Fácil limpeza: A capa pode ser facilmente removida, lavada na máquina e tem secagem rápida;</span><br style=\"border-width: 0px; border-style: solid; border-color: rgb(231, 231, 231); color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\"><span style=\"color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\">- Espaçoso e confortável: Maior e mais robusto, deixa a criança bem acomodada, para uso até os 10 anos;</span><br style=\"border-width: 0px; border-style: solid; border-color: rgb(231, 231, 231); color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\"><span style=\"color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\">- Apoio de braços elevado: A criança fica muito mais à vontade com a altura dos apoios, trazendo conforto no passeio;</span><br style=\"border-width: 0px; border-style: solid; border-color: rgb(231, 231, 231); color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\"><span style=\"color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\">- Ganchos Isofix e cintos do veículo: A instalação pode ser feita somente com os cintos do veículo ou em conjunto com os ganchos Isofix;</span><br style=\"border-width: 0px; border-style: solid; border-color: rgb(231, 231, 231); color: rgb(87, 87, 87); font-family: Nunito, Arial, sans-serif, -apple-system, BlinkMacSystemFont, Helvetica, &quot;Apple Color Emoji&quot;; font-size: medium;\"><br></p>',NULL,NULL,72,'ativo','2024-07-22 16:43:29','2024-07-24 12:47:09',NULL),
(65,'Triciclo Patroller','triciclo-patroller-65',7,'Maxi- Cosi','<p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">O Triciclo Patroller proporciona muita diversão e mobilidade para os pequenos aventureiros, aonde quer que desejem explorar. </span></p><p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Com 6 diferentes modos de uso, ele acompanha o crescimento e a independência da criança, tornando-se um produto versátil e durável.</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Seu design moderno e sofisticado, com logo metalizado, tecido premium e bordados exclusivos, adicionam um toque especial aos momentos de passeio. Saiba mais sobre este modelo que faz parte da linha Luxe da Maxi-Cosi.</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">            \r\n        </p>','Para crianças acima dos 12 meses',35.00,'25 kg',NULL,'<div class=\"ui-pdp-container__row ui-pdp-container__row--description\" id=\"description\" style=\"display: flex; flex: 0 1 auto; flex-flow: wrap; border-top: 1px solid rgba(0, 0, 0, 0.1); padding-bottom: 40px; padding-top: 40px; font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif;\"><div class=\"ui-pdp-collapsable ui-pdp-description-collapse\" style=\"width: 718px;\"><div class=\"ui-pdp-collapsable__container\"><div class=\"ui-pdp-description\" style=\"color: rgba(0, 0, 0, 0.9);\"><p class=\"ui-pdp-description__content\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; font-size: 20px; word-break: break-word; color: rgb(102, 102, 102);\">Por que escolher o Triciclo Patroller?<br>- Multiuso: O Triciclo Patroller acompanha o crescimento do seu filho, oferecendo 6 modos de uso que se ajustam às diferentes fases da infância.<br><br>- Acessórios luxuosos: Para os pais guardarem os pertences, o triciclo vem com uma bolsinha e uma mochilinha exclusivas.<br><br>- Máximo de segurança: Possui uma barra de abertura frontal, freios nas rodas traseiras, um guidão revestido com material emborrachado e um cinto de segurança de 5 pontos com protetores de ombros acolchoados.<br></p></div></div></div></div><div class=\"ui-vip-core-spot-middle\" style=\"font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif;\"><section class=\"ui-recommendations-carousel-wrapper-ref\" style=\"width: 718px;\"><div class=\"ui-recommendations-carousel-snapped ui-pdp-with--separator-top ui-pdp-with--separator-top--full mb-40 ui-pdp-with--separator ui-pdp-with--separator--full recos-override__card-vertical\" style=\"width: 718px; margin-bottom: 40px; --max-card-height: 380.8000183105469px;\"><div class=\"ui-recommendations-carousel-snapped__header\" style=\"align-items: center; display: flex; justify-content: space-between; margin-bottom: 24px;\"><div class=\"ui-recommendations-carousel-snapped__header-titles\" style=\"align-items: baseline; display: flex; flex-wrap: wrap;\"></div></div></div></section></div>',NULL,NULL,75,'ativo','2024-07-22 16:52:27','2024-07-24 12:49:08',NULL),
(66,'Banheira Dobrável Safety First','banheira-dobravel-safety-first-66',8,'Safety 1st','<span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">A Oasis é uma banheira que proporciona espaço para a criança brincar no banho mas que ocupa só um cantinho na hora de guardar. Como é facilmente dobrável, só leva alguns segundos para montar ou desmontar. Além disso, tem alça para carregar e ainda conta com válvula grande para escoar a água com facilidade após o banho. Com design clean, ela é leve e resistente e acompanha a criança desde os 06 meses até os 04 anos de idade, com conforto e segurança.</span>','Até 4 anos',10.00,'Capacidade em volume: 50 L',NULL,NULL,NULL,NULL,68,'ativo','2024-07-22 17:21:27','2024-07-24 12:50:14',NULL),
(67,'Cadeira de Alimentação Toast Infanti','cadeira-de-alimentacao-toast-infanti-67',12,'Infanti','<span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Cadeira Refeição Portátil e Ultracompacta - Toast</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Marca: Infanti</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Portátil e ultracompacta, pode ser levada em viagens ou passeios e acoplada em cadeiras comuns de adulto. Regulagem de altura e capa protetora para maior conforto.</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">A cadeira de refeição portátil Toast da Infanti acompanha as refeições do bebê com muito mais praticidade para os pais, mesmo em ambientes menores, onde o melhor aproveitamento do espaço se faz necessário, para que o bebê tenha sempre o local exclusivo para a sua alimentação, sempre à mão, perfeitamente higienizado, em casa, restaurantes ou hotéis ou aonde for.</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Adapta-se facilmente as cadeiras comuns de adulto, com tiras de fixação para maior segurança, ajustável em 3 posições de altura, cintos de segurança para o bebê, bandeja removível e fechamento muito fácil e ultracompacto com alça para transporte. Capa protetora do assento, acolchoada para maior conforto, impermeável, facilmente removível e lavável.</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Em cores lindas que vão combinar com qualquer ambiente!</span>','6-12 meses',10.00,'15 kg',NULL,'<span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">CARACTERÍSTICAS</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">• Ultracompacta: fechamento fácil para armazenar e guardar em qualquer cantinho;</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">• Capa protetora acolchoada, impermeável e lavável: os cintos e a capa impermeável são removíveis e laváveis à mão.</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">• Bandeja removível: para ajudar na limpeza pós refeições</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">• Alça para carregar: Prática para carregar nos passeios, pesa somente 2,5kg.</span>',NULL,NULL,69,'ativo','2024-07-22 18:17:34','2024-07-24 12:51:11',NULL),
(68,'Berço Side by Side Voyage','berco-side-by-side-voyage-68',10,'Safety 1st','<p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">O Berço Co-Bed Side by Side da Safety 1st é a solução perfeita para melhorar a qualidade do sono dos pais e do bebê. </span></p><p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Este berço acoplável à cama dos pais proporciona praticidade e conforto, permitindo que o bebê fique próximo para facilitar a amamentação e tranquilizá-lo rapidamente durante a noite.</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Com 6 posições de altura e ajuste de inclinação anti-refluxo, você pode personalizar o produto para atender às necessidades do seu neném. </span></p><p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">As tiras de segurança envolvem a cama dos pais com segurança, e os pés de alumínio retráteis e anti-derrapantes garantem um ajuste perfeito sem espaços entre o berço e a cama dos papais. </span></p><p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Além disso, possui laterais com tela retrátil, colchonete macio com capa removível e lavável, e bolsa de transporte para maior praticidade!</span><br></p>','0-24 meses',29.00,'9 kg',NULL,NULL,NULL,NULL,66,'ativo','2024-07-22 18:38:25','2024-07-24 12:52:14',NULL),
(69,'Berço Mini Play Safety First com colchão','berco-mini-play-safety-first-com-colchao-69',10,'Safety 1st','<span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">O Berço Safety 1st Mini Play foi especialmente desenvolvido para que seu bebê tenha maior conforto e praticidade, tanto na hora do soninho quanto na hora de brincar. Possui design compacto para ser usado em qualquer lugar. Conta com duas alturas com zíper, que torna mais segura a distância entre a parede do berço e o colchonete.</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Leve, compacto e confortável para o bebê com rodas para movimentação, laterais com tela arejada, bolsa de transporte com alça e mosquiteiro. Possui também colchonete macio e impermeável com 2 posições de altura preso com zíper conforme os padrões de segurança mais modernos, que elimina espaços indesejados, evita acidentes e protege o bebê.</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">','Ate 2 anos',24.00,'15Kgs',NULL,'<p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Principais Características:</span></p><p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><br></span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">- A Partir do Nascimento até 15 kg</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">- 2 alturas para diversas fases da criança</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">- Inclui mosquiteiro fácil de instalar</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">- Funções berço e cercado</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">- Colchonete macio, impermeável e limpável</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">- Fixação lateral com zíper mais segura</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">- 2 Rodas para movimentação com freio</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">- Bolso porta-objeto lateral</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">- Estrutura leve e resistente</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">- Fácil de montar, desmontar e transportar</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">- Bolsa para transporte</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">- Laterais com tela arejadas</span>            \r\n        </p>',NULL,NULL,66,'ativo','2024-07-22 18:45:20','2024-07-24 12:52:53',NULL),
(70,'Kit presilha para carrinho gêmeos','kit-presilha-para-carrinho-gemeos-70',15,'Internet','<p><span style=\"color: rgb(55, 65, 81); font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, Arial, &quot;Noto Sans&quot;, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;; white-space-collapse: preserve-breaks;\">Com este acessório, é possível juntar dois carrinhos de bebê e transformá-los em 1. </span></p><p><span style=\"color: rgb(55, 65, 81); font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, Arial, &quot;Noto Sans&quot;, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;; white-space-collapse: preserve-breaks;\">Uma excelente dica para pais de gêmeos que querem sair para passear de modo prático e fácil.</span></p><p><span style=\"color: rgb(55, 65, 81); font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, Arial, &quot;Noto Sans&quot;, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;; white-space-collapse: preserve-breaks;\"> É de fácil colocação no carrinho e de fácil remoção também, apenas posicionar do modo correto e girar.</span></p><p><span style=\"color: rgb(55, 65, 81); font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, Arial, &quot;Noto Sans&quot;, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;; white-space-collapse: preserve-breaks;\">\r\nEste modelo se adapta perfeitamente á diversos modelos de carrinhos de bebê.</span>            \r\n        </p>',NULL,5.00,NULL,NULL,NULL,NULL,NULL,56,'ativo','2024-07-22 19:06:01','2024-07-24 12:53:53',NULL),
(71,'Kit presilha para carrinho gêmeos','kit-presilha-para-carrinho-gemeos-71',NULL,'Internet','<span style=\"color: rgb(55, 65, 81); font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, Arial, &quot;Noto Sans&quot;, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;; white-space-collapse: preserve-breaks;\">Com este acessório, é possível juntar dois carrinhos de bebê e transformá-los em 1. Uma excelente dica para pais de gêmeos que querem sair para passear de modo prático e fácil. É de fácil colocação no carrinho e de fácil remoção também, apenas posicionar do modo correto e girar.\r\nEste modelo se adapta perfeitamente á diversos modelos de carrinhos de bebê.</span>',NULL,5.00,NULL,NULL,NULL,NULL,NULL,61,'ativo','2024-07-22 19:07:08','2024-07-23 19:13:48','2024-07-23 19:13:48'),
(72,'Protetor Solar Retrátil Black','protetor-solar-retratil-black-72',15,'Safety 1st','<p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Dias quentes e ensolarados são um convite para passeios, mas ao transportar as crianças no carro, precisamos ter toda atenção e cuidado com todos os detalhes. </span></p><p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Para isso o Protetor Solar Retrátil da Safety 1st é um acessório indispensável. </span></p><p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Fácil de instalar, basta pressionar as ventosas no vidro e com seu botão para retração rápida, recolha quando quiser, sem precisar desinstalar o produto.</span></p><p><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><br></span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"><span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Para proteção da incidência direta dos raios solares ou mesmo para reduzir o excesso de luminosidade durante aquela agradável soneca, o Protetor Solar Retrátil Safety 1st estará sempre à mão.</span><br style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\"></p>',NULL,5.00,NULL,NULL,NULL,NULL,NULL,63,'ativo','2024-07-22 19:52:47','2024-07-24 12:58:41',NULL),
(73,'Mosquiteiro SafeNap Safety 1st - White','mosquiteiro-safenap-safety-1st-white-73',15,'Internet','<span style=\"color: rgb(102, 102, 102); font-family: &quot;Proxima Nova&quot;, -apple-system, Roboto, Arial, sans-serif; font-size: 20px;\">Este mosquiteiro é compatível com a maioria dos carrinhos e berços, tornando-o um item essencial para o conforto e segurança do seu pequeno.</span>',NULL,5.00,NULL,NULL,'<p>Imagem meramente ilustrativa.</p><p> Produtos podem variar conforme a região e disponibilidade.            \r\n        </p>',NULL,NULL,69,'ativo','2024-07-22 20:04:05','2024-07-24 13:03:45','2024-07-24 13:03:45'),
(74,'Adaptador carrinho irmão mais velho','adaptador-carrinho-irmao-mais-velho-74',15,'Generic','<span style=\"color: rgb(55, 65, 81); font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, Arial, &quot;Noto Sans&quot;, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;; white-space-collapse: preserve-breaks;\">ssa é uma plataforma de passeio mais avançada pode acomodar com segurança crianças com até 22kg! Pode se adaptar ao crescimento de crianças pequenas e pode ser instalado no frontal ou traseira do carrinho de bebê.\r\n\r\nAs duas bielas podem ser selecionadas para reduzir ou expandir a distância de acordo com diferentes larguras de carrinho, chegando á distância máxima de 33cm, garantindo uma conexão estável.\r\n\r\nCom metodo 2 em 1 adota métodos de conexão avançados, que podem ser usados de forma flexível com diferentes modelos de carrinhos de bebê.\r\n\r\nO assento é destacável e pode ser facilmente fechado e aberto, para que as crianças possam escolher a posição sentada ou em pé.</span>',NULL,19.00,NULL,NULL,NULL,NULL,NULL,61,'ativo','2024-07-22 20:30:14','2024-07-22 20:30:14',NULL),
(75,'Carrinho Camping','carrinho-camping-75',7,'Internet','<span style=\"color: rgba(0, 0, 0, 0.8); font-family: Roboto, &quot;Helvetica Neue&quot;, Helvetica, Arial, 文泉驛正黑, &quot;WenQuanYi Zen Hei&quot;, &quot;Hiragino Sans GB&quot;, &quot;儷黑 Pro&quot;, &quot;LiHei Pro&quot;, &quot;Heiti TC&quot;, 微軟正黑體, &quot;Microsoft JhengHei UI&quot;, &quot;Microsoft JhengHei&quot;, sans-serif; font-size: 14px; white-space-collapse: preserve;\">É um modelo indispensável para as suas aventuras, seja ela no camping, praia ou mesmo em sua casa!</span>',NULL,35.00,NULL,NULL,'<span style=\"color: rgba(0, 0, 0, 0.8); font-family: Roboto, &quot;Helvetica Neue&quot;, Helvetica, Arial, 文泉驛正黑, &quot;WenQuanYi Zen Hei&quot;, &quot;Hiragino Sans GB&quot;, &quot;儷黑 Pro&quot;, &quot;LiHei Pro&quot;, &quot;Heiti TC&quot;, 微軟正黑體, &quot;Microsoft JhengHei UI&quot;, &quot;Microsoft JhengHei&quot;, sans-serif; font-size: 14px; white-space-collapse: preserve;\">Prático e fácil de usar, possui bolsa em lona removível e conta com estrutura dobrável que facilita o armazenamento, ocupando pouco espaço.\r\n&nbsp;\r\nCarrinho dobrável com bolsa de transporte\r\n• Estrutura sólida e resistente\r\n• Amplo espaço para carregar seus equipamentos\r\n&nbsp;\r\nConheça o novo carrinho dobrável !</span>',NULL,NULL,65,'ativo','2024-07-23 18:14:11','2024-07-24 13:02:02',NULL),
(76,'Mosquiteiro SafeNap Safety 1st - White','mosquiteiro-safenap-safety-1st-white-76',15,'Safety 1st','<span style=\"color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\">Com arcos para elevação, é muito mais prático para encaixar. Protege o sono e as brincadeiras do bebê e dá tranquilidade aos pais. Compatível com a maioria dos berços portáteis do mercado.</span><br style=\"margin: 0px; padding: 0px; outline: 0px; color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\"><br style=\"margin: 0px; padding: 0px; outline: 0px; color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\"><span style=\"color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\">A hora do soninho ou mesmo das brincadeiras no berço portátil merecem cuidados especiais e toda atenção necessária principalmente com os indesejáveis insetos. Assim, o mosquiteiro avulso SafeNap da Safety1st é um acessório essencial no dia a dia dos pais.</span><br style=\"margin: 0px; padding: 0px; outline: 0px; color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\"><br style=\"margin: 0px; padding: 0px; outline: 0px; color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\"><span style=\"color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\">Os bebês ficam muito mais protegidos e a abertura parcial sem remover permite atender as necessidades do seu filho muito mais rapidamente. Os arcos proporcionam um ambiente arejado e seguro e é fácil de instalar com os ganchos de encaixe rápido nas laterais. Lavável à mão.</span><br style=\"margin: 0px; padding: 0px; outline: 0px; color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\"><br style=\"margin: 0px; padding: 0px; outline: 0px; color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\"><span style=\"color: rgb(64, 64, 64); font-family: Roboto, sans-serif; text-align: justify;\">Compatível com a maioria dos berços portáteis do mercado com medidas entre: Largura: 70 cm e 85 cm Comprimento: entre 100 cm e 110 cm.</span>',NULL,5.00,NULL,NULL,NULL,NULL,NULL,69,'ativo','2024-07-23 18:33:28','2024-07-24 13:04:05',NULL);

/*Table structure for table `produtos_caracteristicas` */

DROP TABLE IF EXISTS `produtos_caracteristicas`;

CREATE TABLE `produtos_caracteristicas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_produto` int(11) DEFAULT NULL,
  `titulo` varchar(255) DEFAULT NULL,
  `descricao` longtext DEFAULT NULL,
  `status` enum('ativo','inativo') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=573 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `produtos_caracteristicas` */

insert  into `produtos_caracteristicas`(`id`,`id_produto`,`titulo`,`descricao`,`status`,`created_at`,`updated_at`) values 
(143,16,'Material:','Silicone, Plástico','ativo','2024-06-26 17:31:14','2024-06-26 17:31:14'),
(144,16,'Dimensões','79 x 45 x 23,5 cm','ativo','2024-06-26 17:31:14','2024-06-26 17:31:14'),
(145,17,'Material:','Silicone, Plástico','ativo','2024-06-26 17:31:15','2024-06-26 17:31:15'),
(146,17,'Dimensões','79 x 45 x 23,5 cm','ativo','2024-06-26 17:31:15','2024-06-26 17:31:15'),
(147,18,'Material:','Silicone, Plástico','ativo','2024-06-26 17:32:18','2024-06-26 17:32:18'),
(148,18,'Dimensões','79 x 45 x 23,5 cm','ativo','2024-06-26 17:32:18','2024-06-26 17:32:18'),
(149,19,'Suporte:','removível que suporta até 10kg','ativo','2024-06-26 17:56:39','2024-06-26 17:56:39'),
(150,19,'Dimensão:','20 x 46,5 x 81,5','ativo','2024-06-26 17:56:39','2024-06-26 17:56:39'),
(151,19,'Peso:','2,6kg','ativo','2024-06-26 17:56:39','2024-06-26 17:56:39'),
(152,19,'Composição','PP (polipropileno) e TPE (borracha termoplástica)','ativo','2024-06-26 17:56:39','2024-06-26 17:56:39'),
(153,15,'Material:','Silicone, Plástico','ativo','2024-06-26 18:01:39','2024-06-26 18:01:39'),
(154,15,'Dimensões','79 x 45 x 23,5 cm','ativo','2024-06-26 18:01:39','2024-06-26 18:01:39'),
(173,21,'Material:','estrutura em alumínio. peças plásticas em polipropileno.','ativo','2024-06-26 18:36:09','2024-06-26 18:36:09'),
(175,23,'Modelo:','OEM','ativo','2024-06-26 18:43:29','2024-06-26 18:43:29'),
(176,23,'Material:','ABS','ativo','2024-06-26 18:43:29','2024-06-26 18:43:29'),
(213,27,'Dimensões aberto:','86 cm X 44 cm X 105 cm','ativo','2024-06-26 19:16:42','2024-06-26 19:16:42'),
(214,27,'Dimensões fechado','51 cm X 44 cm X 25 cm','ativo','2024-06-26 19:16:42','2024-06-26 19:16:42'),
(215,27,'Cor:','Preto','ativo','2024-06-26 19:16:42','2024-06-26 19:16:42'),
(216,27,'Tipo de sistema de segurança:','3 pontos','ativo','2024-06-26 19:16:42','2024-06-26 19:16:42'),
(217,27,'Cor do chassi:','Cinza','ativo','2024-06-26 19:16:42','2024-06-26 19:16:42'),
(234,24,'É reclinável:','Sim','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(235,24,'Inclui travel system:','Sim','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(236,24,'É 3 em 1:','Sim','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(237,24,'Dimensão aberto:','106 cm X 49 cm X 86 cm','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(238,24,'Dimensão fechado:','49 cm X 55 cm X 25 cm','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(239,24,'Peso:','7.85 kg','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(240,24,'Acessórios incluídos:','Almofadas, Cesto, Mosquiteiro','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(241,24,'Com sistema de suspensão:','Sim','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(242,24,'Com freios:','Sim','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(243,24,'É dobrável com uma mão:','Sim','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(244,24,'Com capota retrátil:','Sim','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(245,24,'Com apoio de pés ajustável:','Sim','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(246,24,'Com FPU:','Sim','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(247,24,'Com base para carro:','Sim','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(248,24,'Cor:','Essential graphite','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(249,24,'Cor do chassi:','Preto','ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(250,25,'É reclinável:','Sim','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(251,25,'Inclui travel system:','Sim','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(252,25,'É 3 em 1:','Sim','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(253,25,'Dimensão aberto:','106 cm X 49 cm X 86 cm','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(254,25,'Dimensão fechado:','49 cm X 55 cm X 25 cm','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(255,25,'Peso:','7.85 kg','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(256,25,'Acessórios incluídos:','Almofadas, Cesto, Mosquiteiro','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(257,25,'Com sistema de suspensão:','Sim','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(258,25,'Com freios:','Sim','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(259,25,'É dobrável com uma mão:','Sim','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(260,25,'Com capota retrátil:','Sim','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(261,25,'Com apoio de pés ajustável:','Sim','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(262,25,'Com FPU:','Sim','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(263,25,'Com base para carro:','Sim','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(264,25,'Cor:','Essential graphite','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(265,25,'Cor do chassi:','Preto','ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(266,26,'Peso:','10,3 kg','ativo','2024-06-26 19:19:53','2024-06-26 19:19:53'),
(267,26,'Dimensões aberto:','104 cm x 54 cm x 80 cm','ativo','2024-06-26 19:19:53','2024-06-26 19:19:53'),
(268,26,'Dimensões fechados:','89 cm x 54 cm x 33,5 cm','ativo','2024-06-26 19:19:53','2024-06-26 19:19:53'),
(269,26,'Material do chassi:','Alumínio','ativo','2024-06-26 19:19:53','2024-06-26 19:19:53'),
(270,28,'Tipo de material:','‎Poliéster','ativo','2024-06-26 19:42:05','2024-06-26 19:42:05'),
(271,28,'Tipo de arreio:','‎5 pontos','ativo','2024-06-26 19:42:05','2024-06-26 19:42:05'),
(272,28,'Dimensões aberto:','100 cm X 49,5 cm X 65 cm','ativo','2024-06-26 19:42:05','2024-06-26 19:42:05'),
(273,28,'Dimensões fechado:','25 cm X 64 cm X 49,5 cm','ativo','2024-06-26 19:42:05','2024-06-26 19:42:05'),
(279,30,'Cor:','Grafite','ativo','2024-06-26 20:10:56','2024-06-26 20:10:56'),
(280,30,'Material do assento:','Plástico','ativo','2024-06-26 20:10:56','2024-06-26 20:10:56'),
(281,30,'Dimensão:','37 cm X 34 cm X[[','ativo','2024-06-26 20:10:56','2024-06-26 20:10:56'),
(282,31,'Cor:','Grafite','ativo','2024-06-26 20:10:56','2024-06-26 20:10:56'),
(283,31,'Material do assento:','Plástico','ativo','2024-06-26 20:10:56','2024-06-26 20:10:56'),
(284,31,'Dimensão:','37 cm X 34 cm X[[','ativo','2024-06-26 20:10:56','2024-06-26 20:10:56'),
(290,34,'Peso:','3.10kg','ativo','2024-06-28 13:54:25','2024-06-28 13:54:25'),
(291,33,'Cor:','Azul','ativo','2024-06-28 13:55:41','2024-06-28 13:55:41'),
(292,35,'Cor:','Essent graphite','ativo','2024-06-28 14:04:26','2024-06-28 14:04:26'),
(293,35,'Materiais:','Metal, Plástico','ativo','2024-06-28 14:04:26','2024-06-28 14:04:26'),
(294,35,'Com almofada redutora:','SIm','ativo','2024-06-28 14:04:26','2024-06-28 14:04:26'),
(295,35,'Com tiras ajustáveis:','Sim','ativo','2024-06-28 14:04:26','2024-06-28 14:04:26'),
(296,35,'Sistemas de ancoragem:','Cinta de segurança do carro','ativo','2024-06-28 14:04:26','2024-06-28 14:04:26'),
(297,35,'Tipo de sistema de segurança:','Arnês de 3 pontos','ativo','2024-06-28 14:04:26','2024-06-28 14:04:26'),
(298,35,'Dimensões:','66 cm X 43 cm X 66 cm','ativo','2024-06-28 14:04:26','2024-06-28 14:04:26'),
(299,35,'Peso:','3,1kg','ativo','2024-06-28 14:04:26','2024-06-28 14:04:26'),
(300,36,'Sistemas de ancoragem:','Cinta de segurança do carro','ativo','2024-06-28 14:19:28','2024-06-28 14:19:28'),
(301,36,'Cor:','Preta e cinza','ativo','2024-06-28 14:19:28','2024-06-28 14:19:28'),
(302,36,'Com almofada lombar:','Sim','ativo','2024-06-28 14:19:28','2024-06-28 14:19:28'),
(303,36,'Com tecido removível:','Sim','ativo','2024-06-28 14:19:28','2024-06-28 14:19:28'),
(304,36,'Quantidade de posições:','3','ativo','2024-06-28 14:19:28','2024-06-28 14:19:28'),
(305,36,'Com almofada redutora','Sim','ativo','2024-06-28 14:19:28','2024-06-28 14:19:28'),
(306,36,'Com tiras ajustáveis','Sim','ativo','2024-06-28 14:19:28','2024-06-28 14:19:28'),
(307,36,'Com apoio de cabeça ajustável','Sim','ativo','2024-06-28 14:19:28','2024-06-28 14:19:28'),
(308,36,'Dimensões:','46 cm X 0,44 m X 66 cm','ativo','2024-06-28 14:19:28','2024-06-28 14:19:28'),
(309,37,'Dimensões:','55cm X 43cm X 64cm','ativo','2024-06-28 14:27:08','2024-06-28 14:27:08'),
(310,37,'Peso:','2,2kg','ativo','2024-06-28 14:27:08','2024-06-28 14:27:08'),
(314,40,'Altura máxima recomendada','145cm','ativo','2024-06-28 15:05:10','2024-06-28 15:05:10'),
(315,40,'Material:','‎Plástico, Liga de aço','ativo','2024-06-28 15:05:10','2024-06-28 15:05:10'),
(316,40,'Cor:','Preto e Cinza','ativo','2024-06-28 15:05:10','2024-06-28 15:05:10'),
(317,40,'Tipo de arreio:','5 pontos','ativo','2024-06-28 15:05:10','2024-06-28 15:05:10'),
(318,40,'Dimensões:','‎52 x 48 x 55 cm','ativo','2024-06-28 15:05:10','2024-06-28 15:05:10'),
(319,40,'Peso:','7kg','ativo','2024-06-28 15:05:10','2024-06-28 15:05:10'),
(320,39,'Dimensões:','43 x 20 x 43 cm','ativo','2024-06-28 15:10:05','2024-06-28 15:10:05'),
(321,39,'Peso:','2.1 kg','ativo','2024-06-28 15:10:05','2024-06-28 15:10:05'),
(325,42,'Dimensões:','100 x 70 x 10cm','ativo','2024-06-28 15:35:21','2024-06-28 15:35:21'),
(326,42,'Materiais do enchimento:','Espuma de poliuretano','ativo','2024-06-28 15:35:21','2024-06-28 15:35:21'),
(327,42,'Material da capa:','Poliéster','ativo','2024-06-28 15:35:21','2024-06-28 15:35:21'),
(328,42,'É antiácaros:','Sim','ativo','2024-06-28 15:35:21','2024-06-28 15:35:21'),
(329,42,'É antimofo:','Sim','ativo','2024-06-28 15:35:21','2024-06-28 15:35:21'),
(330,42,'É antibacteriana:','Sim','ativo','2024-06-28 15:35:21','2024-06-28 15:35:21'),
(331,42,'É um produto hipoalergênico:','Sim','ativo','2024-06-28 15:35:21','2024-06-28 15:35:21'),
(338,44,'É dobrável:','Sim','ativo','2024-06-28 16:34:42','2024-06-28 16:34:42'),
(339,44,'Inclui colchão:','Sim','ativo','2024-06-28 16:34:42','2024-06-28 16:34:42'),
(340,44,'Com rodas:','Sim','ativo','2024-06-28 16:34:42','2024-06-28 16:34:42'),
(341,44,'Dimensões:','62 cm x 100 cm x 74 cm','ativo','2024-06-28 16:34:42','2024-06-28 16:34:42'),
(342,45,'Material:','Aço, Tecido','ativo','2024-06-28 16:49:03','2024-06-28 16:49:03'),
(343,45,'Acessórios incluídos:','Bolsa transporte, Mosquiteiro','ativo','2024-06-28 16:49:03','2024-06-28 16:49:03'),
(344,45,'Inclui colchão:','Não','ativo','2024-06-28 16:49:03','2024-06-28 16:49:03'),
(345,45,'Dimensões:','64.5 cm x 99 cm x 74 cm','ativo','2024-06-28 16:49:03','2024-06-28 16:49:03'),
(355,49,'Dimensões aberto:','Altura 110 cm x Largura 70 cm x Comprimento 115 cm','ativo','2024-06-28 17:24:03','2024-06-28 17:24:03'),
(356,49,'Dimensões fechado:','Altura 48 cm x Largura 22 cm x Comprimento 89 cm','ativo','2024-06-28 17:24:03','2024-06-28 17:24:03'),
(357,49,'Peso:','8,97kg','ativo','2024-06-28 17:24:03','2024-06-28 17:24:03'),
(360,38,'Sistemas de ancoragem:','Cinta de segurança do carro','ativo','2024-06-28 17:54:08','2024-06-28 17:54:08'),
(361,41,'Dimensões:','69 x 94 x 81 cm','ativo','2024-06-28 17:55:13','2024-06-28 17:55:13'),
(362,41,'Cor:','Cinza','ativo','2024-06-28 17:55:13','2024-06-28 17:55:13'),
(363,41,'Peso:','9kg','ativo','2024-06-28 17:55:13','2024-06-28 17:55:13'),
(364,46,'Peso:','9,2kg','ativo','2024-06-28 17:57:24','2024-06-28 17:57:24'),
(365,46,'Materiais:','Estrutura tubular em aço. Peças plásticas em polipropileno e nylon.','ativo','2024-06-28 17:57:24','2024-06-28 17:57:24'),
(366,48,'Dimensões aberto:','Altura 110 cm x Largura 70 cm x Comprimento 115 cm','ativo','2024-06-28 17:59:09','2024-06-28 17:59:09'),
(367,48,'Dimensões fechado:','Altura 48 cm x Largura 22 cm x Comprimento 89 cm','ativo','2024-06-28 17:59:09','2024-06-28 17:59:09'),
(368,48,'Peso:','8,97kg','ativo','2024-06-28 17:59:09','2024-06-28 17:59:09'),
(369,32,'Cor:','Grafite','ativo','2024-06-28 18:00:44','2024-06-28 18:00:44'),
(370,32,'Material do assento:','Plástico','ativo','2024-06-28 18:00:44','2024-06-28 18:00:44'),
(371,32,'Dimensão:','37 cm X 34 cm','ativo','2024-06-28 18:00:44','2024-06-28 18:00:44'),
(372,32,'Peso:','1.7 kg','ativo','2024-06-28 18:00:44','2024-06-28 18:00:44'),
(375,43,'Tecido:','100% ALGODÃO','ativo','2024-06-28 18:08:07','2024-06-28 18:08:07'),
(376,43,'Enchimento:','100% POLIURETANO','ativo','2024-06-28 18:08:07','2024-06-28 18:08:07'),
(377,29,'Tipo de material:','Espuma','ativo','2024-06-28 18:09:25','2024-06-28 18:09:25'),
(378,29,'Composição:','Plastico','ativo','2024-06-28 18:09:25','2024-06-28 18:09:25'),
(379,29,'Cor:','Creme','ativo','2024-06-28 18:09:25','2024-06-28 18:09:25'),
(380,29,'Dimensões:','43,82 x 38,74 x 29,85 cm','ativo','2024-06-28 18:09:25','2024-06-28 18:09:25'),
(381,29,'Peso:','2,06 kg','ativo','2024-06-28 18:09:25','2024-06-28 18:09:25'),
(386,14,'Cor:','rosa','ativo','2024-06-28 18:12:04','2024-06-28 18:12:04'),
(387,14,'Dimensões do produto:','45 X 78 cm X 53 cm','ativo','2024-06-28 18:12:04','2024-06-28 18:12:04'),
(388,14,'Peso do produto:','4kg','ativo','2024-06-28 18:12:04','2024-06-28 18:12:04'),
(389,14,'Material','PP (polipropileno) e TPE (borracha termoplástica)','ativo','2024-06-28 18:12:04','2024-06-28 18:12:04'),
(390,22,'Modelo:','OEM','ativo','2024-06-28 18:17:49','2024-06-28 18:17:49'),
(391,20,'Tamanho da tela:','3.2 polegadas','ativo','2024-06-28 18:23:44','2024-06-28 18:23:44'),
(392,20,'Alcance no interior:','260 m','ativo','2024-06-28 18:23:44','2024-06-28 18:23:44'),
(393,20,'Peso:','440 g','ativo','2024-06-28 18:23:44','2024-06-28 18:23:44'),
(394,20,'Sem fio:','Sim','ativo','2024-06-28 18:23:44','2024-06-28 18:23:44'),
(395,20,'Com wifi:','Sim','ativo','2024-06-28 18:23:44','2024-06-28 18:23:44'),
(396,20,'Voltagem:','110V/220V','ativo','2024-06-28 18:23:44','2024-06-28 18:23:44'),
(397,20,'Dimensões Externa do Produto:','Câmera: 6,6 x 10,6 x 6,6 cm | Monitor: 7 x 12 x 1,5','ativo','2024-06-28 18:23:44','2024-06-28 18:23:44'),
(398,47,'Material:','Estrutura: Alumínio e Plástico - Revestimento: Poliéster e Enchimento em Poliuretano','ativo','2024-06-28 18:59:06','2024-06-28 18:59:06'),
(399,47,'Dimensões aberto:','57,0 x 70,0 x 93,0 cm aprox','ativo','2024-06-28 18:59:06','2024-06-28 18:59:06'),
(400,47,'Dimensões fechado:','60,0 x 58,0 x 20,0 cm aprox','ativo','2024-06-28 18:59:06','2024-06-28 18:59:06'),
(401,47,'Peso:','6,5kg','ativo','2024-06-28 18:59:06','2024-06-28 18:59:06'),
(402,50,'Dimensões:','Aberto: A 106 x 49,5 x P 86 / Fechado: A 25 x L 49 x P 55;','ativo','2024-06-28 19:59:07','2024-06-28 19:59:07'),
(403,50,'Capacidade do porta objetos:','5kg','ativo','2024-06-28 19:59:07','2024-06-28 19:59:07'),
(404,51,'Marca','Voyage','ativo','2024-07-16 20:08:43','2024-07-16 20:08:43'),
(405,51,'Dimensões do produto','79C x 63L x 92A centímetros','ativo','2024-07-16 20:08:43','2024-07-16 20:08:43'),
(406,51,'Material','Poliéster, Aço, Alumínio, Nylon e MDF Partes Plásticas: PP','ativo','2024-07-16 20:08:43','2024-07-16 20:08:43'),
(407,51,'Acabamento do móvel','Poliéster, Aço, Alumínio, Nylon e MDF Partes Plásticas: PP','ativo','2024-07-16 20:08:43','2024-07-16 20:08:43'),
(408,51,'Peso do produto','9 Quilogramas','ativo','2024-07-16 20:08:43','2024-07-16 20:08:43'),
(409,52,'aaaaaa','aaaaa','ativo','2024-07-19 19:13:45','2024-07-19 19:13:45'),
(410,53,'aaaaaa','aaaaa','ativo','2024-07-19 19:17:40','2024-07-19 19:17:40'),
(423,58,'aaaaaaa',NULL,'ativo','2024-07-22 14:05:45','2024-07-22 14:05:45'),
(424,60,'Largura','70 cm','ativo','2024-07-22 14:23:58','2024-07-22 14:23:58'),
(425,60,'comprimento','100 cm','ativo','2024-07-22 14:23:58','2024-07-22 14:23:58'),
(426,60,'Altura','76 cm','ativo','2024-07-22 14:23:58','2024-07-22 14:23:58'),
(501,61,'Modelo:','Lucca','ativo','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(502,61,'Cor:','Preto','ativo','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(503,61,'Dimensões Externa do Produto:','48 cm de largura x 101 cm de altura.','ativo','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(504,61,'Profundidade aberto:','75 cm','ativo','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(505,61,'É reclinável:','Sim','ativo','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(506,61,'Capacidade do carrinho:','Individual','ativo','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(517,63,'Mpn:','Cadeira para auto infanti mia 360 de 0 a 36kg preto','ativo','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(518,63,'Peso máximo suportado:','36kg','ativo','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(519,63,'Idade mínima recomendada:','0 meses','ativo','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(520,63,'Cor principal:','Preto','ativo','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(521,63,'Sistemas de ancoragem:','Isofix','ativo','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(522,63,'DIMENSÕES EXTERNAS (A x L x P cm):','- 54cm x 44cm x 81cm-','ativo','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(523,63,'Material:','Poliéster- PP- PE- Silicone- Aço A','ativo','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(524,56,'Modelo:','Eva','ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(525,56,'Versão:','Carrinho de Bebê','ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(526,56,'Tipo de carrinho:','De passeio','ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(527,56,'Tipo de sistema de segurança:','Cinto de 5 Pontas','ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(528,56,'Altura aberto:','106 cm','ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(529,56,'Largura aberto:','50 cm','ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(530,62,'Dimensões do Produto (AxLxC):','63 x 43 x 44 cm','ativo','2024-07-24 12:46:04','2024-07-24 12:46:04'),
(531,62,'Peso:','4,860 kgs','ativo','2024-07-24 12:46:04','2024-07-24 12:46:04'),
(532,62,'Cor:','Preta','ativo','2024-07-24 12:46:04','2024-07-24 12:46:04'),
(533,62,'Material:','Capa: 100% Poliéster / Estrutura: HDPE, Aço e ABS','ativo','2024-07-24 12:46:04','2024-07-24 12:46:04'),
(534,64,'Medidas do produto:','A 24 x L 47,5 x P 44;','ativo','2024-07-24 12:47:09','2024-07-24 12:47:09'),
(535,64,'Peso do produto:','3,3 kg;','ativo','2024-07-24 12:47:09','2024-07-24 12:47:09'),
(536,65,'Linha:','Triciclo','ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(537,65,'Modelo:','Patroller','ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(538,65,'Materiais do veículo:','ABS, Alumínio, EVA, POM, PP, Poliéster','ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(539,65,'Idade mínima recomendada:','12 meses','ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(540,65,'Idade máxima recomendada:','48 meses','ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(541,65,'Peso máximo suportado:','25 kg','ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(542,66,'Modelo:','BANHEIRA RETRÁTIL OASIS SAFETY 1ST','ativo','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(543,66,'Comprimento x Largura x Profundidade:','76.6 cm x 45.7 cm x 45.7 cm','ativo','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(544,66,'Nome Do Desenho:','Oásis','ativo','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(545,66,'Capacidade em volume:','50 L','ativo','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(546,66,'Material:','Plástico','ativo','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(547,67,'Linha:','Alimentação','ativo','2024-07-24 12:51:11','2024-07-24 12:51:11'),
(548,67,'Modelo:','Toast cadeira de refeição aliemntação bebê introdução alimentar papinha','ativo','2024-07-24 12:51:11','2024-07-24 12:51:11'),
(549,67,'DIMENSÕES EXTERNA DO PRODUTO (A X L X P | CM):','Aberto: 48,4 x 38 x 44,2 Fechado: 13 x 34 x 38,5','ativo','2024-07-24 12:51:11','2024-07-24 12:51:11'),
(550,67,'Segurança:','possui 3 posições de altura e Tiras para fixação nas cadeiras de adulto','ativo','2024-07-24 12:51:11','2024-07-24 12:51:11'),
(551,67,'Composição - Capa:','100% Poliéster / Estrutura: Aço e Polipropileno','ativo','2024-07-24 12:51:11','2024-07-24 12:51:11'),
(552,68,'Linha:','Co-bed','ativo','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(553,68,'Altura:','80 cm','ativo','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(554,68,'Profundidade:','70 cm','ativo','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(555,68,'Largura:','99 cm','ativo','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(556,68,'Materiais:','Alumínio Aço Plástico e Poliéster','ativo','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(557,68,'Requer montagem:','sim','ativo','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(558,69,'Revestimento:','Poliéster; Estrutura: Aço e Plástico; Partes Plásticas: PP, PA','ativo','2024-07-24 12:52:53','2024-07-24 12:52:53'),
(559,69,'Dimensões do Produto (LxCxH):','60,0 x 98,0 x 74,0 cm','ativo','2024-07-24 12:52:53','2024-07-24 12:52:53'),
(560,72,'Cor predominante:','Preto','ativo','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(561,72,'Composição:','PP, PVC, Aço','ativo','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(562,72,'Peso:','195 g','ativo','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(563,72,'Altura:','40,5 cm','ativo','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(564,72,'Largura:','45 cm','ativo','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(565,72,'Comprimento:','3,5 cm','ativo','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(567,73,'Cor:','Branco','ativo','2024-07-24 13:00:50','2024-07-24 13:00:50'),
(568,74,'Carta do tamanho:','48x28x11cm','ativo','2024-07-24 13:01:16','2024-07-24 13:01:16'),
(569,74,'Material:','Poliuretano PU','ativo','2024-07-24 13:01:16','2024-07-24 13:01:16'),
(570,75,'Peso Suportado:','150kg','ativo','2024-07-24 13:02:02','2024-07-24 13:02:02'),
(571,75,'Dimensão (A x L x C):','45cm X 47cm X 73cm','ativo','2024-07-24 13:02:02','2024-07-24 13:02:02'),
(572,75,'Tamanho Do Pacote:','6.4KG','ativo','2024-07-24 13:02:02','2024-07-24 13:02:02');

/*Table structure for table `produtos_fotos` */

DROP TABLE IF EXISTS `produtos_fotos`;

CREATE TABLE `produtos_fotos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_produto` int(11) NOT NULL,
  `id_media` int(11) NOT NULL,
  `ordem` int(11) DEFAULT NULL,
  `status` enum('ativo','inativo') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=409 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `produtos_fotos` */

insert  into `produtos_fotos`(`id`,`id_produto`,`id_media`,`ordem`,`status`,`created_at`,`updated_at`) values 
(69,12,25,0,'ativo','2024-06-19 13:59:07','2024-06-19 13:59:07'),
(70,12,24,1,'ativo','2024-06-19 13:59:07','2024-06-19 13:59:07'),
(71,12,23,2,'ativo','2024-06-19 13:59:07','2024-06-19 13:59:07'),
(72,12,22,3,'ativo','2024-06-19 13:59:07','2024-06-19 13:59:07'),
(84,18,34,0,'ativo','2024-06-26 17:32:18','2024-06-26 17:32:18'),
(85,19,38,0,'ativo','2024-06-26 17:56:39','2024-06-26 17:56:39'),
(86,19,36,2,'ativo','2024-06-26 17:56:39','2024-06-26 17:56:39'),
(87,19,37,1,'ativo','2024-06-26 17:56:39','2024-06-26 17:56:39'),
(88,19,35,3,'ativo','2024-06-26 17:56:39','2024-06-26 17:56:39'),
(89,15,41,1,'ativo','2024-06-26 18:01:39','2024-06-26 18:01:39'),
(90,15,42,0,'ativo','2024-06-26 18:01:39','2024-06-26 18:01:39'),
(91,15,39,3,'ativo','2024-06-26 18:01:39','2024-06-26 18:01:39'),
(92,15,40,2,'ativo','2024-06-26 18:01:39','2024-06-26 18:01:39'),
(99,21,49,1,'ativo','2024-06-26 18:36:09','2024-06-26 18:36:09'),
(100,21,50,0,'ativo','2024-06-26 18:36:09','2024-06-26 18:36:09'),
(101,23,51,2,'ativo','2024-06-26 18:43:29','2024-06-26 18:43:29'),
(102,23,52,1,'ativo','2024-06-26 18:43:29','2024-06-26 18:43:29'),
(103,23,53,0,'ativo','2024-06-26 18:43:29','2024-06-26 18:43:29'),
(111,27,62,4,'ativo','2024-06-26 19:16:42','2024-06-26 19:16:42'),
(112,27,61,5,'ativo','2024-06-26 19:16:42','2024-06-26 19:16:42'),
(113,27,66,0,'ativo','2024-06-26 19:16:42','2024-06-26 19:16:42'),
(114,27,63,3,'ativo','2024-06-26 19:16:42','2024-06-26 19:16:42'),
(115,27,64,2,'ativo','2024-06-26 19:16:42','2024-06-26 19:16:42'),
(116,27,65,1,'ativo','2024-06-26 19:16:42','2024-06-26 19:16:42'),
(117,24,54,2,'ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(118,24,55,1,'ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(119,24,56,0,'ativo','2024-06-26 19:19:03','2024-06-26 19:19:03'),
(120,25,56,0,'ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(121,25,55,1,'ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(122,25,54,2,'ativo','2024-06-26 19:19:26','2024-06-26 19:19:26'),
(123,26,60,0,'ativo','2024-06-26 19:19:53','2024-06-26 19:19:53'),
(124,26,59,1,'ativo','2024-06-26 19:19:53','2024-06-26 19:19:53'),
(125,26,58,2,'ativo','2024-06-26 19:19:53','2024-06-26 19:19:53'),
(126,26,57,3,'ativo','2024-06-26 19:19:53','2024-06-26 19:19:53'),
(127,28,67,1,'ativo','2024-06-26 19:42:05','2024-06-26 19:42:05'),
(128,28,68,0,'ativo','2024-06-26 19:42:05','2024-06-26 19:42:05'),
(129,34,72,0,'ativo','2024-06-28 13:54:25','2024-06-28 13:54:25'),
(130,34,70,2,'ativo','2024-06-28 13:54:25','2024-06-28 13:54:25'),
(131,34,69,3,'ativo','2024-06-28 13:54:25','2024-06-28 13:54:25'),
(132,34,71,1,'ativo','2024-06-28 13:54:25','2024-06-28 13:54:25'),
(133,33,73,1,'ativo','2024-06-28 13:55:41','2024-06-28 13:55:41'),
(134,33,74,0,'ativo','2024-06-28 13:55:41','2024-06-28 13:55:41'),
(135,35,78,1,'ativo','2024-06-28 14:04:26','2024-06-28 14:04:26'),
(136,35,79,0,'ativo','2024-06-28 14:04:26','2024-06-28 14:04:26'),
(137,35,75,4,'ativo','2024-06-28 14:04:26','2024-06-28 14:04:26'),
(138,35,77,2,'ativo','2024-06-28 14:04:26','2024-06-28 14:04:26'),
(139,35,76,3,'ativo','2024-06-28 14:04:26','2024-06-28 14:04:26'),
(140,36,83,0,'ativo','2024-06-28 14:19:28','2024-06-28 14:19:28'),
(141,36,81,2,'ativo','2024-06-28 14:19:28','2024-06-28 14:19:28'),
(142,36,80,3,'ativo','2024-06-28 14:19:28','2024-06-28 14:19:28'),
(143,36,82,1,'ativo','2024-06-28 14:19:28','2024-06-28 14:19:28'),
(144,37,84,0,'ativo','2024-06-28 14:27:08','2024-06-28 14:27:08'),
(146,40,86,1,'ativo','2024-06-28 15:05:10','2024-06-28 15:05:10'),
(147,40,87,0,'ativo','2024-06-28 15:05:10','2024-06-28 15:05:10'),
(148,39,91,0,'ativo','2024-06-28 15:10:05','2024-06-28 15:10:05'),
(149,39,88,3,'ativo','2024-06-28 15:10:05','2024-06-28 15:10:05'),
(150,39,89,2,'ativo','2024-06-28 15:10:05','2024-06-28 15:10:05'),
(151,39,90,1,'ativo','2024-06-28 15:10:05','2024-06-28 15:10:05'),
(152,42,94,0,'ativo','2024-06-28 15:35:21','2024-06-28 15:35:21'),
(153,42,92,2,'ativo','2024-06-28 15:35:21','2024-06-28 15:35:21'),
(154,42,93,1,'ativo','2024-06-28 15:35:21','2024-06-28 15:35:21'),
(156,44,95,0,'ativo','2024-06-28 16:34:42','2024-06-28 16:34:42'),
(157,45,96,0,'ativo','2024-06-28 16:49:03','2024-06-28 16:49:03'),
(158,38,100,0,'ativo','2024-06-28 17:54:08','2024-06-28 17:54:08'),
(159,38,98,2,'ativo','2024-06-28 17:54:08','2024-06-28 17:54:08'),
(160,38,99,1,'ativo','2024-06-28 17:54:08','2024-06-28 17:54:08'),
(161,38,97,3,'ativo','2024-06-28 17:54:08','2024-06-28 17:54:08'),
(162,41,102,0,'ativo','2024-06-28 17:55:13','2024-06-28 17:55:13'),
(163,41,101,1,'ativo','2024-06-28 17:55:13','2024-06-28 17:55:13'),
(164,46,106,0,'ativo','2024-06-28 17:57:24','2024-06-28 17:57:24'),
(165,46,105,1,'ativo','2024-06-28 17:57:24','2024-06-28 17:57:24'),
(166,46,103,3,'ativo','2024-06-28 17:57:24','2024-06-28 17:57:24'),
(167,46,104,2,'ativo','2024-06-28 17:57:24','2024-06-28 17:57:24'),
(168,48,108,0,'ativo','2024-06-28 17:59:09','2024-06-28 17:59:09'),
(169,48,107,1,'ativo','2024-06-28 17:59:09','2024-06-28 17:59:09'),
(170,32,112,0,'ativo','2024-06-28 18:00:44','2024-06-28 18:00:44'),
(171,32,111,1,'ativo','2024-06-28 18:00:44','2024-06-28 18:00:44'),
(172,32,110,2,'ativo','2024-06-28 18:00:44','2024-06-28 18:00:44'),
(178,43,120,0,'ativo','2024-06-28 18:08:07','2024-06-28 18:08:07'),
(179,43,118,2,'ativo','2024-06-28 18:08:07','2024-06-28 18:08:07'),
(180,43,119,1,'ativo','2024-06-28 18:08:07','2024-06-28 18:08:07'),
(181,29,121,0,'ativo','2024-06-28 18:09:25','2024-06-28 18:09:25'),
(186,14,44,0,'ativo','2024-06-28 18:12:04','2024-06-28 18:12:04'),
(187,14,43,1,'ativo','2024-06-28 18:12:04','2024-06-28 18:12:04'),
(188,22,128,0,'ativo','2024-06-28 18:17:49','2024-06-28 18:17:49'),
(189,22,126,2,'ativo','2024-06-28 18:17:49','2024-06-28 18:17:49'),
(190,22,127,1,'ativo','2024-06-28 18:17:49','2024-06-28 18:17:49'),
(191,20,45,3,'ativo','2024-06-28 18:23:44','2024-06-28 18:23:44'),
(192,20,47,1,'ativo','2024-06-28 18:23:44','2024-06-28 18:23:44'),
(193,20,46,2,'ativo','2024-06-28 18:23:44','2024-06-28 18:23:44'),
(194,20,48,0,'ativo','2024-06-28 18:23:44','2024-06-28 18:23:44'),
(195,47,122,3,'ativo','2024-06-28 18:59:06','2024-06-28 18:59:06'),
(196,47,123,2,'ativo','2024-06-28 18:59:06','2024-06-28 18:59:06'),
(197,47,125,0,'ativo','2024-06-28 18:59:06','2024-06-28 18:59:06'),
(198,47,124,1,'ativo','2024-06-28 18:59:06','2024-06-28 18:59:06'),
(199,50,117,0,'ativo','2024-06-28 19:59:07','2024-06-28 19:59:07'),
(200,50,116,1,'ativo','2024-06-28 19:59:07','2024-06-28 19:59:07'),
(201,50,115,2,'ativo','2024-06-28 19:59:07','2024-06-28 19:59:07'),
(202,50,114,3,'ativo','2024-06-28 19:59:07','2024-06-28 19:59:07'),
(203,50,113,4,'ativo','2024-06-28 19:59:07','2024-06-28 19:59:07'),
(204,51,133,0,'ativo','2024-07-16 20:08:43','2024-07-16 20:08:43'),
(205,51,132,1,'ativo','2024-07-16 20:08:43','2024-07-16 20:08:43'),
(206,51,130,3,'ativo','2024-07-16 20:08:43','2024-07-16 20:08:43'),
(207,51,131,2,'ativo','2024-07-16 20:08:43','2024-07-16 20:08:43'),
(208,51,129,4,'ativo','2024-07-16 20:08:43','2024-07-16 20:08:43'),
(209,13,24,0,'ativo','2024-07-19 19:25:07','2024-07-19 19:25:07'),
(210,55,153,0,'ativo','2024-07-19 19:49:38','2024-07-19 19:49:38'),
(211,55,152,1,'ativo','2024-07-19 19:49:38','2024-07-19 19:49:38'),
(220,58,161,0,'ativo','2024-07-22 14:05:45','2024-07-22 14:05:45'),
(221,58,159,2,'ativo','2024-07-22 14:05:45','2024-07-22 14:05:45'),
(222,58,158,3,'ativo','2024-07-22 14:05:45','2024-07-22 14:05:45'),
(223,58,160,1,'ativo','2024-07-22 14:05:45','2024-07-22 14:05:45'),
(224,59,163,0,'ativo','2024-07-22 14:10:12','2024-07-22 14:10:12'),
(225,60,168,0,'ativo','2024-07-22 14:23:58','2024-07-22 14:23:58'),
(226,60,165,3,'ativo','2024-07-22 14:23:58','2024-07-22 14:23:58'),
(227,60,167,1,'ativo','2024-07-22 14:23:58','2024-07-22 14:23:58'),
(228,60,166,2,'ativo','2024-07-22 14:23:58','2024-07-22 14:23:58'),
(229,60,164,4,'ativo','2024-07-22 14:23:58','2024-07-22 14:23:58'),
(283,71,218,0,'ativo','2024-07-22 19:07:08','2024-07-22 19:07:08'),
(284,71,217,1,'ativo','2024-07-22 19:07:08','2024-07-22 19:07:08'),
(311,61,174,0,'ativo','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(312,61,173,1,'ativo','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(313,61,172,2,'ativo','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(314,61,171,3,'ativo','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(315,61,170,4,'ativo','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(316,61,169,5,'ativo','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(329,63,184,0,'ativo','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(330,63,183,1,'ativo','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(331,63,182,2,'ativo','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(332,63,181,3,'ativo','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(333,63,180,4,'ativo','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(334,63,179,5,'ativo','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(335,56,152,0,'ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(336,56,147,1,'ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(337,56,146,2,'ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(338,56,144,3,'ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(339,56,143,4,'ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(340,56,142,5,'ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(341,56,140,6,'ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(342,56,139,7,'ativo','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(343,62,178,0,'ativo','2024-07-24 12:46:04','2024-07-24 12:46:04'),
(344,62,177,1,'ativo','2024-07-24 12:46:04','2024-07-24 12:46:04'),
(345,62,176,2,'ativo','2024-07-24 12:46:04','2024-07-24 12:46:04'),
(346,62,175,3,'ativo','2024-07-24 12:46:04','2024-07-24 12:46:04'),
(347,64,189,0,'ativo','2024-07-24 12:47:09','2024-07-24 12:47:09'),
(348,64,188,1,'ativo','2024-07-24 12:47:09','2024-07-24 12:47:09'),
(349,64,187,2,'ativo','2024-07-24 12:47:09','2024-07-24 12:47:09'),
(350,64,186,3,'ativo','2024-07-24 12:47:09','2024-07-24 12:47:09'),
(351,64,185,4,'ativo','2024-07-24 12:47:09','2024-07-24 12:47:09'),
(352,65,197,0,'ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(353,65,196,1,'ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(354,65,195,2,'ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(355,65,194,3,'ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(356,65,193,4,'ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(357,65,192,5,'ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(358,65,191,6,'ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(359,65,190,7,'ativo','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(360,66,203,0,'ativo','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(361,66,202,1,'ativo','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(362,66,201,2,'ativo','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(363,66,200,3,'ativo','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(364,66,199,4,'ativo','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(365,66,198,5,'ativo','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(366,67,210,0,'ativo','2024-07-24 12:51:11','2024-07-24 12:51:11'),
(367,67,209,1,'ativo','2024-07-24 12:51:11','2024-07-24 12:51:11'),
(368,67,208,2,'ativo','2024-07-24 12:51:11','2024-07-24 12:51:11'),
(369,67,207,3,'ativo','2024-07-24 12:51:11','2024-07-24 12:51:11'),
(370,67,206,4,'ativo','2024-07-24 12:51:11','2024-07-24 12:51:11'),
(371,68,133,0,'ativo','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(372,68,132,1,'ativo','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(373,68,131,2,'ativo','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(374,68,130,3,'ativo','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(375,68,129,4,'ativo','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(376,69,216,0,'ativo','2024-07-24 12:52:53','2024-07-24 12:52:53'),
(377,69,215,1,'ativo','2024-07-24 12:52:53','2024-07-24 12:52:53'),
(378,69,214,2,'ativo','2024-07-24 12:52:53','2024-07-24 12:52:53'),
(379,69,213,3,'ativo','2024-07-24 12:52:53','2024-07-24 12:52:53'),
(380,69,212,4,'ativo','2024-07-24 12:52:53','2024-07-24 12:52:53'),
(381,69,211,5,'ativo','2024-07-24 12:52:53','2024-07-24 12:52:53'),
(382,70,218,0,'ativo','2024-07-24 12:53:53','2024-07-24 12:53:53'),
(383,70,217,1,'ativo','2024-07-24 12:53:53','2024-07-24 12:53:53'),
(384,72,242,0,'ativo','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(385,72,241,1,'ativo','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(386,72,240,2,'ativo','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(387,72,239,3,'ativo','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(388,72,238,4,'ativo','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(389,72,237,5,'ativo','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(393,73,232,0,'ativo','2024-07-24 13:00:50','2024-07-24 13:00:50'),
(394,73,231,1,'ativo','2024-07-24 13:00:50','2024-07-24 13:00:50'),
(395,73,230,2,'ativo','2024-07-24 13:00:50','2024-07-24 13:00:50'),
(396,74,225,0,'ativo','2024-07-24 13:01:16','2024-07-24 13:01:16'),
(397,74,224,1,'ativo','2024-07-24 13:01:16','2024-07-24 13:01:16'),
(398,75,229,0,'ativo','2024-07-24 13:02:02','2024-07-24 13:02:02'),
(399,75,228,1,'ativo','2024-07-24 13:02:02','2024-07-24 13:02:02'),
(406,76,232,0,'ativo','2024-07-24 13:04:05','2024-07-24 13:04:05'),
(407,76,231,1,'ativo','2024-07-24 13:04:05','2024-07-24 13:04:05'),
(408,76,230,2,'ativo','2024-07-24 13:04:05','2024-07-24 13:04:05');

/*Table structure for table `produtos_videos` */

DROP TABLE IF EXISTS `produtos_videos`;

CREATE TABLE `produtos_videos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_produto` int(11) NOT NULL,
  `url` varchar(255) NOT NULL,
  `ordem` int(11) NOT NULL,
  `status` enum('ativo','inativo') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `produtos_videos` */

/*Table structure for table `promocoes` */

DROP TABLE IF EXISTS `promocoes`;

CREATE TABLE `promocoes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_produto` int(11) DEFAULT NULL,
  `de` int(11) NOT NULL,
  `ate` int(11) DEFAULT NULL,
  `tipo` enum('porcentagem','real') DEFAULT NULL,
  `desconto` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=208 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `promocoes` */

insert  into `promocoes`(`id`,`id_produto`,`de`,`ate`,`tipo`,`desconto`,`created_at`,`updated_at`) values 
(84,53,3,5,NULL,'15','2024-07-19 19:17:40','2024-07-19 19:17:40'),
(91,60,3,5,NULL,'20','2024-07-22 14:23:58','2024-07-22 14:23:58'),
(92,60,5,10,NULL,'30','2024-07-22 14:23:58','2024-07-22 14:23:58'),
(93,60,10,28,NULL,'50','2024-07-22 14:23:58','2024-07-22 14:23:58'),
(121,71,7,13,NULL,'30','2024-07-22 19:07:08','2024-07-22 19:07:08'),
(122,71,14,27,NULL,'50','2024-07-22 19:07:08','2024-07-22 19:07:08'),
(123,71,28,NULL,NULL,'60','2024-07-22 19:07:08','2024-07-22 19:07:08'),
(145,61,7,13,NULL,'30','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(146,61,14,27,NULL,'50','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(147,61,28,NULL,NULL,'60','2024-07-24 12:42:12','2024-07-24 12:42:12'),
(154,63,7,13,NULL,'30','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(155,63,14,27,NULL,'50','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(156,63,28,NULL,NULL,'60','2024-07-24 12:45:31','2024-07-24 12:45:31'),
(157,56,7,13,NULL,'30','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(158,56,14,27,NULL,'50','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(159,56,28,NULL,NULL,'60','2024-07-24 12:45:44','2024-07-24 12:45:44'),
(160,62,7,13,NULL,'30','2024-07-24 12:46:04','2024-07-24 12:46:04'),
(161,62,14,27,NULL,'50','2024-07-24 12:46:04','2024-07-24 12:46:04'),
(162,62,28,NULL,NULL,'60','2024-07-24 12:46:04','2024-07-24 12:46:04'),
(163,64,7,13,NULL,'30','2024-07-24 12:47:09','2024-07-24 12:47:09'),
(164,64,14,27,NULL,'50','2024-07-24 12:47:09','2024-07-24 12:47:09'),
(165,64,28,NULL,NULL,'60','2024-07-24 12:47:09','2024-07-24 12:47:09'),
(166,65,7,13,NULL,'30','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(167,65,14,27,NULL,'50','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(168,65,28,NULL,NULL,'60','2024-07-24 12:49:08','2024-07-24 12:49:08'),
(169,66,7,13,NULL,'30','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(170,66,14,27,NULL,'50','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(171,66,28,NULL,NULL,'60','2024-07-24 12:50:14','2024-07-24 12:50:14'),
(172,67,7,13,NULL,'30','2024-07-24 12:51:11','2024-07-24 12:51:11'),
(173,67,14,27,NULL,'50','2024-07-24 12:51:11','2024-07-24 12:51:11'),
(174,67,28,NULL,NULL,'60','2024-07-24 12:51:11','2024-07-24 12:51:11'),
(175,68,7,13,NULL,'30','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(176,68,14,27,NULL,'50','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(177,68,28,NULL,NULL,'60','2024-07-24 12:52:14','2024-07-24 12:52:14'),
(178,69,7,13,NULL,'30','2024-07-24 12:52:53','2024-07-24 12:52:53'),
(179,69,14,27,NULL,'50','2024-07-24 12:52:53','2024-07-24 12:52:53'),
(180,69,28,NULL,NULL,'60','2024-07-24 12:52:53','2024-07-24 12:52:53'),
(181,70,7,13,NULL,'30','2024-07-24 12:53:53','2024-07-24 12:53:53'),
(182,70,14,27,NULL,'50','2024-07-24 12:53:53','2024-07-24 12:53:53'),
(183,70,28,NULL,NULL,'60','2024-07-24 12:53:53','2024-07-24 12:53:53'),
(184,72,7,13,NULL,'30','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(185,72,14,27,NULL,'50','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(186,72,28,NULL,NULL,'60','2024-07-24 12:58:41','2024-07-24 12:58:41'),
(190,73,7,13,NULL,'30','2024-07-24 13:00:50','2024-07-24 13:00:50'),
(191,73,14,27,NULL,'50','2024-07-24 13:00:50','2024-07-24 13:00:50'),
(192,73,28,NULL,NULL,'60','2024-07-24 13:00:50','2024-07-24 13:00:50'),
(193,74,7,13,NULL,'30','2024-07-24 13:01:16','2024-07-24 13:01:16'),
(194,74,14,27,NULL,'50','2024-07-24 13:01:16','2024-07-24 13:01:16'),
(195,74,28,NULL,NULL,'60','2024-07-24 13:01:16','2024-07-24 13:01:16'),
(196,75,7,13,NULL,'30','2024-07-24 13:02:02','2024-07-24 13:02:02'),
(197,75,14,27,NULL,'50','2024-07-24 13:02:02','2024-07-24 13:02:02'),
(198,75,28,NULL,NULL,'60','2024-07-24 13:02:02','2024-07-24 13:02:02'),
(205,76,7,13,NULL,'30','2024-07-24 13:04:05','2024-07-24 13:04:05'),
(206,76,14,27,NULL,'50','2024-07-24 13:04:05','2024-07-24 13:04:05'),
(207,76,28,NULL,NULL,'60','2024-07-24 13:04:05','2024-07-24 13:04:05');

/*Table structure for table `regiao_atendidas` */

DROP TABLE IF EXISTS `regiao_atendidas`;

CREATE TABLE `regiao_atendidas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_franqueado` int(11) NOT NULL,
  `bairro` varchar(255) DEFAULT NULL,
  `cidade` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `valor_entrega_expresso` decimal(10,2) NOT NULL,
  `valor_entrega_economico` decimal(10,2) DEFAULT NULL,
  `tempo_entrega` varchar(255) DEFAULT NULL,
  `status` enum('ativo','inativo') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `regiao_atendidas` */

insert  into `regiao_atendidas`(`id`,`id_franqueado`,`bairro`,`cidade`,`estado`,`valor_entrega_expresso`,`valor_entrega_economico`,`tempo_entrega`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(3,1,'Residencial Sao Francisco',' São José dos Campos ',' SP',10.00,5.00,'30','ativo','2024-06-14 17:22:55','2024-06-14 17:22:55',NULL),
(4,1,'Centro',' Rio de Janeiro ',' RJ',10.00,NULL,'30','ativo','2024-06-14 17:40:04','2024-06-14 17:40:04',NULL),
(5,1,'Centro',' São Paulo ',' SP',10.00,NULL,'30','ativo','2024-06-14 17:40:25','2024-06-14 17:40:25',NULL),
(6,1,'Centro',' Aracaju ',' SE',10.00,NULL,'30','ativo','2024-06-14 17:40:41','2024-06-14 17:40:41',NULL),
(7,1,'Águas de Lindóia',' SP',NULL,10.00,NULL,'30','ativo','2024-06-14 17:41:09','2024-06-14 17:41:09',NULL),
(8,1,'Sinop',' MT',NULL,10.00,NULL,'30','ativo','2024-06-14 17:42:03','2024-06-14 17:42:03',NULL),
(9,1,'Centro',' Petrópolis ',' RJ',10.00,NULL,'30','ativo','2024-06-14 17:42:23','2024-06-14 17:42:23',NULL),
(10,2,'Centro',' São Paulo ',' SP',10.00,5.00,'5','ativo','2024-07-18 18:06:36','2024-07-18 18:06:36',NULL);

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_franquia` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `role` enum('master','admin','user','franqueado') NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`id_franquia`,`name`,`email`,`email_verified_at`,`password`,`status`,`role`,`remember_token`,`created_at`,`updated_at`,`deleted_at`) values 
(1,NULL,'Admin','Admin@admin.com',NULL,'$2y$10$73mmZFK67gvUqiy7MzxY.udUBFFG1OQ37s888KF3OX2mYZmZJf8e2','inativo','master',NULL,NULL,'2024-06-03 14:56:39',NULL),
(10,NULL,'Manuel Otávio Monteiro','manuel_otavio_monteiro@ft.unicamp.br',NULL,'$2y$10$stJzwZ2jBu0BL3MPPEF9i.5hJ2TJ2rGaAnzQNA4BecoOPC0IcHYBa','ativo','user',NULL,'2024-06-19 14:11:50','2024-06-19 14:11:50',NULL),
(11,NULL,'Nicolly Ginevro de Souza','nicolly@dvelopers.com.br',NULL,'$2y$10$vAeJDc1zRcReSwcMCYDhtOv75G3Sd4HhQmSx6sdsNBc647SFIuVF2','ativo','user',NULL,'2024-06-19 18:42:50','2024-06-19 18:42:50',NULL),
(12,1,'franqueado','franqueado@facilitrip.com.br',NULL,'$2y$10$UnBQdJDb3OImp8pgO0MB1esn0Q0pG37KE7Biwi2iOnjyWF3w17T4O','ativo','franqueado',NULL,NULL,NULL,NULL),
(13,NULL,'teste cliente','teste@teste.com',NULL,'$2y$10$0GWSX5KPpO7XwgyFE1nYVedZ7NvUCE4HtI0ziyFzJbOKNt4WpcEWe','ativo','user',NULL,'2024-07-03 20:45:28','2024-07-03 20:45:28',NULL),
(15,NULL,'Admin Facilitrip','admin@facilitrip.com.br',NULL,'$2y$10$UnBQdJDb3OImp8pgO0MB1esn0Q0pG37KE7Biwi2iOnjyWF3w17T4O','ativo','master',NULL,NULL,'2024-06-03 14:56:39',NULL),
(16,NULL,'','',NULL,'','ativo','user',NULL,NULL,NULL,NULL);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
