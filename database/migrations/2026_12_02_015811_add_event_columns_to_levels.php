<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEventColumnsToLevels extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('levels', function (Blueprint $table) {
            $table->boolean('can_create_events')->default(false)->after('can_use_custom_fichas');
            $table->boolean('can_manage_events')->default(false)->after('can_create_events');
            $table->decimal('event_commission_percent', 5, 2)->default(0)->after('max_retention_percent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('levels', function (Blueprint $table) {
            $table->dropColumn('can_create_events');
            $table->dropColumn('can_manage_events');
            $table->dropColumn('event_commission_percent');

        });
    }
}
