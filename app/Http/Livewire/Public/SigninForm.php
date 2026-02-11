<?php

namespace App\Http\Livewire\Public;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class SigninForm extends Component
{
    public $email;
    public $password;
    public $accepted_terms = false;

    public $listeners = [];

    public function mount()
    {

        // Initialize properties if needed
        $this->email = '';
        $this->password = '';

        $this->listeners = [
            'login' => 'login',
        ];

    }

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|string',
    ];

    public function login() // or rename to `login()`
    {
        if (!Auth::guard('applicant')->attempt([
            'email' => $this->email,
            'password' => $this->password
        ])) {
            session()->flash('failed', 'Invalid Credentials.');
            return redirect()->route('applicant.signin');
        }

        // Redirect to applicant dashboard
        session()->flash('success', 'You have successfully logged in as an applicant.');
        return redirect()->route('applicant.dashboard');
    }

    public function render()
    {
        return view('livewire.public.signin-form');
    }
}
