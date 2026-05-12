<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    public function create(array $input): User
    {
        Validator::make($input, [
            'name'  => ['required', 'string', 'max:255'],
            'dni'   => ['required', 'string', 'max:20', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        $user = User::create([
            'name'     => $input['name'],
            'dni'      => $input['dni'],
            'phone'    => $input['phone'],
            'email'    => $input['email'],
            'password' => Hash::make($input['dni']),
        ]);

        // 📌 Agregar mensaje flash para SweetAlert
        session()->flash('registration_success', [
            'name' => $user->name,
            'dni'  => $user->dni,
        ]);

        return $user;
    }
}
