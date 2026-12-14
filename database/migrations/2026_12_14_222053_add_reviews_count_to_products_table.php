<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('reviews_count')->default(0)->after('rating');
        });

        // এখনকার রেটিংগুলো টেমপ্লেটের নমুনা ছিল, আসল রিভিউ আসা পর্যন্ত ০ রাখছি
        DB::table('products')->update(['rating' => 0]);
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('reviews_count');
        });
    }
};
