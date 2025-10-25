    <?php
    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up(): void
        {
            Schema::create('published_researches', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('abstract')->nullable();
                $table->string('pdf_path')->nullable();
                $table->string('dataset_path')->nullable();
                $table->json('researchers')->nullable(); // dito natin ilalagay ang members
                $table->timestamps();
            });
        }

        public function down(): void
        {
            Schema::dropIfExists('published_researches');
        }
    };
