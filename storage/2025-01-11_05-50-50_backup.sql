CREATE TABLE `academic_degrees` (
  `id` char(36) NOT NULL,
  `field_of_study_id` varchar(255) DEFAULT NULL,
  `date_of_offering` varchar(255) DEFAULT NULL,
  `degree` varchar(255) NOT NULL,
  `abbrevs` varchar(255) NOT NULL,
  `program` varchar(255) NOT NULL,
  `level_of_accreditation` varchar(255) DEFAULT NULL,
  `program_chair` char(36) DEFAULT NULL,
  `curriculum_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `academic_degrees_program_chair_index` (`program_chair`),
  KEY `academic_degrees_field_of_study_id_foreign` (`field_of_study_id`),
  CONSTRAINT `academic_degrees_field_of_study_id_foreign` FOREIGN KEY (`field_of_study_id`) REFERENCES `field_of_studies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `academic_degrees_program_chair_foreign` FOREIGN KEY (`program_chair`) REFERENCES `faculties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `academic_degrees` (`id`, `field_of_study_id`, `date_of_offering`, `degree`, `abbrevs`, `program`, `level_of_accreditation`, `program_chair`, `curriculum_file`, `created_at`, `updated_at`) VALUES ('0c3e28d8-823c-4430-8e10-45dfc225dc93', '8919b1b5-fa55-40b8-a17b-e69935b7c836', '2022-06-12', 'masters_degree', 'MSCS', 'Master of Science in Computer Science', 'level_1', 'de603d06-3e04-49bc-88ae-40359a5e5e1c', '1736545253-1736537875-1733752548-PROSPECTUS_Business-Management-Programs.docx', '2025-01-10 22:40:53', '2025-01-10 22:40:53');
INSERT INTO `academic_degrees` (`id`, `field_of_study_id`, `date_of_offering`, `degree`, `abbrevs`, `program`, `level_of_accreditation`, `program_chair`, `curriculum_file`, `created_at`, `updated_at`) VALUES ('6c41a344-bec2-41f2-8ce4-ca8484822853', '13345502-4c6e-4582-93c0-755f917565f4', '2020-06-01', 'masters_degree', 'MIT', 'Master in Information Technology', 'n/a', '77a8fe8b-cc33-4f5a-9a98-695dff72a109', '1736545315-1736537875-1733752548-PROSPECTUS_Business-Management-Programs.docx', '2025-01-10 22:41:55', '2025-01-10 22:41:55');


CREATE TABLE `audit_trails` (
  `id` char(36) NOT NULL,
  `user_id` char(36) NOT NULL,
  `action` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_trails_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('0850fd4f-ae13-4354-bba3-33b541d163e2', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Uploaded New Archive', '2025-01-10 23:00:19', '2025-01-10 23:00:19');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('0a6a2d9f-28ed-4998-808e-57da841b9e6e', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added New Academic Degree', '2025-01-10 20:37:55', '2025-01-10 20:37:55');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('0c7d61e2-c1ef-420b-a791-ce09459e4a3a', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 20:56:03', '2025-01-10 20:56:03');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('0e8a1b35-a644-4b01-be92-7e93a275e08c', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted archived data.', '2025-01-10 23:14:36', '2025-01-10 23:14:36');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('0ec6586b-501d-4b59-9af8-554a0c5ce02b', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:54:48', '2024-12-07 11:54:48');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('0fa13652-3118-4f32-b3f0-281b6181aef2', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 12:01:32', '2025-01-10 12:01:32');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('104592a8-81bd-441d-9fef-919dc1ff0fc0', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update Academic Degree', '2025-01-10 22:42:10', '2025-01-10 22:42:10');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('10cab323-baa9-4e42-a776-24eb63d3395c', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2025-01-10 22:12:11', '2025-01-10 22:12:11');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('114c5c21-5c76-4dce-bbe6-293498a0548d', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Updated faculty information.', '2025-01-10 20:24:38', '2025-01-10 20:24:38');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('13afeff2-bf27-4b50-bf8a-6aa03c997bd2', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2025-01-10 22:09:46', '2025-01-10 22:09:46');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('15533ebc-64de-43d5-9d5a-bbd786c07c07', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new user information.', '2025-01-10 22:13:44', '2025-01-10 22:13:44');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('1579eedc-4053-4f51-8110-2f6820b3e945', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete student data.', '2025-01-10 23:28:22', '2025-01-10 23:28:22');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('17ed447a-0bb6-473f-92eb-c57320ad72a5', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Add new student data.', '2025-01-10 22:48:08', '2025-01-10 22:48:08');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('1a7a419f-0cb0-4182-9aa7-9fb82e2d17ab', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2025-01-10 22:10:05', '2025-01-10 22:10:05');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('1ab97cb4-f944-43bb-9ab4-a4376af8ec05', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update archived data.', '2025-01-10 23:01:05', '2025-01-10 23:01:05');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('1ae3753b-0160-4d60-8d2c-b8af6b5b115d', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 20:56:44', '2025-01-10 20:56:44');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('1d8292a8-567c-4e74-9f09-e6a741307b25', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 22:55:21', '2025-01-10 22:55:21');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('1e5f5cb4-14dd-465c-a4a0-80c9c53bb4c2', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 22:54:46', '2025-01-10 22:54:46');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('22051c89-626d-4907-a0f8-e68259996eed', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update Academic Degree', '2025-01-10 21:15:39', '2025-01-10 21:15:39');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('2262f332-caa0-424c-93e7-087497fc1b10', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 22:45:04', '2025-01-10 22:45:04');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('242e70c6-1741-48e6-b5ed-bc2e65e2809b', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 11:19:51', '2025-01-10 11:19:51');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('27fbe438-2b84-4288-bca3-39d2e655f9c3', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2025-01-10 22:12:19', '2025-01-10 22:12:19');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('29911ea8-3e2c-4c50-8bbf-eb9d30097c50', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:06', '2024-12-07 11:55:06');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('2a84923f-2bf8-48d6-ac80-7c35d8cfb2e1', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2025-01-10 20:59:29', '2025-01-10 20:59:29');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('2f8e65ac-0f69-4bcf-998b-7ca56375fcbf', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:50', '2024-12-07 11:55:50');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('300492b3-871c-4b3a-a5d2-fbef37e11fea', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2024-12-07 07:38:56', '2024-12-07 07:38:56');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('33d5dd0a-a9cf-4d13-9afa-8d49dfba4e29', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Updated faculty information.', '2025-01-10 22:39:42', '2025-01-10 22:39:42');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('35601ec4-03f6-467b-a0a9-e90b5b50e6e8', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:54:51', '2024-12-07 11:54:51');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('36227aaa-f039-4551-863a-62964717f202', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete Academic Degree Data.', '2024-12-07 11:45:07', '2024-12-07 11:45:07');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('3720e102-d21d-40d8-9b6c-9e6e949b0b6b', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new user information.', '2025-01-10 22:11:36', '2025-01-10 22:11:36');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('39c6b345-3f3e-4f94-86c7-b808da8a186c', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Updated faculty information.', '2025-01-10 11:21:23', '2025-01-10 11:21:23');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('3b54c0fd-cff0-4367-8f40-3f714b025e98', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2025-01-10 22:09:39', '2025-01-10 22:09:39');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('43b64b7a-58c2-4b84-a4d2-82d454e734ed', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:34', '2024-12-07 11:55:34');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('43c089d3-3cd9-4e8f-b13c-20d5a482f109', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new faculty information.', '2024-11-10 12:10:47', '2024-11-10 12:10:47');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('43e967fa-1ca8-4929-b845-732f5468f846', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 12:05:21', '2024-12-07 12:05:21');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('4700bb42-a611-4c31-8a3a-2351c47664a4', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 12:14:16', '2024-12-07 12:14:16');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('4713859f-e6e4-4833-a5ac-969e45f52e83', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update Academic Degree', '2024-12-09 14:49:19', '2024-12-09 14:49:19');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('4961f2f9-c2be-4553-b5f0-9780f6b0599e', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete Academic Degree Data.', '2025-01-10 20:41:23', '2025-01-10 20:41:23');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('49b769b4-fa6e-4bd8-b7fa-a164a6d9980a', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added New Academic Degree', '2024-12-09 14:46:20', '2024-12-09 14:46:20');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('4abc16e2-ef9c-4652-b317-42617d3e2e77', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete Academic Degree Data.', '2024-12-07 11:45:10', '2024-12-07 11:45:10');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('4ad0ded0-8850-4989-972a-4c7e71d0d036', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:47', '2024-12-07 11:55:47');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('4c10873c-0439-4034-82cc-6e2aba5e29d1', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added New Academic Degree', '2024-12-09 14:55:48', '2024-12-09 14:55:48');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('4de614a6-f070-45f4-8ef3-7de2fc35640b', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update Academic Degree', '2025-01-10 21:15:20', '2025-01-10 21:15:20');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('4fb186e3-884d-43fb-9e69-ed48a61d0c57', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added New Academic Degree', '2024-12-07 07:26:02', '2024-12-07 07:26:02');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('5027ee29-ce1e-4241-9abc-f778f9698dcb', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Updated faculty information.', '2024-12-09 14:49:05', '2024-12-09 14:49:05');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('50c94ed1-6146-4f82-aea8-67b0e3147975', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2025-01-10 22:12:27', '2025-01-10 22:12:27');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('5144d9f0-8445-4d30-bbb7-4ab8c93d7d5a', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added New Academic Degree', '2025-01-10 20:40:36', '2025-01-10 20:40:36');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('562f528e-9065-4844-8cb7-1fe56ab69fa0', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 12:06:40', '2024-12-07 12:06:40');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('56601a7e-fa0e-446d-a207-9a900a25c25b', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Updated faculty information.', '2025-01-10 21:50:01', '2025-01-10 21:50:01');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('57ab5e70-4975-44a6-aaf8-23215210e183', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Add new student data.', '2025-01-10 23:36:57', '2025-01-10 23:36:57');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('5abd410b-fd6f-462c-bc77-c949a18f8035', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update archived data.', '2025-01-10 20:28:13', '2025-01-10 20:28:13');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('5dcf02f8-a0ae-4100-85b0-be739f6a91b8', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:20', '2024-12-07 11:55:20');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('5e6f8b44-5845-4498-b42f-7e52b3102ae1', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:54:54', '2024-12-07 11:54:54');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('5eb47ce8-e998-4ee5-98e4-3b0aef2c5da9', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Uploaded New Archive', '2025-01-10 23:06:52', '2025-01-10 23:06:52');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('601af33e-b85c-4d98-a0a2-44d9db7fa164', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Uploaded New Archive', '2025-01-10 20:30:51', '2025-01-10 20:30:51');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('635c72b1-39a3-44a6-b66d-4c122fcd8889', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:37', '2024-12-07 11:55:37');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('6370487a-1396-45ec-94bc-42ac2a9f0103', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Uploaded New Archive', '2025-01-10 11:02:43', '2025-01-10 11:02:43');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('65891912-0154-429b-ade0-24fc19116119', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 13:09:09', '2024-12-07 13:09:09');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('65d1f3bf-2e27-485c-9dc8-63b5a8db7978', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:52', '2024-12-07 11:55:52');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('67367afc-49c0-4060-a2b4-309a9f67ff5f', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:42', '2024-12-07 11:55:42');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('6bba3a25-bff0-4794-adda-b30e7480dbd9', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update archived data.', '2025-01-10 20:26:56', '2025-01-10 20:26:56');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('6ce3f857-68cb-45ab-bac5-15b34a5f5f7d', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 12:12:23', '2024-12-07 12:12:23');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('6dab39d0-c9c8-4bd9-997b-65d92034a85d', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 11:59:48', '2025-01-10 11:59:48');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('6fb67333-b1ba-4a2a-9194-a04a5e264950', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Uploaded New Archive', '2025-01-10 23:03:04', '2025-01-10 23:03:04');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('79f4918c-d268-4c5f-8a6c-8714876fb84b', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 07:23:18', '2024-12-07 07:23:18');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('7dff823b-0c67-468e-a31d-9dff33fd75ba', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2025-01-10 22:09:49', '2025-01-10 22:09:49');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('7e542aac-447d-4586-9c61-e0759a0b51d8', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2025-01-10 22:09:36', '2025-01-10 22:09:36');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('8287a569-ed64-4306-b71f-72a1396520f6', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete Academic Degree Data.', '2024-12-07 11:45:13', '2024-12-07 11:45:13');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('837db618-2591-44c5-8ed6-ae504ef4c19e', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Add new student data.', '2025-01-10 20:55:25', '2025-01-10 20:55:25');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('85fba5bf-c9d7-4262-90a3-7b9e2a3b0a66', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added New Academic Degree', '2025-01-10 20:53:34', '2025-01-10 20:53:34');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('88bf7cf1-252b-44de-9db3-76821b99be0d', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete Academic Degree Data.', '2024-12-07 11:45:19', '2024-12-07 11:45:19');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('8967d0d1-c710-44f7-b4cb-03a9d0641cb9', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:54:56', '2024-12-07 11:54:56');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('8b73239f-3d50-431f-999c-8b96f4ce63b6', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 11:56:55', '2025-01-10 11:56:55');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('8fd27d7a-b9fb-44ef-9a6f-d55f51222bce', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2025-01-10 22:09:57', '2025-01-10 22:09:57');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('90d70714-84de-4d95-ba9c-c40b14a4bc47', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete Academic Degree Data.', '2024-12-07 11:45:16', '2024-12-07 11:45:16');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('91330a29-3fc1-4da6-9673-0db48551a56e', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted faculty data.', '2025-01-10 21:43:04', '2025-01-10 21:43:04');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('91e9d402-f94c-4dcf-b07b-6ff8f8c29776', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 13:11:14', '2024-12-07 13:11:14');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('929b4752-a1ca-40cd-94c0-8b6a3c6d9463', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Upload Student Research File.', '2024-12-07 07:19:27', '2024-12-07 07:19:27');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('9769428a-4811-4c0d-84dc-ad42cbffa7f8', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2025-01-10 22:09:59', '2025-01-10 22:09:59');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('98baaa48-8a8d-49e6-b0b8-abb60a58e187', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 12:10:00', '2024-12-07 12:10:00');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('99e0fc81-bd96-4e0b-acb9-51f9736a5d23', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 11:20:02', '2025-01-10 11:20:02');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('9a2884bb-073e-46bb-ad04-4ac8f5cb8706', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete Academic Degree Data.', '2024-12-07 11:45:03', '2024-12-07 11:45:03');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('9eb9c0ce-b62f-4db3-800e-43267bf9f29c', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-09 08:55:12', '2024-12-09 08:55:12');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('a1e3aff4-e46d-4740-9670-bdb02a9fe8f8', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2025-01-10 21:04:19', '2025-01-10 21:04:19');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('a2239f20-781d-478b-a7cb-53f992541718', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Uploaded New Archive', '2025-01-10 20:27:50', '2025-01-10 20:27:50');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('a24c244b-2df5-499d-86d3-1effb8381de4', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Add new student data.', '2025-01-10 22:43:39', '2025-01-10 22:43:39');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('a584a325-24ec-4e3b-bd89-bd81f78356b3', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:27', '2024-12-07 11:55:27');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('a754c008-eae3-45e3-901e-2603e7159cca', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2025-01-10 21:01:11', '2025-01-10 21:01:11');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('a7850763-40c2-4991-84d7-4aedb5514a2c', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Updated user information.', '2024-12-07 07:37:59', '2024-12-07 07:37:59');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('a9541b8c-1712-41b9-b189-88e2f1d1eb05', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new faculty information.', '2024-12-07 07:31:25', '2024-12-07 07:31:25');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('aadcff28-4098-45c2-85a6-cdf11d853171', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted archived data.', '2025-01-10 23:02:04', '2025-01-10 23:02:04');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('ad7b1682-2577-4803-848c-27cb405913a3', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 22:49:34', '2025-01-10 22:49:34');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('b1507e91-a832-4e76-90b0-111c5e9e6754', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 12:02:13', '2025-01-10 12:02:13');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('b1a1700f-1e7f-4c88-9388-2a84e77f798f', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete Academic Degree Data.', '2025-01-10 20:38:46', '2025-01-10 20:38:46');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('b2bc6c01-e091-4e40-ab98-3badb02463a6', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Upload Student Research File.', '2024-11-10 12:14:05', '2024-11-10 12:14:05');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('b3b46201-1542-490d-990f-cd9c9a63d7ae', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 11:19:36', '2025-01-10 11:19:36');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('b478e745-3a23-46ab-9482-082d81661ad0', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Uploaded New Archive', '2025-01-10 22:57:52', '2025-01-10 22:57:52');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('b553e317-f1a8-40a4-b249-e46614c36ec1', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2025-01-10 22:12:14', '2025-01-10 22:12:14');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('b5a44782-7fef-4dc9-864c-02fbbada0801', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 12:09:32', '2024-12-07 12:09:32');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('bac42250-cbfd-4356-9a8c-a9226299e6fd', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 12:12:59', '2024-12-07 12:12:59');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('bd645db5-80b7-47d0-9c32-05bbe16f2746', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 12:15:41', '2024-12-07 12:15:41');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('bd7c2a0a-1807-4d53-8917-d06208eb06da', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new faculty information.', '2025-01-10 22:37:12', '2025-01-10 22:37:12');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('be98b2e9-c934-4f42-80f3-426c7e3002ce', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 12:18:30', '2024-12-07 12:18:30');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('beb58780-f9ba-437e-a81b-130e930936d1', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Add new student data.', '2024-12-07 07:16:57', '2024-12-07 07:16:57');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('bf649561-40a4-4ea4-bdc8-42ea0ce9a011', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Upload Student Research File.', '2024-12-07 07:19:08', '2024-12-07 07:19:08');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('c3dbe3bc-aad4-48bd-9bc6-a0df0db95430', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 11:54:47', '2025-01-10 11:54:47');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('c6f36fed-f213-489c-83e9-bc0f04135f4e', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-09 08:55:23', '2024-12-09 08:55:23');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('c9360f5b-ba9e-41b8-aaa8-dd3f1709bd16', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:54:59', '2024-12-07 11:54:59');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('c9efd778-b777-472c-a013-53dd60efb2ac', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Add new student data.', '2024-12-09 15:03:25', '2024-12-09 15:03:25');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('cbfb828e-9b36-4fbc-863a-3f700fdb354a', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 22:43:52', '2025-01-10 22:43:52');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('ccfcbc0e-954a-4ef1-af3a-69a157616db9', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Updated faculty information.', '2025-01-10 22:37:33', '2025-01-10 22:37:33');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('cd43d743-bf99-466c-b9a9-a9b57a990083', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:24', '2024-12-07 11:55:24');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('cedb6d5f-1c8f-4e92-9100-91c8fd2ff5c2', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added New Academic Degree', '2025-01-10 22:40:53', '2025-01-10 22:40:53');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('d37d49c6-e501-4871-9845-301690ceedce', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new faculty information.', '2025-01-10 22:39:30', '2025-01-10 22:39:30');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('d4450e86-ceb6-4ccc-ad5d-23f83129de49', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Updated faculty information.', '2025-01-10 11:21:36', '2025-01-10 11:21:36');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('d45a2e3d-37bf-4c12-9e75-e68c0a1583d6', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added New Academic Degree', '2025-01-10 22:41:55', '2025-01-10 22:41:55');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('d5ec8817-0a9a-4e8f-b4c4-23078d903c3e', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2025-01-10 21:05:11', '2025-01-10 21:05:11');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('d7f7ae8b-cfe5-48cc-b12b-6d4e4bb6a8aa', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new faculty information.', '2024-12-09 14:52:59', '2024-12-09 14:52:59');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('dd7abc11-adaf-4974-8f8e-01dfdc5aa5ed', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new faculty information.', '2024-12-09 14:47:58', '2024-12-09 14:47:58');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('ddd80861-e7ed-4dd9-8237-3150c183f4a8', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete faculty subject taught.', '2024-11-10 12:11:21', '2024-11-10 12:11:21');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('e50a7c92-f01c-4445-b04d-99aef8976124', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Updated faculty information.', '2025-01-10 11:21:03', '2025-01-10 11:21:03');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('e56c1e59-f310-4220-83e5-8e054cd1e529', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Uploaded New Archive', '2025-01-10 23:16:15', '2025-01-10 23:16:15');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('e629be00-7625-49b3-826c-65ddd5f11c57', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete Academic Degree Data.', '2025-01-10 21:13:17', '2025-01-10 21:13:17');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('e64c4b9b-6c9b-4581-99b3-4a5123a66714', '22663044-092c-4891-bca8-4f179ecaadc2', 'Delete student data.', '2024-11-10 15:35:31', '2024-11-10 15:35:31');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('e67d8963-e11a-4651-abb5-b2c511e0c86e', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 12:08:59', '2024-12-07 12:08:59');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('e9b5d932-a588-4feb-8503-550eb26a5183', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 23:37:23', '2025-01-10 23:37:23');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('e9c8466c-5cd9-4cdf-8b80-95dbe6750d71', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2025-01-10 22:11:51', '2025-01-10 22:11:51');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('e9e8a325-8620-4e39-a76d-4f6fc4d5f789', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new faculty information.', '2025-01-10 21:42:57', '2025-01-10 21:42:57');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('eafadd73-a993-4b32-bc55-8ce8e1f98790', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 12:19:07', '2024-12-07 12:19:07');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('eb0f9223-ca2e-45f6-98d6-74b642a79fc8', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:11', '2024-12-07 11:55:11');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('ebdc3e75-d9ed-4ad4-8ca4-585b3c15ad03', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:16', '2024-12-07 11:55:16');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('ecd0b744-1dd1-4e91-9e88-72f8535b3f24', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added New Academic Degree', '2025-01-10 21:14:37', '2025-01-10 21:14:37');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('eecc4244-18eb-4979-8641-6f4931639699', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 22:50:03', '2025-01-10 22:50:03');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('eed7e72a-9a19-4deb-8898-569c39e541fd', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 20:33:38', '2025-01-10 20:33:38');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('eef5b207-01a2-4c64-bd7b-27103491f141', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new faculty information.', '2025-01-10 21:49:25', '2025-01-10 21:49:25');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('ef90d92b-cbf2-42bd-933d-f1b25153551b', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:30', '2024-12-07 11:55:30');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('f00e721b-a272-4532-b48b-6f1f2fa9de30', '22663044-092c-4891-bca8-4f179ecaadc2', 'Updated user information.', '2024-11-10 15:36:29', '2024-11-10 15:36:29');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('f03c785a-929a-4f1e-b8e2-15603af8275c', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new department.', '2024-12-07 07:23:58', '2024-12-07 07:23:58');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('f053c1d8-b469-4bba-826a-f671fe5da2e9', 'a659d4ac-589f-4bc6-901b-4c2a1f2d43de', 'Sequi voluptatum et aliquid a qui autem. Et voluptatem est dolores quia est rerum. Nulla nesciunt deleniti ad et ducimus est sint.', '2024-11-10 12:09:31', '2024-11-10 12:09:31');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('f2696ac9-e617-4d04-a0f1-da6e96480761', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update Academic Degree', '2024-11-10 13:28:49', '2024-11-10 13:28:49');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('f747513b-0b5f-46a9-a954-2aab32d50a92', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 20:31:34', '2025-01-10 20:31:34');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('f74b046d-02e5-48bc-a4c9-90cf36804e6a', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new user information.', '2024-12-07 07:38:40', '2024-12-07 07:38:40');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('f9a60099-2569-4596-912c-e553a75b982f', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Added new user information.', '2024-11-10 15:34:26', '2024-11-10 15:34:26');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('f9fbd8fd-83c2-47b0-a915-c38087fe43e4', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Deleted user data.', '2025-01-10 22:12:05', '2025-01-10 22:12:05');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('fe2082bd-8ed1-4904-8529-a2f6a7ab8a78', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-07 11:55:03', '2024-12-07 11:55:03');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('fed78706-eb53-4b54-aa88-f65cbbcc57a2', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Update student information.', '2025-01-10 11:59:25', '2025-01-10 11:59:25');
INSERT INTO `audit_trails` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES ('fee6b0e2-a896-4c9a-bab8-fd187a9259bd', 'b023a713-5cf6-4b16-84cf-4bcefd698a79', 'Delete department data .', '2024-12-09 08:55:09', '2024-12-09 08:55:09');


CREATE TABLE `capstone_archives` (
  `id` char(36) NOT NULL DEFAULT '1ac14f95-38e4-4770-85f5-415b1709cb2f',
  `course_id` char(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `upload_path` varchar(255) NOT NULL,
  `school_start` int(11) NOT NULL,
  `school_end` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `capstone_archives_course_id_index` (`course_id`),
  CONSTRAINT `capstone_archives_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `capstone_members` (
  `id` char(36) NOT NULL DEFAULT '39b3c0fd-1cfd-4d8d-baf6-bb75cd8247dd',
  `archive_id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `capstone_members_archive_id_index` (`archive_id`),
  KEY `capstone_members_student_id_index` (`student_id`),
  CONSTRAINT `capstone_members_archive_id_foreign` FOREIGN KEY (`archive_id`) REFERENCES `capstone_archives` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `capstone_members_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `courses` (
  `id` char(36) NOT NULL DEFAULT 'acc7dd6c-f0ad-419c-90e7-9cef35403c76',
  `code` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `document_type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `courses` (`id`, `code`, `description`, `document_type`, `created_at`, `updated_at`) VALUES ('11b7eebd-a212-4255-8bc7-572984bb5246', 'BUSINESS', 'Business Management Program', 'thesis', '2024-12-07 12:05:21', '2024-12-07 12:05:21');
INSERT INTO `courses` (`id`, `code`, `description`, `document_type`, `created_at`, `updated_at`) VALUES ('425479c3-393d-4930-a3a9-40dabcf8b110', 'PSYCHOLOGY/MAGC', 'Psychology and MAGC Program', 'thesis', '2024-12-07 12:12:23', '2024-12-07 12:12:23');
INSERT INTO `courses` (`id`, `code`, `description`, `document_type`, `created_at`, `updated_at`) VALUES ('5e7b3a2d-882d-414c-ad0f-5b954071eb93', 'BUSINESS', 'Business', 'thesis', '2024-12-07 12:18:30', '2024-12-07 12:18:30');
INSERT INTO `courses` (`id`, `code`, `description`, `document_type`, `created_at`, `updated_at`) VALUES ('618e8a1d-21ae-401e-bf02-679e9855fb95', 'EDUCATION', 'Education Program', 'thesis', '2024-12-07 12:09:32', '2024-12-07 12:09:32');
INSERT INTO `courses` (`id`, `code`, `description`, `document_type`, `created_at`, `updated_at`) VALUES ('6ade558e-5d7d-47e2-954a-6b64ef35c14c', 'COMPUTER', 'Computer Studies Program', 'capstone', '2024-12-07 12:15:41', '2024-12-07 12:15:41');
INSERT INTO `courses` (`id`, `code`, `description`, `document_type`, `created_at`, `updated_at`) VALUES ('791d909b-b952-4284-954e-71c498b7a826', 'MSENGG', 'Master of Engineering', 'thesis', '2025-01-10 21:05:11', '2025-01-10 21:05:11');
INSERT INTO `courses` (`id`, `code`, `description`, `document_type`, `created_at`, `updated_at`) VALUES ('8f7a2a71-1ef1-4258-b166-8cfa53e931e0', 'DM/MPAG', 'Development Management and Master of Public Administration and Governance', 'thesis', '2024-12-07 12:08:59', '2024-12-07 12:08:59');
INSERT INTO `courses` (`id`, `code`, `description`, `document_type`, `created_at`, `updated_at`) VALUES ('afc909bd-da33-40b4-8518-b9fe54c36811', 'NURSING', 'Nursing Studies Program', 'thesis', '2024-12-07 12:10:00', '2024-12-07 12:10:00');
INSERT INTO `courses` (`id`, `code`, `description`, `document_type`, `created_at`, `updated_at`) VALUES ('bff82447-ed54-4a93-bdfb-4d0c6caa04cd', 'SOCIAL WORK', 'Social Work Program', 'thesis', '2024-12-07 12:12:59', '2024-12-07 12:12:59');
INSERT INTO `courses` (`id`, `code`, `description`, `document_type`, `created_at`, `updated_at`) VALUES ('f2472ca6-0197-4d09-9576-212ab7d74d95', 'Computer', 'Computer Studies Program', 'capstone', '2024-12-07 12:06:40', '2024-12-07 12:06:40');


CREATE TABLE `department_coordinators` (
  `id` char(36) NOT NULL DEFAULT '0d94bcdf-80ac-46e5-b247-83a9228684b0',
  `user_id` char(36) DEFAULT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `course_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `department_coordinators_course_id_foreign` (`course_id`),
  KEY `department_coordinators_user_id_index` (`user_id`),
  CONSTRAINT `department_coordinators_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `department_coordinators_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `document_archives` (
  `id` char(36) NOT NULL DEFAULT '2b23e39c-d90b-4998-b773-c8ab8960fddd',
  `user_id` char(36) DEFAULT NULL,
  `doc_name` varchar(255) NOT NULL,
  `doc_description` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_archives_user_id_index` (`user_id`),
  CONSTRAINT `document_archives_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `document_archives` (`id`, `user_id`, `doc_name`, `doc_description`, `file_name`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES ('26984e03-e8bf-4577-bbf6-76e0a1a9974c', '29cb3aa4-8c0e-4732-bbcf-7ce9fc7194be', 'ANTENOR -LOA', 'Leave of absence of Mariano Antenor', '7c938e6ef9138e8aceed729e27b128ab.pdf', 'leave_of_absence_application', '2025-01-10 23:01:05', '2025-01-10 23:02:04', '2025-01-10 23:02:04');
INSERT INTO `document_archives` (`id`, `user_id`, `doc_name`, `doc_description`, `file_name`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES ('35442ce6-57a5-4708-888e-fa585698ac36', '29cb3aa4-8c0e-4732-bbcf-7ce9fc7194be', 'ANTENOR - LOA', 'Leave of absence of Mariano Antenor Jr', '8801149e43bac57aa363220f2440906c.pdf', 'leave_of_absence_application', '2025-01-10 23:16:15', '2025-01-10 23:16:15', '');
INSERT INTO `document_archives` (`id`, `user_id`, `doc_name`, `doc_description`, `file_name`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES ('9ab5293a-2c72-46ed-a8ec-a7b605a074d9', '29cb3aa4-8c0e-4732-bbcf-7ce9fc7194be', 'ANTENOR - ENROLMENT FORM', 'Student Enrolment Form of Mariano Antenor', 'e1783e48e96afe734275eadcfbd6cb46.pdf', 'enrollment_form', '2025-01-10 22:57:52', '2025-01-10 22:57:52', '');
INSERT INTO `document_archives` (`id`, `user_id`, `doc_name`, `doc_description`, `file_name`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES ('d3521055-5c63-4c06-885f-be03272df832', '29cb3aa4-8c0e-4732-bbcf-7ce9fc7194be', 'ANTENOR - APPLICATION FOR TRANSFER', 'APPLICATION FORM FOR TRANSFER STUDENTS', '5b5d18afc1e864be16b6dbf846282375.pdf', 'transfer_student_form', '2025-01-10 23:03:04', '2025-01-10 23:03:04', '');
INSERT INTO `document_archives` (`id`, `user_id`, `doc_name`, `doc_description`, `file_name`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES ('ede6f5ae-e510-46a1-bf75-4934d062f3d7', '29cb3aa4-8c0e-4732-bbcf-7ce9fc7194be', 'ANTENOR - LEAVE OF ABSENCE', 'Application for Leave of absence of Mariano Antenor', '5bb3f8c18b48a180fc89b1c59a3bd17b.pdf', 'leave_of_absence_application', '2025-01-10 23:06:52', '2025-01-10 23:14:36', '2025-01-10 23:14:36');


CREATE TABLE `faculties` (
  `id` char(36) NOT NULL,
  `user_id` char(36) NOT NULL,
  `department_id` char(36) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `id_number` varchar(255) NOT NULL,
  `email_address` varchar(255) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `middlename` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `suffix` varchar(255) DEFAULT NULL,
  `date_of_birth` date NOT NULL,
  `gender` varchar(255) NOT NULL,
  `employment_date` date NOT NULL,
  `contact_number` varchar(255) NOT NULL,
  `civil_status` varchar(255) NOT NULL,
  `degree` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faculties_user_id_index` (`user_id`),
  KEY `faculties_department_id_index` (`department_id`),
  CONSTRAINT `faculties_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `faculties_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `faculties` (`id`, `user_id`, `department_id`, `image`, `id_number`, `email_address`, `firstname`, `middlename`, `lastname`, `suffix`, `date_of_birth`, `gender`, `employment_date`, `contact_number`, `civil_status`, `degree`, `created_at`, `updated_at`) VALUES ('77a8fe8b-cc33-4f5a-9a98-695dff72a109', '2b3a0ddd-b019-47b3-b928-dbc1d78a1496', '11b7eebd-a212-4255-8bc7-572984bb5246', '448508813_896611732483478_3641558490167596296_n.jpg', '987456', 'pomperada.jake@yahoo.com', 'JAKE', 'RODRIGUEZ', 'POMPERADA', '', '1978-10-25', 'male', '2022-06-01', '0917854521', 'married', 'PhD - TM', '2025-01-10 22:39:30', '2025-01-10 22:39:42');
INSERT INTO `faculties` (`id`, `user_id`, `department_id`, `image`, `id_number`, `email_address`, `firstname`, `middlename`, `lastname`, `suffix`, `date_of_birth`, `gender`, `employment_date`, `contact_number`, `civil_status`, `degree`, `created_at`, `updated_at`) VALUES ('de603d06-3e04-49bc-88ae-40359a5e5e1c', '710809f4-b96d-48b5-9e55-7d83ce7f8aeb', '11b7eebd-a212-4255-8bc7-572984bb5246', '236615705_4771666089514844_6870271996001825362_n.jpg', '123654', 'reymund.sabay@gmail.com', 'REYMUND', 'LOPEZ', 'SABAY', '', '1975-06-12', 'male', '2020-06-01', '0916252378', 'single', 'PhD - DM', '2025-01-10 22:37:12', '2025-01-10 22:37:33');


CREATE TABLE `faculty_assign_courses` (
  `id` char(36) NOT NULL,
  `faculty_id` char(36) NOT NULL,
  `academic_degree_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faculty_assign_courses_faculty_id_index` (`faculty_id`),
  KEY `faculty_assign_courses_academic_degree_id_index` (`academic_degree_id`),
  CONSTRAINT `faculty_assign_courses_academic_degree_id_foreign` FOREIGN KEY (`academic_degree_id`) REFERENCES `academic_degrees` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `faculty_assign_courses_faculty_id_foreign` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `faculty_assign_subjects` (
  `id` char(36) NOT NULL,
  `subject_id` char(36) NOT NULL,
  `faculty_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `faculty_assign_subjects_id_index` (`id`),
  KEY `faculty_assign_subjects_subject_id_index` (`subject_id`),
  KEY `faculty_assign_subjects_faculty_id_index` (`faculty_id`),
  CONSTRAINT `faculty_assign_subjects_faculty_id_foreign` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `faculty_assign_subjects_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `faculty_degrees` (
  `id` char(36) NOT NULL,
  `faculty_id` char(36) NOT NULL,
  `academic_degree_id` char(36) NOT NULL,
  `major` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `year_graduated` varchar(255) NOT NULL,
  `academic_honor` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faculty_degrees_faculty_id_index` (`faculty_id`),
  KEY `faculty_degrees_academic_degree_id_index` (`academic_degree_id`),
  CONSTRAINT `faculty_degrees_academic_degree_id_foreign` FOREIGN KEY (`academic_degree_id`) REFERENCES `academic_degrees` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `faculty_degrees_faculty_id_foreign` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `faculty_professional_membership` (
  `id` char(36) NOT NULL,
  `faculty_id` char(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `organizer` varchar(255) NOT NULL,
  `venue` varchar(255) NOT NULL,
  `year_start` varchar(255) NOT NULL,
  `year_end` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faculty_professional_membership_faculty_id_index` (`faculty_id`),
  CONSTRAINT `faculty_professional_membership_faculty_id_foreign` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `faculty_research` (
  `id` char(36) NOT NULL,
  `faculty_id` char(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `abstract` varchar(255) NOT NULL,
  `date_published` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faculty_research_faculty_id_index` (`faculty_id`),
  CONSTRAINT `faculty_research_faculty_id_foreign` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `faculty_research_presentations` (
  `id` char(36) NOT NULL,
  `faculty_research_publication_id` char(36) NOT NULL,
  `date` date NOT NULL,
  `venue` varchar(255) NOT NULL,
  `conference_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `frpi2_id` (`faculty_research_publication_id`),
  CONSTRAINT `frp2_id` FOREIGN KEY (`faculty_research_publication_id`) REFERENCES `faculty_research_publications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `faculty_research_publication_infos` (
  `id` char(36) NOT NULL,
  `faculty_research_publication_id` char(36) NOT NULL,
  `date` date NOT NULL,
  `journal` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `frp_id` (`faculty_research_publication_id`),
  CONSTRAINT `frp_id` FOREIGN KEY (`faculty_research_publication_id`) REFERENCES `faculty_research_publications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `faculty_research_publications` (
  `id` char(36) NOT NULL,
  `faculty_id` char(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `research_file` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faculty_research_publications_faculty_id_index` (`faculty_id`),
  CONSTRAINT `faculty_research_publications_faculty_id_foreign` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `faculty_training_seminars` (
  `id` char(36) NOT NULL,
  `faculty_id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `theme` varchar(255) NOT NULL,
  `organizer` varchar(255) NOT NULL,
  `venue` varchar(255) NOT NULL,
  `from` date NOT NULL,
  `to` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faculty_training_seminars_faculty_id_index` (`faculty_id`),
  CONSTRAINT `faculty_training_seminars_faculty_id_foreign` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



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



CREATE TABLE `field_of_studies` (
  `id` char(36) NOT NULL,
  `field` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `field_of_studies` (`id`, `field`, `created_at`, `updated_at`) VALUES ('0c3314d9-67b3-48e3-b554-3b897e620c16', 'CRIMINAL JUSTICE', '2024-11-10 12:09:31', '2024-12-08 18:25:42');
INSERT INTO `field_of_studies` (`id`, `field`, `created_at`, `updated_at`) VALUES ('13345502-4c6e-4582-93c0-755f917565f4', 'COMPUTER STUDIES', '2024-11-10 12:09:31', '2024-11-10 12:09:31');
INSERT INTO `field_of_studies` (`id`, `field`, `created_at`, `updated_at`) VALUES ('1f469e4c-45aa-4c41-8133-308dba6fc584', 'PSYCHOLOGY', '2024-11-10 12:09:31', '2024-11-10 12:09:31');
INSERT INTO `field_of_studies` (`id`, `field`, `created_at`, `updated_at`) VALUES ('3fbdcd93-c954-44b1-b069-cbddc9d2dff0', 'MASTERS OF ARTS IN NURSING', '2024-11-10 12:09:31', '2024-11-10 12:09:31');
INSERT INTO `field_of_studies` (`id`, `field`, `created_at`, `updated_at`) VALUES ('8579dfe7-f5b4-4190-9437-2b126bd67f99', 'ENGINEERING', '2025-01-10 21:12:17', '2025-01-10 21:12:17');
INSERT INTO `field_of_studies` (`id`, `field`, `created_at`, `updated_at`) VALUES ('8919b1b5-fa55-40b8-a17b-e69935b7c836', 'COMPUTER STUDIES', '2024-11-10 12:09:31', '2025-01-10 20:36:03');
INSERT INTO `field_of_studies` (`id`, `field`, `created_at`, `updated_at`) VALUES ('a3c99b04-abcc-424f-a2b0-2cb53ec5b872', 'SOCIAL WORK', '2024-11-10 12:09:31', '2024-11-10 12:09:31');
INSERT INTO `field_of_studies` (`id`, `field`, `created_at`, `updated_at`) VALUES ('b83217d3-61a6-438b-8270-d926e2387713', 'PUBLIC ADMINISTRATION AND GOVERNANCE', '2024-11-10 12:09:31', '2024-11-10 12:09:31');


CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('1', '2014_10_12_000000_create_users_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('2', '2014_10_12_100000_create_password_resets_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('3', '2019_08_19_000000_create_failed_jobs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('4', '2019_12_14_000001_create_personal_access_tokens_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('5', '2022_09_28_150300_create_courses_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('6', '2022_09_28_150432_create_department_coordinators_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('7', '2022_10_01_015807_create_academic_degrees_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('8', '2022_10_01_052231_create_students_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('9', '2022_10_03_144939_create_capstone_archives_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('10', '2022_10_08_065110_create_capstone_members_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('11', '2022_10_20_150845_create_user_info_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('12', '2022_11_13_095557_add_soft_deletes_to_capstone_archives_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('13', '2022_11_13_134606_add_document_type_to_courses_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('14', '2024_04_10_132704_create_document_archive_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('15', '2024_04_15_025050_create_faculties_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('16', '2024_04_15_025725_create_faculty_research_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('17', '2024_04_15_025748_create_faculty_degrees_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('18', '2024_04_29_122002_create_student_infos_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('19', '2024_05_05_072539_create_semester_admissions_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('20', '2024_08_17_130533_create_audit_trails_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('21', '2024_09_10_020217_faculty_professional_membership_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('22', '2024_09_11_060159_create_faculty_training_seminars_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('23', '2024_09_11_090622_create_student_academic_milestones_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('24', '2024_09_11_145836_add_image_to_faculties_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('25', '2024_09_16_053824_add_image_to_student_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('26', '2024_10_19_065453_create_student_research_publications_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('27', '2024_10_19_143103_create_student_research_publication_infos_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('28', '2024_10_19_161210_create_student_research_presentations_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('29', '2024_10_25_083901_create_field_of_studies_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('30', '2024_10_25_101108_add_some_columns_to_academic_degree_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('31', '2024_10_25_134606_add_level_of_accr_to_academic_degree_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('32', '2024_10_25_134606_add_program_type_to_academic_degree_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('33', '2024_11_01_025953_create_faculty_assign_courses_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('34', '2024_11_02_021644_create_faculty_research_publications_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('35', '2024_11_02_021652_create_faculty_research_publication_infos_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('36', '2024_11_02_021841_create_faculty_research_presentations_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('37', '2024_11_07_112230_create_subjects_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('38', '2024_11_10_035536_add_suffix_to_faculties_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('39', '2024_11_10_062602_create_faculty_assign_subjects_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('40', '2024_12_10_011431_add_suffix_to_students_table', '2');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('41', '2024_12_10_015817_add_academic_degree_to_faculties_table', '2');


CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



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



CREATE TABLE `semester_admissions` (
  `id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `academic_year_start` char(4) NOT NULL,
  `academic_year_end` char(4) NOT NULL,
  `semester` char(3) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `semester_admissions_student_id_index` (`student_id`),
  CONSTRAINT `semester_admissions_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `semester_admissions` (`id`, `student_id`, `academic_year_start`, `academic_year_end`, `semester`, `created_at`, `updated_at`) VALUES ('191dbfc9-9027-40e2-94ac-caeed4a35807', 'fab3d7ca-9a05-41e0-9d59-597d40928e94', '2030', '2031', '1st', '2025-01-10 23:36:57', '2025-01-10 23:37:23');
INSERT INTO `semester_admissions` (`id`, `student_id`, `academic_year_start`, `academic_year_end`, `semester`, `created_at`, `updated_at`) VALUES ('5a953fbe-695e-4886-9c0c-079fb538533d', '9bbf9aee-1387-4546-adfc-06f556c8dee8', '2030', '2031', '1st', '2025-01-10 22:43:39', '2025-01-10 22:55:21');


CREATE TABLE `student_academic_milestones` (
  `id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `research_title` varchar(255) NOT NULL,
  `comprehensive_exam_date` date DEFAULT NULL,
  `concept_date` date DEFAULT NULL,
  `proposal_date` date DEFAULT NULL,
  `final_defense_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `student_academic_milestones_student_id_index` (`student_id`),
  CONSTRAINT `student_academic_milestones_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `student_infos` (
  `id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `religion` varchar(255) NOT NULL,
  `home_address` varchar(255) NOT NULL,
  `fathers_name` varchar(255) NOT NULL,
  `mothers_name` varchar(255) NOT NULL,
  `mother_occupation` varchar(255) NOT NULL,
  `father_occupation` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `student_infos_student_id_index` (`student_id`),
  CONSTRAINT `student_infos_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `student_infos` (`id`, `student_id`, `religion`, `home_address`, `fathers_name`, `mothers_name`, `mother_occupation`, `father_occupation`, `created_at`, `updated_at`) VALUES ('c7270a2d-2350-480b-8e45-02157a182751', 'fab3d7ca-9a05-41e0-9d59-597d40928e94', 'Roman Catholic', 'Brgy. Banago , Bacolod City', 'Demetrio Bautista', 'Adelina Bautista', 'NA', 'Police Office', '2025-01-10 23:36:57', '2025-01-10 23:37:23');
INSERT INTO `student_infos` (`id`, `student_id`, `religion`, `home_address`, `fathers_name`, `mothers_name`, `mother_occupation`, `father_occupation`, `created_at`, `updated_at`) VALUES ('e1b8895a-3d99-493e-8704-e9ff86c8c756', '9bbf9aee-1387-4546-adfc-06f556c8dee8', 'Roman Catholic', 'BRGY. ZONE-4, TALISAY CITY, NEGROS OCCIDENTAL', 'Mariano A. Antenor, Sr.', 'Ninfa D. Antenor', 'Retired', 'Retired', '2025-01-10 22:43:39', '2025-01-10 22:55:21');


CREATE TABLE `student_research_presentations` (
  `id` char(36) NOT NULL,
  `student_research_publication_info_id` char(36) NOT NULL,
  `date` date NOT NULL,
  `venue` varchar(255) NOT NULL,
  `conference_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `srpi_id` (`student_research_publication_info_id`),
  CONSTRAINT `srpi_id` FOREIGN KEY (`student_research_publication_info_id`) REFERENCES `student_research_publication_infos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `student_research_publication_infos` (
  `id` char(36) NOT NULL,
  `student_research_publication_id` char(36) NOT NULL,
  `date` date NOT NULL,
  `journal` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `srp_id` (`student_research_publication_id`),
  CONSTRAINT `srp_id` FOREIGN KEY (`student_research_publication_id`) REFERENCES `student_research_publications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `student_research_publications` (
  `id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `research_file` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `student_research_publications_student_id_index` (`student_id`),
  CONSTRAINT `student_research_publications_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `students` (
  `id` char(36) NOT NULL DEFAULT 'b180a1eb-1fbf-442b-8561-25abf1c6d917',
  `user_id` char(36) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `student_number` varchar(255) NOT NULL,
  `civil_status` varchar(255) NOT NULL,
  `email_address` varchar(255) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `middlename` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `suffix` varchar(255) DEFAULT NULL,
  `gender` varchar(255) NOT NULL,
  `birthdate` date NOT NULL,
  `contact_number` varchar(255) NOT NULL,
  `academic_degree_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `students_user_id_index` (`user_id`),
  KEY `students_academic_degree_id_index` (`academic_degree_id`),
  CONSTRAINT `students_academic_degree_id_foreign` FOREIGN KEY (`academic_degree_id`) REFERENCES `academic_degrees` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `students` (`id`, `user_id`, `image`, `student_number`, `civil_status`, `email_address`, `firstname`, `middlename`, `lastname`, `suffix`, `gender`, `birthdate`, `contact_number`, `academic_degree_id`, `created_at`, `updated_at`) VALUES ('9bbf9aee-1387-4546-adfc-06f556c8dee8', '29cb3aa4-8c0e-4732-bbcf-7ce9fc7194be', '472629217_1118850183264874_7912971074357858233_n.png', '12365485', 'single', 'mar_antenor@yahoo.com', 'MARIANO', 'DALEN', 'ANTENOR', 'JR', 'male', '1976-10-02', '09300398901', '0c3e28d8-823c-4430-8e10-45dfc225dc93', '2025-01-10 22:43:39', '2025-01-10 22:55:39');
INSERT INTO `students` (`id`, `user_id`, `image`, `student_number`, `civil_status`, `email_address`, `firstname`, `middlename`, `lastname`, `suffix`, `gender`, `birthdate`, `contact_number`, `academic_degree_id`, `created_at`, `updated_at`) VALUES ('fab3d7ca-9a05-41e0-9d59-597d40928e94', '6d80258e-aa14-4df2-aeed-f89be90017a1', '', '123984', 'single', 'jpmorillo@gmail.com', 'JOHN PHILIP', 'MORILLO', 'BAUTISTA', 'JR', 'male', '1970-06-12', '0917456321', '0c3e28d8-823c-4430-8e10-45dfc225dc93', '2025-01-10 23:36:57', '2025-01-10 23:37:23');


CREATE TABLE `subjects` (
  `id` char(36) NOT NULL,
  `academic_degree_id` char(36) NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subjects_academic_degree_id_index` (`academic_degree_id`),
  CONSTRAINT `subjects_academic_degree_id_foreign` FOREIGN KEY (`academic_degree_id`) REFERENCES `academic_degrees` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `user_info` (
  `id` char(36) NOT NULL DEFAULT 'f09831ce-b2b5-4c0f-aed8-407d28b414a7',
  `user_id` char(36) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_info_user_id_index` (`user_id`),
  CONSTRAINT `user_info_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user_info` (`id`, `user_id`, `firstname`, `lastname`, `created_at`, `updated_at`) VALUES ('817b8d3f-d47f-463e-b29a-d65b85cdd297', '22663044-092c-4891-bca8-4f179ecaadc2', 'Mariano', 'Antenor', '2024-11-10 15:34:26', '2024-11-10 15:34:26');
INSERT INTO `user_info` (`id`, `user_id`, `firstname`, `lastname`, `created_at`, `updated_at`) VALUES ('9f1eeb82-6f49-4938-875a-18ad44e4120a', 'a92f039d-db19-40d1-95d4-06d47c5b9856', 'Noel', 'Dela Pena', '2025-01-10 22:13:44', '2025-01-10 22:13:44');
INSERT INTO `user_info` (`id`, `user_id`, `firstname`, `lastname`, `created_at`, `updated_at`) VALUES ('af08f96d-46b6-453d-8591-3701297adb52', 'd33dab30-698f-4078-a8b1-dc7579670c18', 'Virgie', 'Tik-ing', '2024-11-10 15:36:29', '2024-11-10 15:36:29');
INSERT INTO `user_info` (`id`, `user_id`, `firstname`, `lastname`, `created_at`, `updated_at`) VALUES ('d75a3883-0742-45ee-96af-2673386671cb', '102650e9-a209-4cb2-8ade-45b952efd154', 'Dennis', 'Madrigal', '2024-12-07 07:38:40', '2024-12-07 07:38:40');


CREATE TABLE `users` (
  `id` char(36) NOT NULL DEFAULT 'ed1c70a8-c2ad-4267-b8b6-c7fe06859f3b',
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES ('102650e9-a209-4cb2-8ade-45b952efd154', 'DEAN', '$2y$10$jtywJRanNmY8v7CrQYiWs.jhbsWvvMsCo0O02JN00BuAHsME9PTsy', 'admin', '2024-12-07 07:38:40', '2024-12-07 07:38:40');
INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES ('22663044-092c-4891-bca8-4f179ecaadc2', 'Mariano', '$2y$10$xbn3VnWkO4ZZU65LnSy3Qe5rKTDYf1v45e/L2VOVys3rM/8xTM3Bu', 'admin', '2024-11-10 15:34:26', '2024-11-10 15:34:26');
INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES ('29cb3aa4-8c0e-4732-bbcf-7ce9fc7194be', '1236548', '$2y$10$imBg8ldQTAT2ds.p4rG.q.KU7VLAEYeqMllgtLDUL1./JxYSfSwzG', 'student', '2025-01-10 22:43:39', '2025-01-10 22:43:39');
INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES ('2b3a0ddd-b019-47b3-b928-dbc1d78a1496', 'JAKE', '$2y$10$5I2S4Ny71lz88Tx6ipxTpOidF3RCDCGh8oPs9C8UnhY9jE9PxoQ8e', 'faculty', '2025-01-10 22:39:30', '2025-01-10 22:39:30');
INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES ('6d80258e-aa14-4df2-aeed-f89be90017a1', '123984', '$2y$10$OpNMQED.C8SMmBgzoBPQX.A/KmrKz2FWcY2.uNCB785PsQSOWeVRO', 'student', '2025-01-10 23:36:57', '2025-01-10 23:36:57');
INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES ('710809f4-b96d-48b5-9e55-7d83ce7f8aeb', 'REYMUND', '$2y$10$Z/g/4T6oMryk2yE1ZGKxTe8zPje1lG6Z37seLjsEwPzahdAzCniDC', 'faculty', '2025-01-10 22:37:12', '2025-01-10 22:37:12');
INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES ('a92f039d-db19-40d1-95d4-06d47c5b9856', 'READS', '$2y$10$HEYy3NxmqIX75etc/f1Wqu9gcinwskACkIx4e4ZcIMIQWd81DFkdu', 'staff', '2025-01-10 22:13:44', '2025-01-10 22:13:44');
INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES ('b023a713-5cf6-4b16-84cf-4bcefd698a79', 'admin', '$2y$10$fOrbYIIFw6LYhf8cwvvO1.QmY5HVA.biiwxQuppmbSadyh4Ooxwiq', 'admin', '2024-11-10 12:09:30', '2024-11-10 12:09:30');
INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES ('d33dab30-698f-4078-a8b1-dc7579670c18', 'Secretary', '$2y$10$seKaUot6RHYQcnIWZL9HEuFDVxwcVwTuYqD1NSzi8/iwp.26XA6eS', 'staff', '2024-11-10 12:09:30', '2024-11-10 15:36:29');
INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES ('d6c801cb-95bc-4554-8a1f-c23e460f4579', '654123', '$2y$10$jlqlJKen4kLSjV6b7ywdWeL3W0JoTId0T8rOIRDbFKL5wxR1uuDj2', 'student', '2025-01-10 22:48:08', '2025-01-10 22:48:08');


