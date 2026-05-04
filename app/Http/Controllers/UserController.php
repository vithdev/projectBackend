<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeMail;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function store()
    {
        $roles = Role::all();

        $allowedRoleIds = $roles->whereNotIn('code', [Role::ADMIN_CODE])->pluck('id')->toArray();

        $fields = request()->validate([
            'first_name' => ['required', 'max:255'],
            'last_name'  => ['nullable', 'max:255'],
            'username'   => ['required', 'max:255', 'unique:users,username'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'   => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'role_id'    => ['required', Rule::in($allowedRoleIds)],
        ]);

        $managerRole  = $roles->firstWhere('code', Role::MANAGER_CODE);
        $customerRole = $roles->firstWhere('code', Role::CUSTOMER_CODE);

        if ((int) $fields['role_id'] === (int) $managerRole->id) {
            $fields['wants_manager'] = true;
        }

        $fields['role_id'] = $customerRole->id;

        $user = User::create($fields);

        Mail::to($user)->send(new WelcomeMail($user));

        auth()->login($user);

        $message = $user->wants_manager
            ? 'Account created! You will remain a Customer until Admin approves your Manager request.'
            : 'Your account has been successfully created!';

        return redirect('/')->with([
            'flash'   => 'success',
            'message' => $message,
        ]);
    }

    public function dashboard()
    {
        $user = User::with(['reservations.show.movie'])->find(auth()->id());

        return view('user.user-dashboard', [
            'user'         => $user,
            'reservations' => $user->reservations->filter(function ($res) {
                return $res->show && $res->show->date > Carbon::now();
            }),
        ]);
    }

    public function update()
    {
        $user = User::find(auth()->id());

        $fields = request()->validate([
            'first_name' => ['required', 'max:255'],
            'last_name'  => ['nullable', 'max:255'],
            'email'      => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password'   => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
            'avatar'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // ✅ Handle avatar upload
        if (request()->hasFile('avatar')) {
            // លុប avatar ចាស់
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            // Save avatar ថ្មី
            $fields['avatar'] = request()->file('avatar')->store('avatars', 'public');
        } else {
            unset($fields['avatar']);
        }

        // បើ password ទទេ មិន update
        if (empty($fields['password'])) {
            unset($fields['password']);
        }

        $user->update($fields);

        return redirect()->route('dashboard')->with([
            'flash'   => 'success',
            'message' => 'Profile updated successfully!',
        ]);
    }
}