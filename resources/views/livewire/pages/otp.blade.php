<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>
<div>
<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>OTP Verification - Bid Hub</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<style data-purpose="custom-styling">
    /* Custom font-family or specific colors not easily available in standard Tailwind */
    body {
      font-family: 'Inter', sans-serif;
    }
    .otp-input {
      width: 50px;
      height: 60px;
      text-align: center;
      font-size: 1.5rem;
      border: 1px solid #cbd5e1;
      border-radius: 4px;
    }
    .active-nav-link {
      border-bottom: 3px solid #1e293b;
      color: #1e293b;
    }
  </style>
</head>
<x-subheader></x-subheader>
<x-header></x-header>
<x-categories></x-categories>
<body class="flex flex-col min-h-screen">
<!-- BEGIN: OTPVerificationSection -->
<main class="flex-grow flex items-center justify-center p-8 bg-gray-50">
<div class="bg-white p-40 rounded-2xl shadow-sm border border-gray-100 max-w-2xl w-full text-center" data-purpose="otp-card">
<h1 class="text-2xl font-semibold text-gray-700 mb-10">Enter 6-digit OTP</h1>
<!-- OTP Input Boxes -->
<form wire:submit.prevent="verify">
  <div class="flex justify-center gap-3 mb-6">
    <input wire:model.defer="otp1" class="otp-input focus:ring-2 focus:ring-blue-500 outline-none" id="otp-1" maxlength="1" type="text"/>
    <input wire:model.defer="otp2" class="otp-input focus:ring-2 focus:ring-blue-500 outline-none" id="otp-2" maxlength="1" type="text"/>
    <input wire:model.defer="otp3" class="otp-input focus:ring-2 focus:ring-blue-500 outline-none" id="otp-3" maxlength="1" type="text"/>
    <input wire:model.defer="otp4" class="otp-input focus:ring-2 focus:ring-blue-500 outline-none" id="otp-4" maxlength="1" type="text"/>
    <input wire:model.defer="otp5" class="otp-input focus:ring-2 focus:ring-blue-500 outline-none" id="otp-5" maxlength="1" type="text"/>
    <input wire:model.defer="otp6" class="otp-input focus:ring-2 focus:ring-blue-500 outline-none" id="otp-6" maxlength="1" type="text"/>
  </div>
  @error('otp') <div class="text-red-600 mb-4">{{ $message }}</div> @enderror
  <div class="text-center pt-20">
    <button class="bg-[#106e9b] text-white px-10 py-3 rounded text-sm font-semibold hover:bg-blue-800 transition shadow-md" type="submit">
      Confirm Account
    </button>
  </div>
</form>
</div>
</main>
<!-- END: OTPVerificationSection -->
<!-- BEGIN: MainFooter -->
<!-- END: MainFooter -->
<script data-purpose="otp-focus-handling">
    // Script to auto-focus next input box in OTP sequence
    const inputs = document.querySelectorAll('.otp-input');
    inputs.forEach((input, index) => {
      input.addEventListener('input', (e) => {
        if (e.target.value.length === 1 && index < inputs.length - 1) {
          inputs[index + 1].focus();
        }
      });

      input.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && e.target.value.length === 0 && index > 0) {
          inputs[index - 1].focus();
        }
      });
    });
  </script>
  <script>
    window.addEventListener('otp-verified', function (e) {
      // OTP verified successfully — redirect to login or home
      window.location.href = '/login';
    });
  </script>
</body>
<x-footer></x-footer>
</html>
</div>