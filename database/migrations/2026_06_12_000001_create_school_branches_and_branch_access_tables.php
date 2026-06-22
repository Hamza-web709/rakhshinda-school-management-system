<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_branches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('campus_number')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('principal_name')->nullable();
            $table->text('map_url')->nullable();
            $table->string('status')->default('active')->index();
            $table->unsignedInteger('sort_order')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'status']);
        });

        Schema::create('school_branch_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_branch_id')->constrained('school_branches')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'school_branch_id']);
        });

        foreach (['users', 'students', 'teachers', 'parents', 'attendances', 'marks', 'fees', 'fee_payments', 'notices', 'leaves', 'timetables'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('school_branch_id')
                    ->nullable()
                    ->constrained('school_branches')
                    ->nullOnDelete();
            });
        }

        $this->backfillDefaultBranches();
    }

    public function down(): void
    {
        foreach (['timetables', 'leaves', 'notices', 'fee_payments', 'fees', 'marks', 'attendances', 'parents', 'teachers', 'students', 'users'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropConstrainedForeignId('school_branch_id');
            });
        }

        Schema::dropIfExists('school_branch_user');
        Schema::dropIfExists('school_branches');
    }

    private function backfillDefaultBranches(): void
    {
        if (! Schema::hasTable('schools')) {
            return;
        }

        $schools = DB::table('schools')->select('id', 'name', 'phone', 'email', 'address')->get();

        foreach ($schools as $school) {
            $branch = DB::table('school_branches')->where('school_id', $school->id)->first();

            if (! $branch) {
                $code = $this->uniqueBranchCode('MAIN');

                $branchId = DB::table('school_branches')->insertGetId([
                    'school_id' => $school->id,
                    'name' => 'Main Campus',
                    'code' => $code,
                    'campus_number' => '1',
                    'phone' => $school->phone,
                    'email' => $school->email,
                    'address' => $school->address,
                    'status' => 'active',
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $branchId = $branch->id;
            }

            foreach (['users', 'students', 'teachers', 'parents', 'attendances', 'marks', 'fees', 'fee_payments', 'notices', 'leaves', 'timetables'] as $tableName) {
                DB::table($tableName)
                    ->where('school_id', $school->id)
                    ->whereNull('school_branch_id')
                    ->update(['school_branch_id' => $branchId]);
            }
        }
    }

    private function uniqueBranchCode(string $baseCode): string
    {
        $baseCode = Str::upper(preg_replace('/[^A-Za-z0-9]+/', '-', $baseCode));
        $baseCode = trim($baseCode, '-') ?: 'BRANCH';
        $code = $baseCode;
        $counter = 2;

        while (DB::table('school_branches')->where('code', $code)->exists()) {
            $code = $baseCode . '-' . $counter;
            $counter++;
        }

        return $code;
    }
};
