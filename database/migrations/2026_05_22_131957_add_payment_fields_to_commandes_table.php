<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('statut'); // mvola|orange|airtel
            $table->string('payment_phone')->nullable()->after('payment_method');
            $table->string('payment_reference')->nullable()->after('payment_phone');
            $table->string('payment_status')->default('non_payée')->after('payment_reference');
        });
    }

    public function down(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_phone', 'payment_reference', 'payment_status']);
        });
    }
};
