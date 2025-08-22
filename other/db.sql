-- Database: blog
-- Table structure for table `users`
-- Table structure for table `posts`
-- NeverLAN CTF <info@neverlanctf.com>
-- Author : Zane Durkin

-- Use the existing blog database
USE `blog`;

DROP TABLE IF EXISTS `posts`;
CREATE TABLE `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `content` text,
  `permissions` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

LOCK TABLES `posts` WRITE;
INSERT INTO `posts` VALUES (1,'The Key, Oh my, The Key','<p>I know this post is only available for admins, and since I am the only admin on the blog, I decided to start keeping my passwords on here for quick access.<br>Everyone says that it isin\'t a good idea, but I don\'t care, nobody reads this blog anyway...<br></p><p>FLAG_PLACEHOLDER</p>','ADMIN'),(2,'The First Entry','<p> This is my first time writing a blog for my very own, custom made, website!!!!</p><p>I even made my own password reset and login pages. Not to mention that I can set posts to only show for users with special permissions!</p>','OPEN'),(3,'Yet another log entry that you probably won\'t read','<p>so... it turns out not a whole lot of people actually visit my blog... maybe I should host it on a public server.</p>','OPEN');
UNLOCK TABLES;


DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `permissions` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `sq1` varchar(255) DEFAULT NULL,
  `sa1` varchar(255) DEFAULT NULL,
  `sq2` varchar(255) DEFAULT NULL,
  `sa2` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

LOCK TABLES `users` WRITE;
INSERT INTO `users` VALUES (1,'admin','ADMIN','blog_password','What is the difference between a GET request and a POST request and why does it matter to me specifically?','Well clearly a GET request is used to retrieve data from a server, while a POST request is used to send data to a server.','If a wood chuck could chuck wood as efficiently as they claim, how much wood would a wood chuck chuck if Chuck in fact didnt chuck any wood, but could and still would chuck wood if Chuck were a wood chuck?','I would say 42? Perchance.');
UNLOCK TABLES;
