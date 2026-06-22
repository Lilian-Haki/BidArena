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
<body>
<!-- BEGIN: MainContent -->
<main class="flex-1 container mx-auto px-4 py-12 flex justify-center">
<div class="max-w-4xl w-full bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-12" data-purpose="setup-form-container">
<h1 class="text-2xl font-bold text-gray-700 mb-10">Complete Account Setup</h1>
<form class="space-y-6">
<!-- Name Row -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="input-group">
<div class="relative border bg-gray-100 border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="username">First Name</label>
<input class="block w-full border-0 p-0 bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="username" name="username" placeholder="Your First Name" type="text"/>
</div>
</div>

<div class="input-group">
<div class="relative border bg-gray-100 border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="lastname">Last Name</label>
<input class="block w-full border-0 p-0 bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="lastname" name="lastname" placeholder="Your Last Name" type="text"/>
</div>
</div>
</div>  
<!-- Username Row -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="input-group">
<div class="relative border bg-gray-100 border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="username">Username</label>
<input class="block w-full border-0 p-0 bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="username" name="username" placeholder="Your username" type="text"/>
</div>
</div>
<div></div>
</div>
<!-- Email & Address Row -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="input-group">
<div class="relative bg-gray-100 border border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="email">Email</label>
<input class="block w-full border-0 p-0 bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="email" name="email" placeholder="Your email" type="email"/>
</div>
</div>
<div class="input-group">
<div class="relative bg-gray-100 border border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="address">Physical Address</label>
<input class="block w-full border-0 p-0 bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="address" name="address" placeholder="Your address" type="text"/>
</div>
</div></div>
<!-- Company Row -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="input-group">
<div class="relative bg-gray-100 border border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="company">Company</label>
<input class="block w-full border-0 p-0 bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="company" name="company" placeholder="Your Company (Optional)" type="text"/>
</div>
</div>
<div></div>
</div>
<!-- Phone Number Section -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="flex gap-2 items-center">
<!-- Country Code -->
<div class="w-1/3 ">
<label class="input-label invisible">Code</label>
<div class="relative bg-gray-100 border border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<div>
<img alt="Kenya Flag" class="w-5 h-auto" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBa_U1naaRROwE4vGp9g8FLGtb6FvkW3z6sGfxgcgaIQf7lw1pYndEKYe_S-ODBqGqVLd1rapCIBSfdFYHz0VOP2y4YyEPsRo0C_M3Iu-LAdDyZw3t87uUGahzs8GmOKv8utjOdnDgUjrUntyL9PZt6fIa93yw3tLR5eBpKYowjCFlrc2hRjOcbno2UP5mZXPeVVFdUhMxx4bOcDkZ5NYzGD8bptYYRILhyOysxewdxRdHnl4Oj0TAbW2DBsjJtzGjxZMkR42aLBuY"/>
</div>
<select class="border-none bg-transparent pl-10 pr-4 py-2 w-full text-sm focus:ring-0" id="country-code" name="country-code">
<option>+254</option>
</select>
</div>
</div>
<!-- Phone Input -->
<div class=" input-group">
<div class="relative border bg-gray-100 border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="phone">Phone Number</label>
<input class="block w-full border-0 p-0 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="phone" name="phone" placeholder="712345678" type="tel"/>
</div>
</div>
</div>
<div></div>
</div>
<!-- Interest Select -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="flex flex-col gap-1">
<label class="input-label">I'm Interested In</label>
<select class="w-full bg-[#F3F4F6] border-none rounded-md px-4 py-3 text-sm focus:ring-2 focus:ring-brand-teal;
     appearance-none bg-[url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23666%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-1２.9%２０5．4A17．6％２０17．6％２０0％２０0％２０8２．２c０％２０5％２０1．8％２０9．3％２０5．4％２０1２８％２０1２7．9c3．6％２０3．6％２０7．8％２０5．4％２０1２．8％２０5．4s9．₂-1．8％２０1１．8-5．4L₂87％２０95c3．5-3．5％２０5．4-7．8％２０5．4-1₂．8％２０0-5-1．9-9．₂-5．5-1₂．8z％２０/％３Ｅ％３C／svg％３E')] bg-[length:1₂px_1₂px] bg-[right_1rem_center] bg-no-repeat">
<option value="">Select</option>
<option value="automotive">Automotive</option>
<option value="real-estate">Real Estate</option>
<option value="machinery">Machinery</option>
</select>
</div>
</div>
<!-- Marketing Consent -->
<div class="pt-8 space-y-4">
<p class="text-sm font-bold text-gray-700 text-center">Please give your consent for electronic marketing communications</p>
<div class="flex flex-col items-center gap-3">
<label class="flex items-center gap-3 cursor-pointer text-sm text-gray-600">
<input class="w-5 h-5 text-brand-teal focus:ring-brand-teal border-gray-300" name="marketing" type="radio"/>
<span>Yes, I would like to receive electronic marketing communications</span>
</label>
<label class="flex items-center gap-3 cursor-pointer text-sm text-gray-600">
<input class="w-5 h-5 text-brand-teal focus:ring-brand-teal border-gray-300" name="marketing" type="radio"/>
<span>No, please do not send any electronic marketing communications</span>
</label>
</div>
</div>
<!-- Consent Footer Box -->
<div class="mt-12 bg-gray-100 rounded-lg p-8 flex flex-col items-center text-center">
<p class="text-[11px] text-gray-500 max-w-2xl mb-8 leading-relaxed">
            By clicking the "I Agree to the User Agreement" button, you are bound to the <a class="underline font-medium" href="#">User Agreement</a>. If you disagree with the terms and conditions of this User Agreement, you may not complete your account registration, gain access, or otherwise use the Sites or the Services.
          </p>
<div class="flex flex-wrap justify-center gap-4">
<button class="px-8 py-2 border border-brand-teal text-brand-teal rounded text-sm font-semibold hover:bg-[#9cd0e2]  hover:text-white transition-colors" type="">I Disagree</button>
<button class="px-8 py-2 bg-[#0e5d7a]  text-white rounded text-sm font-semibold hover:bg-[#9cd0e2] hover:text-white transition-colors" type="">I Agree to the user Agreement</button>
</div>
</div>
</form>
</div>
</main>
<!-- END: MainContent -->
</body></html>
</div>