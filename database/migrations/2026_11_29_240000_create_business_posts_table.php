<?php

use App\Enums\BusinessPostStatus;
use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Business::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class)->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('body');
            $table->string('type');
            $table->string('status')->default(BusinessPostStatus::PUBLISHED->value);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['business_id', 'status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_posts');
    }
};
