<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('ofogh:teacher {name} {email}', function () {
    $password = $this->secret('رمز معلم (حداقل ۱۲ نویسه)');
    $teacher = Validator::make([
        'name' => $this->argument('name'),
        'email' => $this->argument('email'),
        'password' => $password,
    ], ['name' => 'required|string|max:120', 'email' => 'required|email|unique:teachers', 'password' => 'required|string|min:12'])->validate();
    User::create($teacher);
    $this->info('حساب معلم ساخته شد.');
});
