use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyProfilesTable extends Migration
{
    public function up()
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            $table->text('vision')->nullable();
            $table->text('mission')->nullable();
            $table->text('core_values')->nullable();
            $table->text('history_text')->nullable();

            $table->string('logo')->nullable();
            $table->string('history_image')->nullable();

            // Change these to json columns for multiple images support
            $table->json('community_outreach')->nullable();
            $table->json('tci_government_relations')->nullable();
            $table->json('philippine_embassy_outreach')->nullable();
            $table->json('awards_recognition')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('company_profiles');
    }
}
