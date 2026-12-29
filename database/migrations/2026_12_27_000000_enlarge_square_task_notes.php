<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // A text column holds 64 KB. The notes of a large sync were cut off there and could not be read back.
    public function up(): void
    {
        Schema::table('squarepos_tasks', function(Blueprint $table): void {
            $table->mediumText('notes')->nullable()->change();
        });
    }
};
