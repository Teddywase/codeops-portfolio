<?php

declare(strict_types=1);

namespace App\Actions\Students;

use App\Enums\UserRole;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class RegisterStudentAction
{

    public function execute(array $request): Student
    {
        return DB::transaction(function () use ($request): Student {
            $user = User::create(
                [
                    'name' => $request['first_name'] . ' ' . $request['last_name'],
                    'email' => $request['email'],
                    'password' => strtolower($request['first_name']) . '12345',
                    'role' => 'student',
                ]
            );

            return Student::create(
                [
                    'user_id' => $user->id,
                    'department_id' => $request['department_id'],
                    'student_number' => $request['student_number'],
                    'first_name' => $request['first_name'],
                    'last_name' => $request['last_name'],
                    'date_of_birth' => $request['date_of_birth'],
                    'status' => "active",
                ]
            );
        })->load('department', 'user');
    }
}