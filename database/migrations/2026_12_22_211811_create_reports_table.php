<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('reports', function (Blueprint $table) {
        $table->id();
        $table->text('content'); // الرابط أو نص الرسالة المشبوهة
        $table->string('type')->default('link'); // نوع البلاغ: رابط (link) أو رسالة (message)
        $table->string('status')->default('Under Review'); // حالة البلاغ: Under Review, Suspicious, Confirmed Scam
        $table->integer('report_count')->default(1); // عدد مرات الإبلاغ عن نفس المحتوى
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
