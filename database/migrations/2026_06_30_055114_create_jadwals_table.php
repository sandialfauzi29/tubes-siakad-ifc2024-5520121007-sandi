public function up(): void
{
    Schema::create('jadwals', function (Blueprint $table) {
        $table->id();

        $table->foreignId('mata_kuliah_id')
              ->constrained('mata_kuliahs')
              ->cascadeOnDelete();

        $table->foreignId('dosen_id')
              ->constrained('dosens')
              ->cascadeOnDelete();

        $table->string('hari');
        $table->time('jam_mulai');
        $table->time('jam_selesai');
        $table->string('ruangan');

        $table->timestamps();
    });
}