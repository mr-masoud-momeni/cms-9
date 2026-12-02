<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    /**
     * Reconcile databases that ran an older version of the original shops migration.
     *
     * The operation is additive: it never assigns plans to existing shops and never
     * removes existing plan data.
     */
    public function up()
    {
        if (!Schema::hasTable('shops')) {
            throw new RuntimeException('Cannot reconcile shop plans before the shops table exists.');
        }

        if (!Schema::hasTable('plans')) {
            Schema::create('plans', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('slug')->unique();
                $table->string('name');
                $table->unsignedInteger('products_limit');
                $table->unsignedInteger('articles_limit');
                $table->json('features')->nullable();
                $table->timestamps();
            });
        } elseif (!Schema::hasColumn('plans', 'features')) {
            Schema::table('plans', function (Blueprint $table) {
                $table->json('features')->nullable()->after('articles_limit');
            });
        }

        $now = now();

        DB::table('plans')->insertOrIgnore([
            [
                'slug' => 'free',
                'name' => 'رایگان',
                'products_limit' => 7,
                'articles_limit' => 7,
                'features' => json_encode([]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'economic',
                'name' => 'اقتصادی',
                'products_limit' => 50,
                'articles_limit' => 50,
                'features' => json_encode([
                    'pin_products' => true,
                    'pin_articles' => true,
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        if (!Schema::hasColumn('shops', 'plan_id')) {
            Schema::table('shops', function (Blueprint $table) {
                $table->unsignedBigInteger('plan_id')->nullable()->after('description');
            });
        }

        // This compatibility migration targets the production MySQL/MariaDB schema.
        // Do not silently add a second or conflicting foreign key.
        if (DB::getDriverName() === 'mysql') {
            $foreignKey = DB::selectOne(
                'SELECT REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
                 FROM information_schema.KEY_COLUMN_USAGE
                 WHERE TABLE_SCHEMA = DATABASE()
                   AND TABLE_NAME = ?
                   AND COLUMN_NAME = ?
                   AND REFERENCED_TABLE_NAME IS NOT NULL
                 LIMIT 1',
                ['shops', 'plan_id']
            );

            if ($foreignKey) {
                if ($foreignKey->REFERENCED_TABLE_NAME !== 'plans' ||
                    $foreignKey->REFERENCED_COLUMN_NAME !== 'id') {
                    throw new RuntimeException('shops.plan_id already has a foreign key to an unexpected table or column.');
                }
            } else {
                $hasOrphanedPlanIds = DB::table('shops')
                    ->whereNotNull('plan_id')
                    ->whereNotIn('plan_id', DB::table('plans')->select('id'))
                    ->exists();

                if ($hasOrphanedPlanIds) {
                    throw new RuntimeException('Cannot add shops.plan_id foreign key: some shops reference missing plans. Existing values were left unchanged.');
                }

                Schema::table('shops', function (Blueprint $table) {
                    $table->foreign('plan_id')
                        ->references('id')
                        ->on('plans')
                        ->onDelete('restrict');
                });
            }
        }
    }

    /**
     * Intentionally non-destructive. Plans may be referenced by live shops,
     * so rolling this compatibility migration back must not drop its schema/data.
     */
    public function down()
    {
        // No destructive rollback by design.
    }
};
