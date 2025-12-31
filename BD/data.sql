-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3307
-- Généré le : mer. 19 nov. 2025 à 20:16
-- Version du serveur : 11.5.2-MariaDB
-- Version de PHP : 8.3.14
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `proj_mgt`
--

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `name`, `color`) VALUES
(1, 'Front-end', '#7C7CFF'),
(2, 'Back-end', '#00FF00'),
(3, 'CSS', '#FF8800'),
(4, 'Base de données', '#00FFFF'),
(5, 'Amélioration', '#9900FF');

--
-- Déchargement des données de la table `collaborators`
--

INSERT INTO `collaborators` (`id`, `firstName`, `lastName`, `email`) VALUES
(1, 'Aude', 'Vézina', 'a.vezina@cstj.qc.ca'),
(2, 'William', 'Bousquet', 'w.bousquet@cstj.qc.ca'),
(3, 'Benedict', 'Lachapelle', 'b.lachapelle@cstj.qc.ca'),
(4, 'Emma', 'Brière', 'e.briere@cstj.qc.ca'),
(5, 'Jeffrey', 'Plouffe', 'j.plouffe@cstj.qc.ca'),
(6, 'Jonathan', 'Lacroix', 'j.lacroix@cstj.qc.ca'),
(7, 'Katleen', 'Courchesne', 'k.courchesne@cstj.qc.ca'),
(8, 'Maxime', 'Raymond', 'm.raymond@cstj.qc.ca'),
(9, 'Clémentine', 'Henry', 'c.henry@cstj.qc.ca'),
(10, 'Romain', 'Beausoleil', 'r.beausoleil@cstj.qc.ca'),
(11, 'Anne', 'Roussel', 'a.roussel@cstj.qc.ca'),
(12, 'Paul', 'Toupin', 'p.toupin@cstj.qc.ca'),
(13, 'Amanda', 'Leboeuf', 'a.leboeuf@cstj.qc.ca'),
(14, 'Lyne', 'Ferland', 'l.ferland@cstj.qc.ca');

--
-- Déchargement des données de la table `projects`
--

INSERT INTO `projects` (`id`, `name`, `description`) VALUES
(1, 'Swift', 'Application de gestion de flotte de véhicules.'),
(2, 'Eclipse', 'Système de ticketing et support client.'),
(3, 'Vega Chat', 'Application de messagerie temps réel sécurisée.'),
(4, 'Lyra', 'Plateforme e-learning interactive.');

--
-- Déchargement des données de la table `project_collaborators`
--

INSERT INTO `project_collaborators` (`projectId`, `collaboratorId`) VALUES
(1, 3),
(1, 8),
(1, 10),
(1, 12),
(2, 1),
(2, 2),
(2, 9),
(3, 1),
(3, 4),
(3, 7),
(3, 12),
(3, 13),
(4, 5),
(4, 6),
(4, 11),
(4, 14);

--
-- Déchargement des données de la table `states`
--

INSERT INTO `states` (`id`, `name`) VALUES
(1, 'À faire'),
(2, 'En cours'),
(3, 'En révision'),
(4, 'Terminée');

--
-- Déchargement des données de la table `tasks`
--

