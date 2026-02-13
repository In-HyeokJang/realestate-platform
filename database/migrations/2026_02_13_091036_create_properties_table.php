<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // 카테고리
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // 등록자

            // 기본 정보
            $table->string('title', 200); // 제목
            $table->text('description'); // 상세 설명

            // 주소 정보
            $table->string('address', 255); // 전체 주소
            $table->string('city', 100); // 시/도
            $table->string('district', 100); // 구/군
            $table->string('neighborhood', 100)->nullable(); // 동/읍/면
            $table->string('zipcode', 10)->nullable(); // 우편번호

            // 거래 정보
            $table->enum('transaction_type', ['sale', 'jeonse', 'monthly']); // 매매/전세/월세
            $table->decimal('sale_price', 15, 0)->nullable(); // 매매가
            $table->decimal('jeonse_price', 15, 0)->nullable(); // 전세가
            $table->decimal('monthly_price', 10, 0)->nullable(); // 월세
            $table->decimal('monthly_deposit', 15, 0)->nullable(); // 보증금

            // 매물 상세
            $table->decimal('area_sqm', 10, 2); // 전용면적 (㎡)
            $table->decimal('area_pyeong', 10, 2); // 전용면적 (평)
            $table->integer('rooms')->default(0); // 방 개수
            $table->integer('bathrooms')->default(0); // 욕실 개수
            $table->integer('floor')->nullable(); // 층수
            $table->integer('total_floors')->nullable(); // 전체 층수
            $table->year('year_built')->nullable(); // 준공년도

            // 옵션
            $table->boolean('parking_available')->default(false); // 주차 가능
            $table->boolean('elevator_available')->default(false); // 엘리베이터
            $table->json('additional_options')->nullable(); // 추가 옵션 (에어컨, 냉장고 등)

            // 관리
            $table->enum('status', ['available', 'reserved', 'sold'])->default('available'); // 상태
            $table->boolean('is_featured')->default(false); // 추천 매물
            $table->integer('view_count')->default(0); // 조회수

            $table->timestamps();
            $table->softDeletes(); // 소프트 삭제

            // 인덱스
            $table->index(['category_id', 'status']);
            $table->index('transaction_type');
            $table->index(['city', 'district']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
