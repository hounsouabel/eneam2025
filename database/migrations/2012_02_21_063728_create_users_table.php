<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nom');
            $table->string('prenom');
            $table->string('telephone')->nullable();
            $table->string('sexe')->nullable();
            $table->string('email')->unique();
            $table->unsignedBigInteger('ufr_id')->nullable();
            $table->unsignedBigInteger('departement_id')->nullable();
            $table->unsignedBigInteger('classe_id')->nullable();
            /* $table->unsignedBigInteger('enseignant_id')->nullable(); */
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->text('avatar');
            $table->rememberToken();
            $table->string('slug')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();

            //Attributs Enseignants
            $table->string('npi')->nullable()->unique();
            ;
            $table->string('civilite')->nullable();
            $table->string('adresse')->nullable();
            $table->string('compte')->nullable();
            $table->string('ifu')->nullable()->unique();
            ;
            $table->string('nationalite')->nullable();
            $table->string('profession')->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->foreignId('status_id')->nullable()->constrained('statuses')->onDelete('set null');
            $table->string('structure_origine')->nullable();
            $table->string('corps_cames')->nullable();
            $table->string('annee_inscription_cames')->nullable();
            $table->string('premiere_annee_collaboration')->nullable();
            $table->string('corps_fonction_publique')->nullable();
            $table->string('grade')->nullable();
            $table->string('indice')->nullable();
            $table->integer('nb_enfants')->default(0);
            $table->string('poste_administratif')->nullable();
            $table->string('date_prise_service')->nullable();
            $table->string('diplome_recrutement')->nullable();
            $table->string('specialite_diplome_recrutement')->nullable();
            $table->string('diplome_actuel')->nullable();
            $table->string('specialite_diplome_actuel')->nullable();
            $table->integer('limite_etudiants')->nullable(); // gestion memoire
            $table->unsignedBigInteger('annee_id')->nullable();

            $table->unsignedBigInteger('grade_id')->nullable();
            $table->unsignedBigInteger('banque_id')->nullable();

            //Attribus Etudiants
            $table->string('matricule')->nullable()->unique();


            $table->softDeletes();

            $table->foreign('banque_id')
                ->nullable()
                ->references('id')
                ->on('banques')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            $table->foreign('grade_id')
                ->nullable()
                ->references('id')
                ->on('grades')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            $table->foreign('ufr_id')
                ->nullable()
                ->references('id')
                ->on('ufrs')
                ->onUpdate('restrict')
                ->onDelete('restrict');



            $table->foreign('departement_id')
                ->nullable()
                ->references('id')
                ->on('departements')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            $table->foreign('classe_id')
                ->nullable()
                ->references('id')
                ->on('classes')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            $table->foreign('annee_id')
                ->nullable()
                ->references('id')
                ->on('annees')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            /*$table->foreign('enseignant_id')
            ->nullable()
                ->references('id')
                ->on('users')
                ->onUpdate('restrict')
                ->onDelete('set null');*/

        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
