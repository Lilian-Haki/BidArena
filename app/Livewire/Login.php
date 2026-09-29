<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Login extends Component
{
  public $username;
  public $password;

  protected function rules(): array
  {
    return [
      'username' => 'required|string',
      'password' => 'required|string',
    ];
  }

  public function login()
  {
    $this->validate();

    $field = filter_var($this->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

    $user = User::where($field, $this->username)->first();

    if (! $user || ! Hash::check($this->password, $user->password)) {
      $this->addError('username', 'These credentials do not match our records.');
      return;
    }

    Auth::login($user);

    // Optionally redirect to dashboard
    $this->dispatch('login-success', ['user' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email]]);
  }

  public function render()
  {
     return view('livewire.pages.login');
  }
}