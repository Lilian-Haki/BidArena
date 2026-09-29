<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class Register extends Component
{
  public $first_name;
  public $last_name;
  public $username;
  public $email;
  public $address;
  public $company;
  public $country_code = '+254';
  public $phone;
  public $interest;
  public $marketing = 'no';
  public $password;
  public $password_confirmation;

  protected function rules(): array
  {
    return [
      'first_name' => 'required|string|max:255',
      'last_name' => 'required|string|max:255',
      'email' => 'required|email|unique:users,email',
      'password' => 'required|string|min:6|confirmed',
    ];
  }

  public function register()
  {
    $this->validate();

    try {
      $user = User::create([
        'name' => trim($this->first_name . ' ' . $this->last_name),
        'email' => $this->email,
        'password' => Hash::make($this->password),
      ]);

      // Generate OTP and store in cache for verification (10 minutes)
      $otp = random_int(100000, 999999);
      Cache::put('otp_' . $this->email, $otp, now()->addMinutes(10));

      // Log for development visibility
      Log::info('User registered (dev)', ['email' => $this->email, 'id' => $user->id ?? null]);
      Log::info('OTP generated (dev)', ['email' => $this->email, 'otp' => $otp]);

      // In a real app you'd send the OTP via email/SMS here.

      // Notify frontend to show the OTP modal and then redirect
      $this->dispatch('otp-sent', ['email' => $this->email]);
    } catch (\Exception $ex) {
      Log::error('Registration failed', ['error' => $ex->getMessage()]);
      $this->addError('form', 'Registration failed. Check the logs for details.');
    }
  }

  public function render()
  {
     return view('livewire.pages.register');
  }
}