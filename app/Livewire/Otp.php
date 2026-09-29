<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Cache;
use App\Models\User;

class Otp extends Component
{
  public $email;
  public $otp1;
  public $otp2;
  public $otp3;
  public $otp4;
  public $otp5;
  public $otp6;

  public function mount()
  {
    $this->email = request()->query('email', null);
  }

  public function verify()
  {
    $code = ($this->otp1 ?? '') . ($this->otp2 ?? '') . ($this->otp3 ?? '') . ($this->otp4 ?? '') . ($this->otp5 ?? '') . ($this->otp6 ?? '');

    if (! $this->email) {
      $this->addError('email', 'Email not provided');
      return;
    }

    $cached = Cache::get('otp_' . $this->email);

    if ($cached && (string) $cached === (string) $code) {
      $user = User::where('email', $this->email)->first();
      if ($user) {
        $user->email_verified_at = now();
        $user->save();
      }

      Cache::forget('otp_' . $this->email);
      $this->dispatch('otp-verified', ['email' => $this->email]);
    } else {
      $this->addError('otp', 'Invalid or expired code');
    }
  }

  public function render()
  {
     return view('livewire.pages.otp');
  }
}