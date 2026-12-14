<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.combo')]
class Register extends Component
{
    public function render()
    {
        return view('livewire.pages.register');
    }
};
?>
<div>

<!-- BEGIN: Custom Styles -->
<style data-purpose="typography">
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
<style data-purpose="layout-adjustments">
   
    .input-label {
      @apply text-[11px] font-semibold text-gray-500 uppercase tracking-wider ml-1;
    }
  </style>
<!-- END: Custom Styles -->
</head>
<x-subheader></x-subheader>
<x-header></x-header>
<x-categories></x-categories>
<body>

<!-- BEGIN: MainContent -->
<main class="flex-1 container mx-auto px-4 py-12 flex justify-center">
<div class="max-w-4xl w-full bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-12" data-purpose="setup-form-container">
<h1 class="text-2xl font-bold text-gray-700 mb-10">Complete Account Setup</h1>
<form wire:submit.prevent="register" class="space-y-6">
  @if ($errors->any())
    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded">
      <ul class="text-sm text-red-700 list-disc list-inside">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif
<!-- Name Row -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="input-group">
<div class="relative border bg-gray-100 border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="username">First Name</label>
<input wire:model.defer="first_name" class="block w-full border-0 p-0 bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="first_name" name="first_name" placeholder="Your First Name" type="text"/>
</div>
</div>

<div class="input-group">
<div class="relative border bg-gray-100 border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="lastname">Last Name</label>
<input wire:model.defer="last_name" class="block w-full border-0 p-0 bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="last_name" name="last_name" placeholder="Your Last Name" type="text"/>
</div>
</div>
</div>  
<!-- Username Row -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="input-group">
<div class="relative border bg-gray-100 border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="username">Username</label>
<input wire:model.defer="username" class="block w-full border-0 p-0 bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="username" name="username" placeholder="Your username" type="text"/>
</div>
</div>
<div></div>
</div>
<!-- Email & Address Row -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="input-group">
<div class="relative bg-gray-100 border border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="email">Email</label>
<input wire:model.defer="email" class="block w-full border-0 p-0 bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="email" name="email" placeholder="Your email" type="email"/>
</div>
</div>
<div class="input-group">
<div class="relative bg-gray-100 border border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="address">Physical Address</label>
<input wire:model.defer="address" class="block w-full border-0 p-0 bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="address" name="address" placeholder="Your address" type="text"/>
</div>
</div></div>
<!-- Company Row -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="input-group">
<div class="relative bg-gray-100 border border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="company">Company</label>
<input wire:model.defer="company" class="block w-full border-0 p-0 bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="company" name="company" placeholder="Your Company (Optional)" type="text"/>
</div>
</div>
<div></div>
</div>
<!-- Phone Number Section -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="flex gap-2 items-center">
<!-- Country Code -->
<div class="w-1/3 ">
<!-- <label class="input-label invisible">Code</label> -->
<div class="flex relative bg-gray-100 border border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<div>
<img alt="Kenya Flag" class="w-5 h-auto" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBa_U1naaRROwE4vGp9g8FLGtb6FvkW3z6sGfxgcgaIQf7lw1pYndEKYe_S-ODBqGqVLd1rapCIBSfdFYHz0VOP2y4YyEPsRo0C_M3Iu-LAdDyZw3t87uUGahzs8GmOKv8utjOdnDgUjrUntyL9PZt6fIa93yw3tLR5eBpKYowjCFlrc2hRjOcbno2UP5mZXPeVVFdUhMxx4bOcDkZ5NYzGD8bptYYRILhyOysxewdxRdHnl4Oj0TAbW2DBsjJtzGjxZMkR42aLBuY"/>
</div>
<select wire:model.defer="country_code" class="border-none bg-transparent pl-10 pr-4 py-2 w-full text-sm focus:ring-0" id="country-code" name="country-code">
<option>+254</option>
</select>
</div>
</div>
<!-- Phone Input -->
<div class=" input-group">
<div class="relative border bg-gray-100 border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="phone">Phone Number</label>
<input wire:model.defer="phone" class="block w-full border-0 p-0 text-gray-900 placeholder:bg-gray-100 placeholder-gray-400 focus:ring-0 sm:text-sm" id="phone" name="phone" placeholder="712345678" type="tel"/>
</div>
</div>
</div>
<div></div>
</div>
<!-- Interest Select -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="flex flex-col gap-1">
<label class="input-label">I'm Interested In</label>
<select wire:model.defer="interest" class="w-full bg-[#F3F4F6] border-none rounded-md px-4 py-3 text-sm focus:ring-2 focus:ring-brand-teal" aria-label="interest">
  <option value="">Select</option>
  <option value="automotive">Automotive</option>
  <option value="real-estate">Real Estate</option>
  <option value="machinery">Machinery</option>
