-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 25 mars 2026 à 09:55
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_projets`
--

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `members`
--

CREATE TABLE `members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'membre',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `members`
--

INSERT INTO `members` (`id`, `project_id`, `user_id`, `type`, `created_at`, `updated_at`) VALUES
(65, 40, 8, 'owner', '2025-12-23 12:35:02', '2025-12-23 12:35:02'),
(66, 41, 8, 'owner', '2025-12-24 06:17:26', '2025-12-24 06:17:26');

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_11_25_145654_add_role_to_users_table', 2),
(6, '2025_11_26_082334_create_projects_table', 3),
(7, '2025_11_26_082456_create_members_table', 3),
(8, '2025_11_26_082539_create_tasks_table', 3),
(9, '2025_11_26_082625_create_notifications_table', 3),
(10, '2025_12_02_075322_make_user_id_nullable_on_notifications_table', 4),
(11, '2025_12_08_105711_add_section_to_tasks_table', 5),
(12, '2025_12_18_081608_add_etat_to_projects_table', 6),
(13, '2025_12_21_082146_add_en_retard_to_tasks_statut', 7);

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `message` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `type`, `read_at`, `created_at`, `updated_at`) VALUES
(913, 8, 'Nouvelle tâche \'hjjhj\' créée dans le projet \'E-commerce\'.', 'task', '2026-03-23 08:24:40', '2026-03-10 12:28:36', '2026-03-23 08:24:40'),
(914, 9, 'Nouvelle tâche \'hjjhj\' créée dans le projet \'E-commerce\'.', 'task', '2026-03-23 08:24:36', '2026-03-10 12:28:41', '2026-03-23 08:24:36'),
(915, 10, 'Nouvelle tâche \'hjjhj\' créée dans le projet \'E-commerce\'.', 'task', '2026-03-23 08:24:27', '2026-03-10 12:28:45', '2026-03-23 08:24:27'),
(916, 8, 'Nouvelle tâche \'dd\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 11:45:24', '2026-03-24 11:40:10', '2026-03-24 11:45:24'),
(917, 9, 'Nouvelle tâche \'dd\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 11:45:36', '2026-03-24 11:40:10', '2026-03-24 11:45:36'),
(918, 10, 'Nouvelle tâche \'dd\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 11:45:40', '2026-03-24 11:40:10', '2026-03-24 11:45:40'),
(919, 9, 'La tâche \'dd\' a été supprimée par l\'admin.', 'task_deleted', '2026-03-24 12:52:58', '2026-03-24 11:50:18', '2026-03-24 12:52:58'),
(920, 8, 'Nouvelle tâche \'tache1\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 11:56:40', '2026-03-24 11:55:30', '2026-03-24 11:56:40'),
(921, 9, 'Nouvelle tâche \'tache1\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 12:52:53', '2026-03-24 11:55:30', '2026-03-24 12:52:53'),
(922, 10, 'Nouvelle tâche \'tache1\' créée dans le projet \'Marketing\'.', 'task', NULL, '2026-03-24 11:55:30', '2026-03-24 11:55:30'),
(923, 8, 'Nouvelle tâche \'TACHE\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 11:56:28', '2026-03-24 11:55:33', '2026-03-24 11:56:28'),
(924, 9, 'Nouvelle tâche \'TACHE\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 11:56:32', '2026-03-24 11:55:33', '2026-03-24 11:56:32'),
(925, 10, 'Nouvelle tâche \'TACHE\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 11:56:36', '2026-03-24 11:55:33', '2026-03-24 11:56:36'),
(926, 9, 'La tâche \'tache1\' a été supprimée par l\'admin.', 'task_deleted', '2026-03-24 12:52:47', '2026-03-24 11:57:08', '2026-03-24 12:52:47'),
(927, 10, 'La tâche \'TACHE\' a été supprimée par l\'admin.', 'task_deleted', NULL, '2026-03-24 11:57:17', '2026-03-24 11:57:17'),
(928, 8, 'Nouvelle tâche \'jjyh\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 13:55:52', '2026-03-24 12:07:50', '2026-03-24 13:55:52'),
(929, 9, 'Nouvelle tâche \'jjyh\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 12:52:42', '2026-03-24 12:07:50', '2026-03-24 12:52:42'),
(930, 10, 'Nouvelle tâche \'jjyh\' créée dans le projet \'Marketing\'.', 'task', NULL, '2026-03-24 12:07:50', '2026-03-24 12:07:50'),
(931, 9, 'La tâche \'jjyh\' a été supprimée par l\'admin.', 'task_deleted', '2026-03-24 12:52:35', '2026-03-24 12:09:45', '2026-03-24 12:52:35'),
(932, 9, 'La tâche \'jjyh\' a été supprimée par l\'admin.', 'task_deleted', '2026-03-24 12:52:30', '2026-03-24 12:10:05', '2026-03-24 12:52:30'),
(933, 8, 'Nouvelle tâche \'tache\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 13:55:41', '2026-03-24 12:14:19', '2026-03-24 13:55:41'),
(934, 9, 'Nouvelle tâche \'tache\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 12:52:27', '2026-03-24 12:14:19', '2026-03-24 12:52:27'),
(935, 10, 'Nouvelle tâche \'tache\' créée dans le projet \'Marketing\'.', 'task', NULL, '2026-03-24 12:14:19', '2026-03-24 12:14:19'),
(936, 9, 'La tâche \'tache\' a été supprimée par l\'admin.', 'task_deleted', '2026-03-24 12:52:23', '2026-03-24 12:14:54', '2026-03-24 12:52:23'),
(937, 8, 'Nouvelle tâche \'tache\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 13:54:45', '2026-03-24 12:16:12', '2026-03-24 13:54:45'),
(938, 9, 'Nouvelle tâche \'tache\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 12:52:19', '2026-03-24 12:16:12', '2026-03-24 12:52:19'),
(939, 10, 'Nouvelle tâche \'tache\' créée dans le projet \'Marketing\'.', 'task', NULL, '2026-03-24 12:16:12', '2026-03-24 12:16:12'),
(940, 9, 'La tâche \'tache\' a été modifiée.', 'task', '2026-03-24 12:52:15', '2026-03-24 12:16:39', '2026-03-24 12:52:15'),
(941, 9, 'La tâche \'tache\' a été modifiée.', 'task', '2026-03-24 12:52:11', '2026-03-24 12:18:58', '2026-03-24 12:52:11'),
(942, 9, 'La tâche \'tache\' a été supprimée par l\'admin.', 'task_deleted', '2026-03-24 12:52:07', '2026-03-24 12:23:35', '2026-03-24 12:52:07'),
(943, 8, 'Nouvelle tâche \'kjuiu\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 13:55:34', '2026-03-24 12:24:16', '2026-03-24 13:55:34'),
(944, 9, 'Nouvelle tâche \'kjuiu\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 12:52:03', '2026-03-24 12:24:16', '2026-03-24 12:52:03'),
(945, 10, 'Nouvelle tâche \'kjuiu\' créée dans le projet \'Marketing\'.', 'task', NULL, '2026-03-24 12:24:16', '2026-03-24 12:24:16'),
(946, 8, 'Nouvelle tâche \'gyu\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 13:55:32', '2026-03-24 12:24:20', '2026-03-24 13:55:32'),
(947, 9, 'Nouvelle tâche \'gyu\' créée dans le projet \'Marketing\'.', 'task', '2026-03-24 12:49:50', '2026-03-24 12:24:20', '2026-03-24 12:49:50'),
(948, 10, 'Nouvelle tâche \'gyu\' créée dans le projet \'Marketing\'.', 'task', NULL, '2026-03-24 12:24:20', '2026-03-24 12:24:20'),
(949, 9, 'La tâche \'gyt\' est en retard (échéance dépassée).', 'task_retard', '2026-03-24 12:53:30', '2026-03-24 12:53:07', '2026-03-24 12:53:30'),
(950, 9, 'La tâche \'hjjhj\' est en retard (échéance dépassée).', 'task_retard', '2026-03-24 12:53:34', '2026-03-24 12:53:07', '2026-03-24 12:53:34'),
(951, 8, 'User1 a modifié la tâche \'kjuiu\' → nouveau statut : terminee', 'tache', '2026-03-24 13:54:39', '2026-03-24 12:53:51', '2026-03-24 13:54:39'),
(952, 8, 'Nouvelle tâche créée : \'KLK\' par User1', 'tache', '2026-03-24 13:55:27', '2026-03-24 12:54:38', '2026-03-24 13:55:27'),
(953, 8, 'User1 a signalé un problème sur la tâche « KLK » : JKKJ', 'tache', '2026-03-24 13:54:32', '2026-03-24 12:55:29', '2026-03-24 13:54:32'),
(954, 8, 'Nouvelle tâche \'hgh\' créée dans le projet \'Marketing\' par User1', 'tache', '2026-03-24 13:54:28', '2026-03-24 13:00:32', '2026-03-24 13:54:28'),
(955, 8, 'User1 a modifié la tâche \'hgh\' → nouveau statut : terminee créée dans le projet \'Marketing\'', 'tache', '2026-03-24 13:54:22', '2026-03-24 13:05:45', '2026-03-24 13:54:22'),
(956, 8, 'User1 a signalé un problème sur la tâche « hgh » dans le projet \'Marketing\' : kjliiii', 'tache', '2026-03-24 13:54:18', '2026-03-24 13:11:03', '2026-03-24 13:54:18');

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('admin@gmail.com', '$2y$12$5acObv9QJldjKQ8JtaHy6uITgyqEsvOdL/7uHlbuofiJ4eEpJ66G.', '2026-03-09 09:07:13');

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `priorite` enum('faible','moyenne','elevee') NOT NULL DEFAULT 'moyenne',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `etat` enum('en_cours','termine','en_retard') NOT NULL DEFAULT 'en_cours'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `projects`
--

