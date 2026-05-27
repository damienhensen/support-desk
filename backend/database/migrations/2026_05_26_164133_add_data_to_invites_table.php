<?php

use App\Enums\InviteStatus;
use App\Models\Organization;
use App\Models\User;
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
        Schema::table('invites', function (Blueprint $table) {
            $table->foreignIdFor(User::class, 'invited_by');
            $table->string('token');
            $table->enum('status', InviteStatus::cases())->default(InviteStatus::PENDING);
            $table->timestamp('expires_at');
            $table->foreignIdFor(Organization::class)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invites', function (Blueprint $table) {
            $table->dropColumn([
                'invited_by',
                'token',
                'status',
                'expires_at'
            ]);
        });
    }
};
