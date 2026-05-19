use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {

            $table->integer('total_seats')->default(0);

            $table->integer('available_seats')->default(0);

            $table->string('status')->default('open');

            $table->string('entry_code')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {

            $table->dropColumn([

                'total_seats',

                'available_seats',

                'status',

                'entry_code'

            ]);

        });
    }
};
