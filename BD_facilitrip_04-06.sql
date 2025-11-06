/*
SQLyog Community v13.2.0 (64 bit)
MySQL - 8.0.33 : Database - facili_trip
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`facili_trip` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `facili_trip`;

/*Table structure for table `avaliacoes` */

DROP TABLE IF EXISTS `avaliacoes`;

CREATE TABLE `avaliacoes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pedido` int NOT NULL,
  `id_produto` int NOT NULL,
  `id_cliente` int NOT NULL,
  `id_franqueado` int NOT NULL,
  `classificacao` int DEFAULT NULL,
  `descricao` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `avaliacoes` */

/*Table structure for table `banners` */

DROP TABLE IF EXISTS `banners`;

CREATE TABLE `banners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ordem` int DEFAULT NULL,
  `id_media_desktop` int DEFAULT NULL,
  `id_media_mobile` int DEFAULT NULL,
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `new_window` enum('sim','nao') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'nao',
  `status` enum('ativo','inativo') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'inativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `banners` */

insert  into `banners`(`id`,`titulo`,`ordem`,`id_media_desktop`,`id_media_mobile`,`url`,`new_window`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(4,'Banner 1',1,20,NULL,NULL,'nao','ativo','2024-05-25 10:35:22','2024-06-04 07:26:49',NULL),
(5,'Banner 2',2,21,NULL,NULL,'nao','ativo','2024-05-27 13:02:54','2024-06-04 07:26:53',NULL),
(6,'Banner 3',3,22,NULL,NULL,'nao','ativo','2024-05-27 13:06:42','2024-05-27 13:06:42',NULL),
(7,'Pastel e Coca 2222',22,5,6,'xxxx3333xxxxxxxxx','nao','inativo','2024-05-28 15:00:01','2024-06-04 07:13:28',NULL);

/*Table structure for table `base_conhecimento_categorias` */

DROP TABLE IF EXISTS `base_conhecimento_categorias`;

CREATE TABLE `base_conhecimento_categorias` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipo` enum('toy','trip') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'trip',
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `base_conhecimento_categorias` */

insert  into `base_conhecimento_categorias`(`id`,`titulo`,`tipo`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(1,'XPTO','toy','ativo','2024-05-28 17:59:44','2024-05-28 17:59:44',NULL),
(2,'XPTO 2','trip','ativo','2024-05-28 18:00:01','2024-05-28 18:00:01',NULL);

/*Table structure for table `base_conhecimentos` */

DROP TABLE IF EXISTS `base_conhecimentos`;

CREATE TABLE `base_conhecimentos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_categoria` int NOT NULL,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descricao` longtext COLLATE utf8mb4_unicode_ci,
  `tipo` enum('toy','trip') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `base_conhecimentos` */

insert  into `base_conhecimentos`(`id`,`id_categoria`,`titulo`,`descricao`,`tipo`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(1,1,'Example 7','jdkslajdla  dlsakdmlkasmd ldkksadlkl','toy','ativo','2024-05-28 18:15:10','2024-05-28 18:15:10',NULL),
(2,2,'Example 13','djaskd jkhgkfh ljhçgjlçlhg','trip','ativo','2024-05-28 18:19:33','2024-05-28 18:19:33',NULL);

/*Table structure for table `configuracoes` */

DROP TABLE IF EXISTS `configuracoes`;

CREATE TABLE `configuracoes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_franqueado` bigint DEFAULT NULL,
  `tipo_franqueado` enum('toy','trip') COLLATE utf8mb4_unicode_ci DEFAULT 'trip',
  `param` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `configuracoes` */

insert  into `configuracoes`(`id`,`titulo`,`id_franqueado`,`tipo_franqueado`,`param`,`value`,`created_at`,`updated_at`,`deleted_at`) values 
(3,'Email Financeiro',1,'trip','email-financeiro','financeiro@facilitrip.com.br',NULL,NULL,NULL),
(4,'Instagram Nome',1,'trip','instagram-nome','@facilitrip',NULL,NULL,NULL),
(5,'Email Principal 123',1,'toy','email-principal-123','contato123@empresa.com.br','2024-05-31 13:02:42','2024-05-31 13:22:31',NULL),
(6,'Whatsapp',1,'toy','whatsapp','(12) 3933-8000','2024-05-31 13:52:46','2024-05-31 13:52:46',NULL),
(7,'Telefone Principal',1,'toy','telefone-principal','(19) 99716-0000','2024-05-31 13:53:30','2024-05-31 13:53:30',NULL),
(8,'Facebook Toy',1,'toy','facebook-toy','facebook.com/facilitoy','2024-05-31 15:26:03','2024-05-31 15:26:03',NULL),
(9,'Facebook Trip',1,'trip','facebook-trip','facebook.com/facilitrip','2024-05-31 15:26:17','2024-05-31 15:26:17',NULL);

/*Table structure for table `cupons` */

DROP TABLE IF EXISTS `cupons`;

CREATE TABLE `cupons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('porcentagem','real') COLLATE utf8mb4_unicode_ci NOT NULL,
  `modalidade` enum('frete','produtos') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `qtd` int NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `valor_minimo` decimal(10,2) NOT NULL,
  `status` enum('ativo','inativo') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cupons` */

insert  into `cupons`(`id`,`codigo`,`tipo`,`modalidade`,`qtd`,`valor`,`valor_minimo`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(1,'CAR-10','porcentagem','produtos',3,10.00,0.00,'inativo',NULL,'2024-05-13 13:57:32',NULL),
(2,'FRETE-50','porcentagem','frete',5,50.00,0.00,'inativo',NULL,'2024-05-13 13:57:28',NULL),
(3,'PROMO-20','porcentagem','produtos',3,20.00,0.00,'inativo','2024-05-10 14:39:28','2024-05-13 13:57:34',NULL);

/*Table structure for table `dados_clientes` */

DROP TABLE IF EXISTS `dados_clientes`;

CREATE TABLE `dados_clientes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `cpf` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cnpj` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `celular` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cep` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `endereco` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero` int DEFAULT NULL,
  `complemento` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bairro` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cidade` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pais` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('ativo','inativo','removido') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dados_clientes_id_user_foreign` (`id_user`),
  CONSTRAINT `dados_clientes_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `dados_clientes` */

insert  into `dados_clientes`(`id`,`id_user`,`cpf`,`cnpj`,`celular`,`telefone`,`cep`,`endereco`,`numero`,`complemento`,`bairro`,`cidade`,`estado`,`pais`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(17,20,'602.613.238-49','05.220.999/0001-22','(12) 3951-8950',NULL,'12230-085','R. Pedro Laet Lapinha 233',108,NULL,'Floradas de São José','Jacareí','SP','Brasil','ativo','2024-05-13 13:29:43','2024-05-13 13:36:11',NULL),
(18,21,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ativo','2024-05-13 13:46:36','2024-05-13 13:46:36',NULL);

/*Table structure for table `depoimentos` */

DROP TABLE IF EXISTS `depoimentos`;

CREATE TABLE `depoimentos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_foto` int DEFAULT NULL,
  `texto` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_franqueado` enum('toy','trip') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'trip',
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `depoimentos` */

insert  into `depoimentos`(`id`,`id_foto`,`texto`,`tipo_franqueado`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(1,23,'<p><span style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\">Carrinho muito bom. Ele roda muito macio, é bem bonito e de excelente qualidade. Só não é nada macio, compramos um colchãozimho pra ficar mais confortável pra meu bebê.&nbsp;</span><br></p>','toy','ativo','2024-06-03 23:35:48','2024-06-04 07:42:45',NULL),
(2,24,'<p><span style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\">&nbsp;o Carrinho superou minhas expectativas, é mais bonito pessoalmente, minha cidade tem mt sol, proteção dele de sol é enorme, muito confortável e macio onde o bebe deita, comprei bebe conforto cocoon da galzerano e adaptou perfeitamente, da para montar e desmontar com 1 mão, onde bebe deita da para deixar na virado para quem esta empurrando ou para frente, tem cinto de segurança, vira berço moises, 3 opções de inclinação espaço na parte de baixo cabe bolsas grandes e tudo que bebe precisa.&nbsp;</span><br></p>','trip','ativo','2024-06-04 00:23:40','2024-06-04 09:50:26',NULL),
(3,25,'<p><span style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\">Amei o carrinho, uma pena é a cor, na foto mostra tipo um chocolate com rosa, pessoalmente é esverdeado, não gostei, só não vou pedir devolução pq vai dar muito trabalho pelo tamanho, não fiquei satisfeita!</span><br></p>','toy','ativo','2024-06-04 00:33:35','2024-06-04 00:33:35',NULL),
(4,26,'<p><span style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\">O carrinho é frágil. Pensei que era reversível, mas não é.</span><br style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\"><span style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\">O acento, encosto e laterias são duros, nada confortável pro bebê.</span><br style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\"><span style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\">O bebê conforto da mesma forma, duro.</span><br style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\"><span style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\">O bebê conforto, não veio na cor preto com cobre igual o anúncio.</span><br style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\"><span style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\">A entrega foi rápida e bem embalado.</span><br style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\"><span style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\">Só a qualidade do produto que não é bom</span><br></p>','toy','ativo','2024-06-04 00:34:19','2024-06-04 00:34:19',NULL),
(5,27,'<p><span style=\"color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\">Apaixonada no carrinho, superou minhas expectativas. Um ótimo tamanho, fácil de desmontar para por no porta malas, com uma mão apenas dá para desmontar. O que mais me agradou foi o fato de ele ser reverso, pois gosto de ter a criança de frente para mim, isso é muito útil na minha opinião. Sem contar que ele é Moisés também. Carrinho lindo e o material e os acabamentos são de excelente qualidade.</span><br></p>','trip','ativo','2024-06-04 00:35:14','2024-06-04 09:50:27',NULL);

/*Table structure for table `duvidas_frequentes` */

DROP TABLE IF EXISTS `duvidas_frequentes`;

CREATE TABLE `duvidas_frequentes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pergunta` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `resposta` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_franqueado` enum('toy','trip') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'trip',
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `duvidas_frequentes` */

insert  into `duvidas_frequentes`(`id`,`pergunta`,`resposta`,`tipo_franqueado`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(1,'Como funciona o parcelamento com cartão de crédito?','<p><span style=\"color: rgb(85, 85, 85); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif;\">O parcelamento com cartão de crédito é oferecido somente quando alguns requisitos são preenchidos. Seu pedido deve se qualificar e seu cartão de crédito deve aceitar planos de parcelamento.</span><br></p>','trip','ativo','2024-06-04 09:12:37','2024-06-04 09:21:12',NULL),
(2,'Sobre a nossa política de devolução, como é?','<p><span style=\"color: rgb(85, 85, 85); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif;\">A Amazon.com.br aceita a devolução de produtos físicos em até 30 dias a partir da data de recebimento do pedido, com exceção de produtos comestíveis, cujo prazo para devolução é de até 7 dias após a data de recebimento. Vários vendedores parceiros têm políticas de devolução semelhantes às da Amazon.com.br, mas elas podem variar de acordo com o vendedor.</span><br></p>','toy','ativo','2024-06-04 09:22:36','2024-06-04 09:22:36',NULL),
(3,'Como devolvo itens que aluguei ?','<p><span style=\"color: rgb(85, 85, 85); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif;\">Você pode devolver itens&nbsp;</span><span id=\"GUID-852A7E32-0DAA-4D6A-9D0E-3215F0E9B2CA__GUID-25A5BFF7-B512-48EB-A32C-32995DA27414\" style=\"color: rgb(85, 85, 85); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif;\">elegíveis</span><span style=\"color: rgb(85, 85, 85); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif;\">&nbsp;vendidos na&nbsp;</span><span id=\"GUID-852A7E32-0DAA-4D6A-9D0E-3215F0E9B2CA__GUID-19AEFD8E-B97E-431C-8C01-5D99C7FE5399\" style=\"color: rgb(85, 85, 85); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif;\">Amazon.com.br</span><span class=\"help-display-cond help-display-cond-hidden help-display-cond-rule-platform-DesktopBrowser\" id=\"GUID-852A7E32-0DAA-4D6A-9D0E-3215F0E9B2CA__PH_484292E9A1FC4E1090C7BF972FE61F7D\" style=\"color: rgb(85, 85, 85); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif;\">&nbsp;por meio do&nbsp;<a href=\"https://www.amazon.com.br/returns\" target=\"_blank\" style=\"text-decoration: none; color: rgb(0, 113, 133);\">Centro de devoluções online</a></span><span style=\"color: rgb(85, 85, 85); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif;\">. Há diferentes opções de devolução, dependendo do vendedor, do produto ou do motivo da devolução.</span><br></p>','toy','ativo','2024-06-04 09:23:55','2024-06-04 09:23:55',NULL),
(4,'Quanto tempo leva para receber um reembolso?','<p style=\"padding: 0px; margin-right: 0px; margin-bottom: 14px; margin-left: 0px; color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\">Se você devolveu um produto, dependendo de onde você mora, estimamos que pode levar até três semanas após o envio do pacote para recebermos a devolução. Pode levar mais três dias úteis para processarmos a devolução e solicitarmos o reembolso. Saiba como&nbsp;<a class=\"same_window\" href=\"https://www.amazon.com.br/gp/help/customer/display.html?nodeId=GNF2KMBB2JD4VXV8\" target=\"_self\" style=\"text-decoration: none; color: rgb(0, 113, 133);\">rastrear sua devolução</a>.</p><p style=\"padding: 0px; margin: -4px 0px 14px; color: rgb(15, 17, 17); font-family: &quot;Amazon Ember&quot;, Arial, sans-serif; font-size: 14px;\">No caso de cancelamento da compra, processamos imediatamente o reembolso de pedidos pagos com parcelamento no cartão de crédito, Pix e boleto. Se você pagou à vista no cartão de crédito, você não foi cobrado pelo pedido cancelado.</p>','toy','ativo','2024-06-04 09:24:44','2024-06-04 09:24:44',NULL);

/*Table structure for table `entrega_pedido` */

DROP TABLE IF EXISTS `entrega_pedido`;

CREATE TABLE `entrega_pedido` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pedido` bigint unsigned NOT NULL,
  `id_itens_pedido` bigint unsigned NOT NULL,
  `data_entrega` date NOT NULL,
  `data_devolucao` date NOT NULL,
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `entrega_pedido_id_pedido_foreign` (`id_pedido`),
  KEY `entrega_pedido_id_itens_pedido_foreign` (`id_itens_pedido`),
  CONSTRAINT `entrega_pedido_id_itens_pedido_foreign` FOREIGN KEY (`id_itens_pedido`) REFERENCES `itens_pedido` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `entrega_pedido_id_pedido_foreign` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `entrega_pedido` */

/*Table structure for table `estoques` */

DROP TABLE IF EXISTS `estoques`;

CREATE TABLE `estoques` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_produto` int NOT NULL,
  `id_franqueado` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qtd` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `estoques` */

/*Table structure for table `failed_jobs` */

DROP TABLE IF EXISTS `failed_jobs`;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `failed_jobs` */

/*Table structure for table `favoritos` */

DROP TABLE IF EXISTS `favoritos`;

CREATE TABLE `favoritos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `id_produto` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `favoritos` */

insert  into `favoritos`(`id`,`id_user`,`id_produto`,`created_at`,`updated_at`) values 
(13,2,3,'2024-05-31 16:43:58','2024-05-31 16:43:58'),
(14,2,7,'2024-05-31 16:44:00','2024-05-31 16:44:00'),
(15,2,8,'2024-05-31 16:44:01','2024-05-31 16:44:01'),
(16,2,5,'2024-05-31 16:44:03','2024-05-31 16:44:03');

/*Table structure for table `franquias` */

DROP TABLE IF EXISTS `franquias`;

CREATE TABLE `franquias` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tipo_franqueado` enum('toy','trip') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'trip',
  `nome_franquia` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nome_responsavel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cpf` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cnpj` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `celular` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cep` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `endereco` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero` int DEFAULT NULL,
  `complemento` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bairro` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cidade` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pais` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `franquias` */

insert  into `franquias`(`id`,`tipo_franqueado`,`nome_franquia`,`nome_responsavel`,`cpf`,`cnpj`,`celular`,`telefone`,`cep`,`endereco`,`numero`,`complemento`,`bairro`,`cidade`,`estado`,`pais`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(1,'toy','Franquia 01','Weslley Fornari 2','266.605.778-07','00.987.089/0001-82','(81) 33214-8222',NULL,'12311-210','Av. do Crystal 2',3552,'Loja 132','Centro 2','Salvador 2','BH2','Brasil2','ativo',NULL,'2024-06-04 07:27:02',NULL),
(3,'toy','Franquia 02','Carlos Alberto','602.613.238-49','33.765.089/0002-90','(19) 2138-8900',NULL,'12.345.808','Ruas dos Lirios',1000,NULL,'Centro','Jacarei','SP','Brasil','ativo',NULL,'2024-05-28 14:35:57',NULL),
(5,'trip','Franquia 03','Rogerio Becker','328.526.128-52','33.333.333/3333-33','(12) 99719-2389','(54) 5555-5555','12311-210','R. Pedro Laet Lapinha 233',233,NULL,'Parque Califórnia','Jacareí','SP','Brasil','ativo','2024-04-24 22:07:43','2024-05-28 14:36:00',NULL),
(6,'trip','Franquia 04','Maria Margaret','328.526.128-52','55.555.555/5555-55','(58) 99999-9999',NULL,'12223-450','Rua Gustavo Rico Toro',333,NULL,'Cidade Vista Verde','São José dos Campos','SP','Brasil','ativo','2024-04-24 22:10:12','2024-04-24 22:10:12',NULL),
(7,'trip','Franquia 05','Beltrano4 da Cunha','328.526.128-52','45.546.456/5464-56','(99) 97774-4555',NULL,'12223-430','Avenida Pedro Friggi',555,NULL,'Cidade Vista Verde','São José dos Campos','SP','Brasil','ativo','2024-04-24 22:12:37','2024-04-24 22:12:37',NULL);

/*Table structure for table `itens_pedido` */

DROP TABLE IF EXISTS `itens_pedido`;

CREATE TABLE `itens_pedido` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pedido` bigint unsigned NOT NULL,
  `id_produto` bigint unsigned NOT NULL,
  `qtd` int NOT NULL,
  `valor_unitario` decimal(10,2) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `id_entrega_pedido` bigint unsigned NOT NULL,
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `itens_pedido_id_pedido_foreign` (`id_pedido`),
  KEY `itens_pedido_id_produto_foreign` (`id_produto`),
  CONSTRAINT `itens_pedido_id_pedido_foreign` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `itens_pedido_id_produto_foreign` FOREIGN KEY (`id_produto`) REFERENCES `produtos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `itens_pedido` */

/*Table structure for table `media` */

DROP TABLE IF EXISTS `media`;

CREATE TABLE `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `folder_parent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `folder` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `media` */

insert  into `media`(`id`,`file`,`type`,`alt`,`folder_parent`,`folder`,`created_at`,`updated_at`) values 
(3,'1715259787-trip.PNG','PNG',NULL,NULL,'uploads/','2024-05-09 13:03:07','2024-05-09 13:03:07'),
(4,'1715259808-brinquedo.PNG','PNG',NULL,NULL,'uploads/','2024-05-09 13:03:28','2024-05-09 13:03:28'),
(5,'1715604675-pastel.png','png',NULL,NULL,'uploads/','2024-05-13 12:51:15','2024-05-13 12:51:15'),
(6,'1715604687-cocalata-350.png','png',NULL,NULL,'uploads/','2024-05-13 12:51:27','2024-05-13 12:51:27'),
(7,'1715610360-macarronada.PNG','PNG',NULL,NULL,'uploads/','2024-05-13 14:26:00','2024-05-13 14:26:00'),
(8,'1715610373-trufa.PNG','PNG',NULL,NULL,'uploads/','2024-05-13 14:26:13','2024-05-13 14:26:13'),
(9,'1716397748-carrinho.PNG','PNG',NULL,NULL,'uploads/','2024-05-22 17:09:08','2024-05-22 17:09:08'),
(10,'1716402742-bebe-conforto.PNG','PNG',NULL,NULL,'uploads/','2024-05-22 18:32:22','2024-05-22 18:32:22'),
(11,'1716475551-cadeira-alimentcao.PNG','PNG',NULL,NULL,'uploads/','2024-05-23 14:45:51','2024-05-23 14:45:51'),
(12,'1716481560-carrinho01.PNG','PNG',NULL,NULL,'uploads/','2024-05-23 16:26:00','2024-05-23 16:26:00'),
(13,'1716482579-carrinho02.PNG','PNG',NULL,NULL,'uploads/','2024-05-23 16:42:59','2024-05-23 16:42:59'),
(14,'1716539640-cat-berco.PNG','PNG',NULL,NULL,'uploads/','2024-05-24 08:34:00','2024-05-24 08:34:00'),
(15,'1716540637-berco01.PNG','PNG',NULL,NULL,'uploads/','2024-05-24 08:50:37','2024-05-24 08:50:37'),
(16,'1716541101-bebe-conforto02.PNG','PNG',NULL,NULL,'uploads/','2024-05-24 08:58:21','2024-05-24 08:58:21'),
(17,'1716541273-bebe-conforto03.PNG','PNG',NULL,NULL,'uploads/','2024-05-24 09:01:13','2024-05-24 09:01:13'),
(18,'1716541537-cadeira01.PNG','PNG',NULL,NULL,'uploads/','2024-05-24 09:05:37','2024-05-24 09:05:37'),
(19,'1716541734-cadeira03.PNG','PNG',NULL,NULL,'uploads/','2024-05-24 09:08:54','2024-05-24 09:08:54'),
(20,'1716631167-banner-desktop-facilitrip.PNG','PNG',NULL,NULL,'uploads/','2024-05-25 09:59:28','2024-05-25 09:59:28'),
(21,'1716814923-banner-desktop-facilitrip02.PNG','PNG',NULL,NULL,'uploads/','2024-05-27 13:02:03','2024-05-27 13:02:03'),
(22,'1716815191-banner-desktop-facilitrip03.PNG','PNG',NULL,NULL,'uploads/','2024-05-27 13:06:31','2024-05-27 13:06:31'),
(23,'1717457738-depoimentos01.PNG','PNG',NULL,NULL,'uploads/','2024-06-03 23:35:38','2024-06-03 23:35:38'),
(24,'1717460611-depoimentos03.PNG','PNG',NULL,NULL,'uploads/','2024-06-04 00:23:31','2024-06-04 00:23:31'),
(25,'1717461210-depoimentos02.PNG','PNG',NULL,NULL,'uploads/','2024-06-04 00:33:30','2024-06-04 00:33:30'),
(26,'1717461253-depoimentos04.PNG','PNG',NULL,NULL,'uploads/','2024-06-04 00:34:13','2024-06-04 00:34:13'),
(27,'1717461299-depoimentos05.PNG','PNG',NULL,NULL,'uploads/','2024-06-04 00:34:59','2024-06-04 00:34:59');

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`migration`,`batch`) values 
(1,'2014_10_12_000001_create_users_table',1),
(2,'2014_10_12_100001_create_password_reset_tokens_table',1),
(3,'2019_08_19_000001_create_failed_jobs_table',1),
(4,'2019_12_14_000001_create_personal_access_tokens_table',1),
(5,'2014_10_12_0000014_create_users_table',2),
(6,'2014_10_12_100003_create_password_reset_tokens_table',2),
(7,'2019_08_19_000003_create_failed_jobs_table',2),
(8,'2019_12_14_000003_create_personal_access_tokens_table',2),
(9,'2024_03_23_142146_create_dados_clientes_table',2),
(10,'2024_03_23_142420_create_franquias_table',2),
(11,'2024_03_23_143903_create_pedidos_table',2),
(12,'2024_04_22_161549_create_base_conhecimentos_table',2),
(13,'2024_04_22_162714_create_base_conhecimento_categorias_table',2),
(14,'2024_04_22_165403_create_configuracoes_table',2),
(15,'2024_04_22_170046_create_media_table',2),
(16,'2024_04_22_171256_create_banners_table',2),
(17,'2024_04_22_171952_create_regiao_atendidas_table',2),
(18,'2024_04_22_173102_create_avaliacoes_table',2),
(19,'2024_04_22_175433_create_produto_categorias_table',2),
(20,'2024_04_22_180454_create_produtos_table',2),
(21,'2024_04_22_181955_create_produtos_caracteristicas_table',2),
(22,'2024_04_22_183048_create_produtos_videos_table',2),
(23,'2024_04_22_183536_create_produtos_fotos_table',2),
(24,'2024_04_22_184542_create_estoques_table',2),
(25,'2024_04_22_171259_create_banners_table',3),
(26,'2024_03_23_143018_create_media_table',4),
(27,'2024_03_23_143250_create_cupons_table',5),
(28,'2024_05_08_145856_create_itens_pedido_table',6),
(29,'2024_05_08_152123_create_entrega_pedido_table',6),
(30,'2024_05_27_221536_create_favoritos_table',7),
(31,'2024_05_28_143444_create_perguntas_frequentes_table',8),
(32,'2024_06_03_141427_create_depoimentos_table',8),
(33,'2024_06_04_075819_create_duvidas_frequentes_table',9);

/*Table structure for table `password_reset_tokens` */

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `password_reset_tokens` */

/*Table structure for table `pedidos` */

DROP TABLE IF EXISTS `pedidos`;

CREATE TABLE `pedidos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `numero` int NOT NULL,
  `id_cliente` int NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `valor_desconto` decimal(10,2) DEFAULT NULL,
  `id_cupom` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observacoes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `pedidos` */

/*Table structure for table `perguntas_frequentes` */

DROP TABLE IF EXISTS `perguntas_frequentes`;

CREATE TABLE `perguntas_frequentes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_produto` bigint unsigned NOT NULL,
  `id_cliente` bigint unsigned NOT NULL,
  `pergunta` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `resposta` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `perguntas_frequentes_id_produto_foreign` (`id_produto`),
  CONSTRAINT `perguntas_frequentes_id_produto_foreign` FOREIGN KEY (`id_produto`) REFERENCES `produtos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `perguntas_frequentes` */

/*Table structure for table `personal_access_tokens` */

DROP TABLE IF EXISTS `personal_access_tokens`;

CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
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
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descricao` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_parent` int DEFAULT NULL,
  `id_media` int NOT NULL,
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `produto_categorias` */

insert  into `produto_categorias`(`id`,`nome`,`slug`,`descricao`,`id_parent`,`id_media`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(1,'Carrinho de Bebê','carrinho-de-bebe-1','Para bebês e crianças',NULL,9,'ativo','2024-05-22 17:14:29','2024-05-23 17:45:13',NULL),
(4,'Bebê Conforto','bebe-conforto-4','1 a 3 anos',NULL,10,'ativo','2024-05-23 14:44:21','2024-05-23 14:44:21',NULL),
(5,'Cadeira de Alimentação','cadeira-de-alimentacao-5','Toda em madeira',NULL,11,'ativo','2024-05-23 14:45:58','2024-05-23 17:44:42',NULL),
(6,'Berços','bercos-6','Todas as idades',NULL,14,'ativo','2024-05-24 08:34:06','2024-05-24 08:34:06',NULL);

/*Table structure for table `produtos` */

DROP TABLE IF EXISTS `produtos`;

CREATE TABLE `produtos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_categoria` int NOT NULL,
  `descricao` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `valor_base_diaria` decimal(10,2) DEFAULT NULL,
  `tempo_entrega` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `produtos` */

insert  into `produtos`(`id`,`nome`,`slug`,`id_categoria`,`descricao`,`valor_base_diaria`,`tempo_entrega`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(3,'Mini Berço Badside portátil','mini-berco-badside-portatil-3',6,'Badside',329.00,NULL,'ativo','2024-05-24 08:38:39','2024-05-24 08:38:39',NULL),
(4,'Berço Moisés Co-bed Cinza','berco-moises-co-bed-cinza-4',6,'Kababy',599.90,NULL,'ativo','2024-05-24 08:52:01','2024-05-24 08:52:01',NULL),
(5,'Bebê Conforto Kids','bebe-conforto-kids-5',4,'Cosco',292.79,NULL,'ativo','2024-05-24 08:59:54','2024-05-24 08:59:54',NULL),
(6,'Bebê Conforto Infantil','bebe-conforto-infantil-6',4,'Voyage',349.90,NULL,'ativo','2024-05-24 09:02:12','2024-05-24 09:02:12',NULL),
(7,'Cadeira de Refeição Portátil','cadeira-de-refeicao-portatil-7',5,'Birigotto',131.00,NULL,'ativo','2024-05-24 09:07:16','2024-05-24 09:07:16',NULL),
(8,'Assento Elevatório','assento-elevatorio-8',5,'Chicco',206.63,NULL,'ativo','2024-05-24 09:09:16','2024-05-24 09:09:16',NULL),
(10,'Carrinho de Bebê Passeio','carrinho-de-bebe-passeio-10',1,'Maxi',499.00,NULL,'ativo','2024-05-24 12:47:08','2024-05-24 12:47:08',NULL),
(11,'Carrinho De Bebê 3 em 1','carrinho-de-bebe-3-em-1-11',1,'Galzerano',968.77,NULL,'ativo','2024-05-24 12:49:25','2024-05-24 12:49:25',NULL);

/*Table structure for table `produtos_caracteristicas` */

DROP TABLE IF EXISTS `produtos_caracteristicas`;

CREATE TABLE `produtos_caracteristicas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_produto` int DEFAULT NULL,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` longtext COLLATE utf8mb4_unicode_ci,
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `produtos_caracteristicas` */

insert  into `produtos_caracteristicas`(`id`,`id_produto`,`titulo`,`descricao`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(3,3,'Sobre o Item','Tamanho do berço montado (L x A x P): 133 x 80,5 x 66 cm','ativo','2024-05-24 08:38:39','2024-05-24 08:38:39',NULL),
(4,4,'Sobre o Item','Portátil ou portabilidade, fácil de montar','ativo','2024-05-24 08:52:01','2024-05-24 08:52:01',NULL),
(7,5,'Sobre o Item','5 modos de uso: fixo, balanço, transporte e instalação no carrinho e no automóvel','ativo','2024-05-24 08:59:54','2024-05-24 08:59:54',NULL),
(8,7,'Sobre o Item','Para crianças de 6 a 36 meses, até 15 Kg.  Bandeja e Sobrebandeja removível','ativo','2024-05-24 09:07:16','2024-05-24 09:07:16',NULL),
(9,8,'Sobre o Item','Super compacto: quando fechado fica com apenas 10cm de profundidade','ativo','2024-05-24 09:09:16','2024-05-24 09:09:16',NULL),
(10,9,'Sobre o Item','5 modos de uso: fixo, balanço, transporte e instalação no carrinho e no automóvel','ativo','2024-05-24 12:42:26','2024-05-24 12:42:26',NULL),
(11,10,'Sobre o Item','- Idade Recomendada: A Partir do Nascimento - Apoio dos pés ajustável - Recline total do encosto tipo berço - Fechamento prático com apenas uma mão - Pode ser levado em avião - Alça de transporte - Capota retrátil ampla com visor','ativo','2024-05-24 12:47:08','2024-05-24 12:47:08',NULL),
(12,11,'Sobre o Item','Assento Reclinável e reversível. Sistema de travamento automático e fechamento com uma mão.','ativo','2024-05-24 12:49:25','2024-05-24 12:49:25',NULL);

/*Table structure for table `produtos_fotos` */

DROP TABLE IF EXISTS `produtos_fotos`;

CREATE TABLE `produtos_fotos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_produto` int NOT NULL,
  `id_media` int DEFAULT NULL,
  `ordem` int DEFAULT NULL,
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `produtos_fotos` */

insert  into `produtos_fotos`(`id`,`id_produto`,`id_media`,`ordem`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(3,3,14,NULL,'ativo','2024-05-24 08:38:39','2024-05-24 08:38:39',NULL),
(4,4,15,NULL,'ativo','2024-05-24 08:52:01','2024-05-24 08:52:01',NULL),
(5,5,16,NULL,'ativo','2024-05-24 08:59:54','2024-05-24 08:59:54',NULL),
(6,6,17,NULL,'ativo','2024-05-24 09:02:12','2024-05-24 09:02:12',NULL),
(7,7,18,NULL,'ativo','2024-05-24 09:07:16','2024-05-24 09:07:16',NULL),
(8,8,19,NULL,'ativo','2024-05-24 09:09:16','2024-05-24 09:09:16',NULL),
(9,9,19,NULL,'ativo','2024-05-24 12:42:26','2024-05-24 12:42:26',NULL),
(10,10,12,NULL,'ativo','2024-05-24 12:47:08','2024-05-24 12:47:08',NULL),
(11,11,13,NULL,'ativo','2024-05-24 12:49:25','2024-05-24 12:49:25',NULL);

/*Table structure for table `produtos_videos` */

DROP TABLE IF EXISTS `produtos_videos`;

CREATE TABLE `produtos_videos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_produto` int NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ordem` int NOT NULL,
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `produtos_videos` */

insert  into `produtos_videos`(`id`,`id_produto`,`url`,`ordem`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(3,3,'https://www.youtube.com/watch?v=q8x3MIjkd-g',1,'ativo','2024-05-24 08:38:39','2024-05-24 08:38:39',NULL),
(6,6,'https://www.youtube.com/watch?v=32_ENl_JnIk',1,'ativo','2024-05-24 09:02:12','2024-05-24 09:02:12',NULL),
(7,7,'https://www.youtube.com/watch?v=vazLqZQh-Ho',1,'ativo','2024-05-24 09:07:16','2024-05-24 09:07:16',NULL),
(8,8,'https://www.youtube.com/watch?v=vazLqZQh-Ho',1,'ativo','2024-05-24 09:09:16','2024-05-24 09:09:16',NULL),
(9,10,'https://www.youtube.com/watch?v=xQ2ZJgCLu3w',1,'ativo','2024-05-24 12:47:08','2024-05-24 12:47:08',NULL),
(10,11,'https://www.youtube.com/watch?v=32_ENl_JnIk',1,'ativo','2024-05-24 12:49:25','2024-05-24 12:49:25',NULL);

/*Table structure for table `regiao_atendidas` */

DROP TABLE IF EXISTS `regiao_atendidas`;

CREATE TABLE `regiao_atendidas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_franqueado` int NOT NULL,
  `bairro` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cidade` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `valor_entrega` decimal(10,2) NOT NULL,
  `tempo_entrega` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `regiao_atendidas` */

insert  into `regiao_atendidas`(`id`,`id_franqueado`,`bairro`,`cidade`,`valor_entrega`,`tempo_entrega`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(1,1,'Vila Industrial',' São José dos Campos - SP',9.00,'60 minutos','ativo','2024-05-28 16:56:07','2024-05-28 17:16:17',NULL),
(2,3,'Vila Paiva',' São José dos Campos - SP',12.22,'62 minutos','ativo','2024-05-28 16:56:45','2024-05-28 17:18:33',NULL);

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_franquia` int DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `role` enum('master','admin','user','franqueado') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `status` enum('ativo','inativo') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ativo',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`id_franquia`,`name`,`email`,`email_verified_at`,`role`,`status`,`password`,`remember_token`,`created_at`,`updated_at`,`deleted_at`) values 
(1,1,'master','master@dvelopers.com.br',NULL,'master','ativo','$2y$10$OD1Z7JHlj2T5oTiXpCDlcOgOZOgGWSlbAZ91SG5al70uIb1WQZIpC',NULL,NULL,NULL,NULL),
(2,1,'Weslley','weslleyfornari@gmail.com',NULL,'user','ativo','$2y$10$OD1Z7JHlj2T5oTiXpCDlcOgOZOgGWSlbAZ91SG5al70uIb1WQZIpC',NULL,NULL,NULL,NULL),
(20,1,'Maria Luisa Nunes','malu123@gmail.com',NULL,'user','ativo','$2y$10$OD1Z7JHlj2T5oTiXpCDlcOgOZOgGWSlbAZ91SG5al70uIb1WQZIpC',NULL,'2024-05-13 13:29:43','2024-05-13 13:47:39',NULL),
(21,1,'Carlos alberto','caf@gmail.com',NULL,'user','ativo','$2y$10$OD1Z7JHlj2T5oTiXpCDlcOgOZOgGWSlbAZ91SG5al70uIb1WQZIpC',NULL,'2024-05-13 13:46:36','2024-05-13 13:46:36',NULL);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