INSERT INTO `tasks` (`id`, `projectId`, `title`, `description`, `categoryId`, `effort`, `collaboratorId`, `stateId`) VALUES
(1, 1, 'Table Véhicules', 'Créer la table avec les champs immatriculation, modèle, statut et affectation.', 4, 2, 8, 4),
(2, 1, 'Table Trajets', 'Créer la table avec les champs véhicule, conducteur, date, distance et statut.', 4, 2, 8, 1),
(3, 1, 'API CRUD véhicules', 'Endpoints pour créer, lire, mettre à jour et supprimer les véhicules.', 2, 3, 3, 3),
(4, 1, 'API CRUD trajets', 'Endpoints pour créer, lire, modifier et supprimer les trajets.', 2, 5, 3, 2),
(5, 1, 'Liste véhicules', 'Tableau affichant tous les véhicules avec filtre et tri.', 1, 8, 10, 2),
(6, 1, 'Liste trajets', 'Tableau listant tous les trajets par date ou véhicule.', 1, 3, 10, 1),
(7, 1, 'Création véhicule', 'Formulaire de saisie des informations du véhicule avec validation.', 1, 5, 12, 3),
(8, 1, 'Création trajet', 'Formulaire pour associer un trajet à véhicule et conducteur avec date/heure.', 1, 3, 10, 2),
(9, 1, 'Gestion erreurs API', 'Affichers des messages clairs aux utilisateurs pour erreurs backend.', 5, 2, 12, 1),
(10, 1, 'Thème clair/sombre', 'Toggle UI selon préférence utilisateur.', 3, 3, 12, 1),
(11, 2, 'Table Tickets', 'Créer la table avec les champs titre, description, catégorie, statut, priorité et assigné.', 4, 3, 1, 4),
(12, 2, 'Table Utilisateurs', 'Créer la table avec les champs username, nom, prénom, département, téléphone et bureau.', 4, 2, 1, 4),
(13, 2, 'Routing', 'Navigation entre liste, création et détails ticket.', 1, 3, 9, 4),
(14, 2, 'Notification email', 'Envoyer un courriel lors  de la création ou la mise à jour ticket.', 2, 5, 2, 3),
(15, 2, 'Sauvegarde automatique', 'Enregistrer automatiquement les modifications faites par un utilisateur. Enlever le bouton de sauvegarde', 5, 5, 2, 2),
(16, 2, 'Filtrage et recherche', 'Rechercher les tickets par titre, statut, priorité ou assigné.', 1, 3, 9, 3),
(17, 2, 'Validation', 'Vérifier tous les champs obligatoires et le format des dates.', 5, 2, 9, 2),
(18, 2, 'Aide en ligne', 'Documentation descriptive des fonctionnalités accessible aux utilisateurs.', 1, 8, 2, 2),
(19, 2, 'Visuliser les catégories', 'Identifier les tickets par une couleur différente selon la catégorie.', 3, 1, 2, 4),
(20, 3, 'Table Utilisateurs', 'Créer la table avec les champs nom, email, mot de passe et avatar.', 4, 3, 1, 2),
(21, 3, 'Table Conversations', 'Créer la table avec les champs date création et statut.', 4, 2, 1, 2),
(22, 3, 'Table Participants', 'Créer la table pour associer les utilisateurs et les conversations.', 4, 2, 12, 1),
(23, 3, 'Table Messages', 'Créer la table avec les champs conversation, auteur, contenu et timestamp.', 4, 3, 12, 1),
(24, 3, 'API utilisateurs', 'Endpoints pour lire, ajouter et modififier les utilisateurs.', 2, 3, 1, 2),
(25, 3, 'API conversations', 'Endpoints pour gérer les conversations et les participants.', 2, 5, 13, 2),
(26, 3, 'API messages', 'Endpoints pour envoyer et recevoir messages.', 2, 3, 7, 1),
(27, 3, 'Liste conversations', 'Afficher toutes les conversations avec liste de participants.', 1, 3, 4, 2),
(28, 3, 'Fenêtre de chat', 'Afficher messages et champ pour envoyer un nouveau message.', 1, 8, 4, 2),
(29, 3, 'Création conversation', 'Créer nouvelle conversation avec sélection des participants.', 1, 5, 13, 1),
(30, 3, 'Statut participants', 'Indiquer si les participants sont en ligne, absents et déconnectés.', 3, 2, 4, 1),
(31, 3, 'Authentification', 'JWT pour login/logout et sécuriser endpoints.', 2, 5, 7, 3),
(32, 3, 'Notifications', 'Afficher pop-up pour nouveaux messages.', 5, 5, 7, 1),
(33, 3, 'Web socket', 'Établir une connexion websocket avec le serveur.', 1, 3, 13, 2),
(34, 3, 'Temps réel', 'Envoyer les messages aux utilisateurs connectés.', 2, 8, 13, 2),
(35, 4, 'Table Cours', 'Créer la table avec les champs titre, description, catégorie et date de publication.', 4, 3, 5, 4),
(36, 4, 'Table Leçon', 'Créer la table avec les champs cours, titre, contenu et durée.', 4, 2, 14, 2),
(37, 4, 'Table Utilisateur', 'Créer la table avec les champs nom, email, rôle et inscription.', 4, 3, 11, 4),
(38, 4, 'API cours', 'Endpoints pour gérer les cours.', 2, 5, 6, 3),
(39, 4, 'API leçons', 'Endpoints pour gérer les leçons associées aux cours.', 2, 8, 5, 1),
(40, 4, 'API utilisateurs', 'Endpoints pour gérer les utilisateurs et les rôles.', 2, 3, 6, 3),
(41, 4, 'Création de compte', 'Formulaire pour permettre aux nouveaux utilisateurs de se créer un compte.', 1, 3, 14, 4),
(42, 4, 'Oublie mot de passe', 'Ajouter un lien vers une page de réinitialisation du mot de passe.', 5, 5, 6, 1),
(43, 4, 'Liste cours', 'Tableau affichant tous les cours disponibles.', 1, 2, 11, 2),
(44, 4, 'Page cours', 'Afficher les détails du cours avec leçons et progression.', 1, 2, 11, 2),
(45, 4, 'Création de cours', 'Formulaire pour ajouter un cours, disponible seulement aux administrateurs.', 1, 3, 14, 1),
(46, 4, 'Création de leçon', 'Formulaire pour ajouter une leçon à un cours, disponible seulement aux enseignants du cours.', 1, 5, 5, 1);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