</select>
</div>
</div>
<!-- Marketing Consent -->
<!-- Password Row -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
  <div class="input-group">
    <div class="relative bg-gray-100 border border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
      <label for="password">Password</label>
      <input wire:model.defer="password" class="block w-full border-0 p-0 text-gray-900 placeholder:bg-gray-100 placeholder-gray-400 focus:ring-0 sm:text-sm" id="password" name="password" placeholder="Choose a password" type="password"/>
    </div>
  </div>
  <div class="input-group">
    <div class="relative bg-gray-100 border border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
      <label for="password_confirmation">Confirm Password</label>
      <input wire:model.defer="password_confirmation" class="block w-full border-0 p-0 text-gray-900 placeholder:bg-gray-100 placeholder-gray-400 focus:ring-0 sm:text-sm" id="password_confirmation" name="password_confirmation" placeholder="Confirm password" type="password"/>
    </div>
  </div>
</div>
<div class="pt-8 space-y-4">
<p class="text-sm font-bold text-gray-700 text-center">Please give your consent for electronic marketing communications</p>
<div class="flex flex-col items-center gap-3">
<label class="flex items-center gap-3 cursor-pointer text-sm text-gray-600">
<input wire:model.defer="marketing" value="yes" class="w-5 h-5 text-brand-teal focus:ring-brand-teal border-gray-300" name="marketing" type="radio"/>
<span>Yes, I would like to receive electronic marketing communications</span>
</label>
<label class="flex items-center gap-3 cursor-pointer text-sm text-gray-600">
<input wire:model.defer="marketing" value="no" class="w-5 h-5 text-brand-teal focus:ring-brand-teal border-gray-300" name="marketing" type="radio"/>
<span>No, please do not send any electronic marketing communications</span>
</label>
</div>
</div>
<!-- Consent Footer Box -->
<div class="mt-12 bg-gray-100 rounded-lg p-8 flex flex-col items-center text-center">
<p class="text-[11px] text-gray-500 max-w-2xl mb-8 leading-relaxed">
            By clicking the "I Agree to the User Agreement" button, you are bound to the <a class="underline font-medium" href="{{ route('terms') }}" wire:navigate>User Agreement</a>. If you disagree with the terms and conditions of this User Agreement, you may not complete your account registration, gain access, or otherwise use the Sites or the Services.
          </p>
<div class="flex flex-wrap justify-center gap-4">
<button class="px-8 py-2 border border-brand-teal text-brand-teal rounded text-sm font-semibold hover:bg-[#9cd0e2]  hover:text-white transition-colors" type="button">I Disagree</button>
<button id="registerBtn" class="px-8 py-2 bg-[#0e5d7a]  text-white rounded text-sm font-semibold hover:bg-[#9cd0e2] hover:text-white transition-colors" type="submit">I Agree to the user Agreement</button>
</div>
</div>
</form>
</div>
</main>
<!-- END: MainContent -->

<!-- OTP Sent Modal -->
<div id="otpModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
  <div class="bg-white rounded-2xl p-8 max-w-lg w-full text-center shadow-lg m-4">
    <h2 class="text-2xl font-semibold text-gray-700 mb-6">An OTP has been sent to your email</h2>
    <div class="mx-auto mb-6">
      <img src="{{ asset('assets/images/Frame.svg') }}" alt="OTP sent" class="mx-auto w-64 h-auto" />
    </div>
    <button id="verifyBtn" class="px-6 py-3 bg-[#0e5d7a] text-white rounded text-sm font-semibold hover:bg-[#0b485c] transition-colors">Verify Email</button>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('otpModal');
  const verifyBtn = document.getElementById('verifyBtn');

  function showModalAndRedirect(email) {
    modal.classList.remove('hidden');
    setTimeout(() => {
      modal.classList.add('hidden');
      const target = '/otp' + (email ? '?email=' + encodeURIComponent(email) : '');
      window.location.href = target;
    }, 1400);
  }

  // Listen for Livewire/browser event dispatched after OTP is generated
  window.addEventListener('otp-sent', function (e) {
    const detail = e?.detail ?? null;
    let email = null;

    if (detail) {
      if (detail.email) {
        email = detail.email;
      } else if (Array.isArray(detail) && detail.length > 0) {
        const first = detail[0];
        if (first && first.email) {
          email = first.email;
        } else if (typeof detail[0] === 'string') {
          email = detail[0];
        }
      }
    }

    showModalAndRedirect(email);
  });

  if (verifyBtn) {
    verifyBtn.addEventListener('click', function () {
      window.location.href = '/otp';
    });
  }
});
</script>

</body>
<x-footer></x-footer>
</html>
</div>