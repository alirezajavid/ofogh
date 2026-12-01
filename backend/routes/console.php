<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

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

Artisan::command('ofogh:teacher-login {email} {username}', function () {
    $teacher = User::where('email', $this->argument('email'))->first();
    if (!$teacher) {
        $this->error('حساب معلم با این ایمیل پیدا نشد.');
        return 1;
    }

    $username = strtolower(trim($this->argument('username')));
    $password = $this->secret('رمز جدید معلم (دقیقاً ۹ رقم انگلیسی)');
    $validator = Validator::make(
        ['username' => $username, 'password' => $password],
        [
            'username' => ['required', 'regex:/\A[a-z0-9][a-z0-9_.-]{2,47}\z/', Rule::unique('teachers')->ignore($teacher->id)],
            'password' => ['required', 'regex:/\A[0-9]{9}\z/'],
        ],
        [
            'username.regex' => 'نام کاربری باید ۳ تا ۴۸ نویسهٔ انگلیسی مجاز داشته باشد.',
            'username.unique' => 'این نام کاربری قبلاً استفاده شده است.',
            'password.regex' => 'رمز باید دقیقاً ۹ رقم انگلیسی باشد.',
        ],
    );
    if ($validator->fails()) {
        $this->error($validator->errors()->first());
        return 1;
    }

    $teacher->username = $username;
    $teacher->password = $password;
    $teacher->save();
    $this->info('نام کاربری و رمز معلم به‌روز شد.');
    return 0;
});
