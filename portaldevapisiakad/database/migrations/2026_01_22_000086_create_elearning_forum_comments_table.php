<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `elearning_forum_comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `forum_id` bigint unsigned NOT NULL,
  `user_dosen_id` bigint unsigned DEFAULT NULL,
  `mahasiswa_id` bigint unsigned DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_pinned` tinyint(1) NOT NULL DEFAULT '0',
  `parent_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_forum_comments_parent_id_foreign` (`parent_id`),
  KEY `idx_forum_comments_forum_pinned_created` (`forum_id`,`is_pinned`,`created_at`),
  CONSTRAINT `elearning_forum_comments_forum_id_foreign` FOREIGN KEY (`forum_id`) REFERENCES `elearning_forums` (`id`),
  CONSTRAINT `elearning_forum_comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `elearning_forum_comments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('elearning_forum_comments');
    }
};
