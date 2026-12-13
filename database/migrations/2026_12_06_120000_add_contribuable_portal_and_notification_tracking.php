<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContribuablePortalAndNotificationTracking extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('contribuables', 'email')) {
            Schema::table('contribuables', function (Blueprint $table) {
                $table->string('email')->nullable()->unique()->after('niu');
            });
        }

        if (! Schema::hasColumn('users', 'contribuable_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('contribuable_id')->nullable()->unique()->after('photo_path');
                $table->foreign('contribuable_id')->references('id')->on('contribuables')->onDelete('set null');
            });
        }
        if (! Schema::hasColumn('users', 'must_change_password')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('must_change_password')->default(false)->after('contribuable_id');
            });
        }

        if (Schema::hasTable('app_notifications')) {
            Schema::table('app_notifications', function (Blueprint $table) {
                if (! Schema::hasColumn('app_notifications', 'contribuable_id')) {
                    $table->unsignedBigInteger('contribuable_id')->nullable()->after('user_id');
                    $table->foreign('contribuable_id')->references('id')->on('contribuables')->onDelete('set null');
                }
                if (! Schema::hasColumn('app_notifications', 'document_id')) {
                    $table->unsignedInteger('document_id')->nullable()->after('contribuable_id');
                    $table->foreign('document_id')->references('id')->on('documents')->onDelete('set null');
                }
            });
        }

        if (! Schema::hasTable('email_deliveries')) {
            Schema::create('email_deliveries', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('contribuable_id')->nullable();
                $table->unsignedInteger('obligation_id')->nullable();
                $table->unsignedInteger('document_id')->nullable();
                $table->string('event_type', 50);
                $table->string('recipient');
                $table->string('status', 20)->default('pending');
                $table->unsignedInteger('attempt_count')->default(0);
                $table->string('event_key', 191)->unique();
                $table->timestamp('attempted_at')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->text('error_message')->nullable();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
                $table->foreign('contribuable_id')->references('id')->on('contribuables')->onDelete('set null');
                $table->foreign('obligation_id')->references('id')->on('obligations')->onDelete('set null');
                $table->foreign('document_id')->references('id')->on('documents')->onDelete('set null');
                $table->index(['status', 'attempted_at']);
            });
        }

        if (! Schema::hasTable('document_downloads')) {
            Schema::create('document_downloads', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedInteger('document_id')->nullable();
                $table->unsignedBigInteger('contribuable_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();

                $table->foreign('document_id')->references('id')->on('documents')->onDelete('set null');
                $table->foreign('contribuable_id')->references('id')->on('contribuables')->onDelete('set null');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
                $table->index(['contribuable_id', 'created_at']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('document_downloads');
        Schema::dropIfExists('email_deliveries');

        if (Schema::hasTable('app_notifications')) {
            Schema::table('app_notifications', function (Blueprint $table) {
                if (Schema::hasColumn('app_notifications', 'document_id')) {
                    $table->dropForeign(['document_id']);
                    $table->dropColumn('document_id');
                }
                if (Schema::hasColumn('app_notifications', 'contribuable_id')) {
                    $table->dropForeign(['contribuable_id']);
                    $table->dropColumn('contribuable_id');
                }
            });
        }

        if (Schema::hasColumn('users', 'contribuable_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['contribuable_id']);
                $table->dropUnique(['contribuable_id']);
                $table->dropColumn('contribuable_id');
            });
        }
        if (Schema::hasColumn('users', 'must_change_password')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('must_change_password');
            });
        }

        if (Schema::hasColumn('contribuables', 'email')) {
            Schema::table('contribuables', function (Blueprint $table) {
                $table->dropUnique(['email']);
                $table->dropColumn('email');
            });
        }
    }
}
