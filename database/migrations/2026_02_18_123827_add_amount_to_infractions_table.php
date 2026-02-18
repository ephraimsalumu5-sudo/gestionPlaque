<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('infractions', function (Blueprint $table) {
        $table->decimal('amount', 10, 2)->after('type')->default(0);
     });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('infractions', function (Blueprint $table) {
            //
        });
    }
};
