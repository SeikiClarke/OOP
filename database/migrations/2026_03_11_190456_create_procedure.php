<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Сначала таблицы, на которые никто не ссылается
        Schema::create('wards', function (Blueprint $table)
        {
            $table->increments('Ward_ID');
            $table->string('Ward_Number', 50);
            $table->string('Floor', 50);
            $table->integer('Ward_Capacity')->nullable();
        });

        Schema::create('cabinet', function (Blueprint $table)
        {
            $table->increments('Cabinet_ID');
            $table->string('Cabinet_Number', 50);
            $table->string('Type_of_Cabinet', 50)->nullable();
        });

        Schema::create('staff', function (Blueprint $table)
        {
            $table->increments('Staff_ID');
            $table->string('First_Name', 50);
            $table->string('Middle_Name', 50)->nullable();
            $table->string('Surname', 50);
            $table->string('Phone_Number', 20);
        });

        Schema::create('doctors', function (Blueprint $table)
        {
            $table->increments('Doctor_ID');
            // Сначала создаём столбец для внешнего ключа
            $table->unsignedInteger('Staff_ID');
            $table->string('Work_Plan', 100);
            $table->string('Specialization', 50);

            // Затем добавляем внешний ключ
            $table->foreign('Staff_ID')
                ->references('Staff_ID')
                ->on('staff');
        });

        Schema::create('procedures', function (Blueprint $table)
        {
            $table->increments('Procedure_ID');
            $table->text('Descriptions')->nullable();
            $table->string('Procedure_Name', 50);
            $table->decimal('Cost', 10, 2);
        });

        Schema::create('building', function (Blueprint $table)
        {
            $table->increments('Building_ID');
            $table->string('Street', 50);
            $table->string('House_Number', 50);
        });

        Schema::create('habitation', function (Blueprint $table)
        {
            $table->increments('Habitation_ID');
            $table->string('Street_of_Residence', 50);
            $table->string('House_Number', 50);
            $table->string('Apartment_Number', 50);
        });

        // 2. Таблицы, зависящие от предыдущих
        Schema::create('patients', function (Blueprint $table)
        {
            $table->increments('Patient_ID');
            $table->string('First_Name', 50);
            $table->string('Surname', 50);
            $table->string('Middle_Name', 50)->nullable();
            $table->date('Date_of_Birth');
            $table->string('Phone_Number', 20)->nullable();

            // Cтолбец для внешнего ключа
            $table->unsignedInteger('Ward_ID');
            // Внешний ключ на wards
            $table->foreign('Ward_ID')
                ->references('Ward_ID')
                ->on('wards')
                ->onDelete('restrict');
        });

        Schema::create('equipment', function (Blueprint $table)
        {
            $table->increments('Equipment_ID');
            // Добавляем столбец для внешнего ключа
            $table->unsignedInteger('Cabinet_ID');
            $table->string('Type', 50)->nullable();
            $table->string('Name', 50);

            $table->foreign('Cabinet_ID')
                ->references('Cabinet_ID')
                ->on('cabinet')
                ->onDelete('restrict');
        });

        // 3. Таблица prescribed_procedures зависит от многих
        Schema::create('prescribed_procedures', function (Blueprint $table)
        {
            $table->increments('Prescribed_Procedures_ID');
            // Добавляем столбцы для внешних ключей
            $table->unsignedInteger('Cabinet_ID');
            $table->unsignedInteger('Patient_ID');
            $table->unsignedInteger('Doctor_ID');
            $table->unsignedInteger('Procedure_ID');
            $table->date('Date');
            $table->enum('Status_Procedure', ['Planned', 'In progress', 'Done', 'Canceled'])->nullable();

            // Внешние ключи
            $table->foreign('Cabinet_ID')
                ->references('Cabinet_ID')
                ->on('cabinet')
                ->onDelete('restrict');

            $table->foreign('Patient_ID')
                ->references('Patient_ID')
                ->on('patients')
                ->onDelete('restrict');

            $table->foreign('Doctor_ID')
                ->references('Doctor_ID')
                ->on('doctors')
                ->onDelete('restrict');

            $table->foreign('Procedure_ID')
                ->references('Procedure_ID')
                ->on('procedures')
                ->onDelete('restrict');
        });
    }
};
