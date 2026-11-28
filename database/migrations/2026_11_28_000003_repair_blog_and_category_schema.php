<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('blogs')) {
            foreach ([
                'slug' => fn (Blueprint $t) => $t->string('slug')->nullable()->index(),
                'blog_category_id' => fn (Blueprint $t) => $t->unsignedBigInteger('blog_category_id')->nullable()->index(),
                'user_id' => fn (Blueprint $t) => $t->unsignedBigInteger('user_id')->nullable()->index(),
                'created_date' => fn (Blueprint $t) => $t->date('created_date')->nullable(),
                'updated_date' => fn (Blueprint $t) => $t->date('updated_date')->nullable(),
            ] as $name => $definition) {
                if (!Schema::hasColumn('blogs', $name)) {
                    Schema::table('blogs', fn (Blueprint $table) => $definition($table));
                }
            }
        }
        if (Schema::hasTable('blog_categories')) {
            if (!Schema::hasColumn('blog_categories', 'status')) {
                Schema::table('blog_categories', fn (Blueprint $table) => $table->boolean('status')->default(true));
            }
            if (!Schema::hasColumn('blog_categories', 'description')) {
                Schema::table('blog_categories', fn (Blueprint $table) => $table->text('description')->nullable());
            }
        }
    }

    public function down(): void
    {
        // Non-destructive on purpose; these columns may now hold published content.
    }
};
