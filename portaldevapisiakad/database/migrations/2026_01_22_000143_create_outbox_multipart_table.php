<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `outbox_multipart` (
  `Text` text,
  `Coding` enum('Default_No_Compression','Unicode_No_Compression','8bit','Default_Compression','Unicode_Compression') NOT NULL DEFAULT 'Default_No_Compression',
  `UDH` text,
  `Class` int DEFAULT '-1',
  `TextDecoded` text,
  `ID` int unsigned NOT NULL DEFAULT '0',
  `SequencePosition` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`ID`,`SequencePosition`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('outbox_multipart');
    }
};