INSERT INTO `projects` (`id`, `titre`, `description`, `date_debut`, `date_fin`, `priorite`, `created_by`, `created_at`, `updated_at`, `etat`) VALUES
(40, 'E-commerce', 'zae', '2025-12-01', '2026-01-01', 'faible', 8, '2025-12-23 12:35:02', '2025-12-24 07:11:08', 'en_retard'),
(41, 'Marketing', 'fdg', '2025-12-24', '2026-01-03', 'faible', 8, '2025-12-24 06:17:26', '2026-03-10 11:46:27', 'en_cours');

-- --------------------------------------------------------

--
-- Structure de la table `tasks`
--

CREATE TABLE `tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `statut` enum('a_faire','en_cours','en_attente','terminee','annulee','en_retard') NOT NULL DEFAULT 'a_faire',
  `priorite` enum('faible','moyenne','elevee') NOT NULL DEFAULT 'moyenne',
  `section` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `tasks`
--

INSERT INTO `tasks` (`id`, `project_id`, `assigned_to`, `titre`, `description`, `date_debut`, `date_fin`, `statut`, `priorite`, `section`, `created_at`, `updated_at`) VALUES
(456, 40, 9, 'logo', NULL, NULL, '2025-12-24', 'en_retard', 'moyenne', 'Backend', '2025-12-23 12:36:27', '2025-12-24 07:11:08'),
(457, 40, 10, 'dd', NULL, NULL, '2025-12-31', 'terminee', 'moyenne', 'Frontend', '2025-12-23 12:36:45', '2025-12-25 09:43:34'),
(466, 40, 9, 'hjjhj', NULL, NULL, '2026-03-13', 'en_retard', 'moyenne', 'Backend', '2026-03-10 12:28:36', '2026-03-24 12:53:07'),
(467, 40, 9, 'gyt', NULL, NULL, '2026-03-20', 'en_retard', 'moyenne', 'Backend', '2026-03-10 12:40:01', '2026-03-24 12:53:07'),
(474, 41, 9, 'kjuiu', NULL, NULL, '2026-03-27', 'terminee', 'moyenne', 'hkui', '2026-03-24 12:24:16', '2026-03-24 12:53:51'),
(475, 41, 10, 'gyu', NULL, NULL, '2026-03-27', 'en_attente', 'moyenne', 'hkui', '2026-03-24 12:24:20', '2026-03-24 12:24:20'),
(476, 41, 9, 'KLK', NULL, NULL, NULL, 'a_faire', 'moyenne', 'hkui', '2026-03-24 12:54:38', '2026-03-24 12:54:38'),
(477, 41, 9, 'hgh', NULL, NULL, NULL, 'terminee', 'moyenne', 'hkui', '2026-03-24 13:00:32', '2026-03-24 13:05:45');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(8, 'Admin', 'admin@gmail.com', NULL, '$2y$12$lDeu.oMaZro3DOwPHFqpcurX7xdiCDlKv0VHo2U60tFNFcuHd5Ydu', NULL, '2025-11-30 09:08:12', '2025-11-30 09:08:12', 'admin'),
(9, 'User1', 'user@gmail.com', NULL, '$2y$12$K6WT/MEf755thHNrr6Y1OOZ6b85tZfU1VGqLxJGfbNAnXkOPf8ueK', NULL, '2025-11-30 09:08:42', '2025-11-30 09:08:42', 'user'),
(10, 'User2', 'user2@gmail.com', NULL, '$2y$12$VLllwOsAyWHbi5q6kpnaI.blLYtAJmaybuW0MAdvtQ8UM.D5xQALu', NULL, '2025-11-30 09:48:55', '2025-11-30 09:48:55', 'user');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `members_project_id_foreign` (`project_id`),
  ADD KEY `members_user_id_foreign` (`user_id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Index pour la table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `projects_created_by_foreign` (`created_by`);

--
-- Index pour la table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tasks_project_id_foreign` (`project_id`),
  ADD KEY `tasks_assigned_to_foreign` (`assigned_to`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `members`
--
ALTER TABLE `members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=957;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT pour la table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=478;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `members_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tasks_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
