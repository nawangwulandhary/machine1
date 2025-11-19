create devices table
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_relay_on')->default(false);
            $table->timestamp('access_until')->nullable();
            // Tambahkan kolom lain yang mungkin Anda butuhkan, seperti 'name', 'user_id', dll.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};