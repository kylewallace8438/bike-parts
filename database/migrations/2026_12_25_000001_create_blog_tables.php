<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Databases created before the binshops package was removed already have
     * these tables, so only the missing ones are created.
     */
    public function up(): void
    {
        if (! Schema::hasTable('binshops_blog_posts')) {
            Schema::create('binshops_blog_posts', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('user_id')->nullable()->index();
                $table->string('slug')->unique();
                $table->string('title')->nullable()->default('New blog post');
                $table->string('subtitle')->nullable()->default('');
                $table->string('seo_title')->nullable();
                $table->text('meta_desc')->nullable();
                $table->text('short_description')->nullable();
                $table->mediumText('post_body')->nullable();
                $table->string('use_view_file')->nullable();
                $table->dateTime('posted_at')->nullable()->index();
                $table->boolean('is_published')->default(true);
                $table->string('image_large')->nullable();
                $table->string('image_medium')->nullable();
                $table->string('image_thumbnail')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('binshops_blog_categories')) {
            Schema::create('binshops_blog_categories', function (Blueprint $table) {
                $table->increments('id');
                $table->string('category_name')->nullable();
                $table->string('slug')->unique();
                $table->mediumText('category_description')->nullable();
                $table->unsignedInteger('created_by')->nullable()->index();
                $table->integer('parent_id')->nullable()->default(0);
                $table->integer('lft')->nullable();
                $table->integer('rgt')->nullable();
                $table->integer('depth')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('binshops_blog_post_categories')) {
            Schema::create('binshops_blog_post_categories', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('binshops_blog_post_id')->index();
                $table->unsignedInteger('binshops_blog_category_id')->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally empty: the tables may predate this migration and hold
        // existing posts, so a rollback must not drop them.
    }
};
