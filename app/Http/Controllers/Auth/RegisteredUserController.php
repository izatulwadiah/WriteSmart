<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        $classes = SchoolClass::query()
            ->whereIn('form_level', [1, 5])
            ->orderBy('form_level')
            ->orderBy('code')
            ->get(['id', 'name', 'code', 'form_level']);

        return view('auth.register', compact('classes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'role' => ['required', Rule::in(['student', 'teacher'])],
            'school_class_id' => [
                Rule::requiredIf(fn () => $request->input('role') === 'student'),
                'nullable',
                Rule::exists('school_classes', 'id')->where(fn ($query) => $query->whereIn('form_level', [1, 5])),
            ],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $role = $validated['role'];
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $role,
            'school_class_id' => $role === 'student' ? $validated['school_class_id'] : null,
            'password' => Hash::make($validated['password']),
        ]);

        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($role === 'teacher' ? 'teacher.dashboard' : 'dashboard');
    }
}
