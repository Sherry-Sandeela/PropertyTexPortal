<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Register extends Component
{
    public $name, $email, $password, $confirm_password;

    public function register()
    {
        // 1. Validation
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|same:confirm_password',
        ]);

        // 2. Insert into DB
        DB::table('users')->insert([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Reset form
        $this->reset(['name', 'email', 'password', 'confirm_password']);

        // 4. Flash success message
        session()->flash('success', 'Registration successful! You can login now.');
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
