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
<title>Login - Agile Bid Hub</title>
<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              light: '#f8fafc',
              DEFAULT: '#1a7fa2',
              dark: '#135e78',
            }
          }
        }
      }
    }
  </script>
<style data-purpose="custom-typography">
    body {
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }
  </style>
<style data-purpose="ui-elements">
    .nav-tab-active {
      border-bottom: 3px solid #1a7fa2;
      color: #1a7fa2;
      font-weight: 600;
    }
    .input-group label {
      font-size: 0.75rem;
      color: #64748b;
      margin-bottom: 0.25rem;
      display: block;
    }
    .footer-heading {
      color: #ffffff;
      font-weight: 700;
      margin-bottom: 1rem;
    }
    .footer-link {
      color: #e2e8f0;
      font-size: 18px;
      margin-bottom: 0.5rem;
      display: block;
      transition: color 0.2s;
    }
    .footer-link:hover {
      color: #ffffff;
    }
  </style>
</head>

<x-subheader></x-subheader>
<x-header></x-header>
<x-categories></x-categories>

<body class="bg-gray-50 flex flex-col min-h-screen">
<!-- BEGIN: MainContent -->
<main class="flex-grow flex flex-col items-center py-28 px-4 mb-">
<!-- Login Card Container -->
<section class="w-full max-w-lg bg-white rounded-3xl border border-gray-200 shadow-sm p-8 mb-8" data-purpose="login-card">
<div class="mb-8">
<h1 class="text-3xl font-normal text-gray-800 mb-2">Hello there,</h1>
<p class="text-sm text-gray-600">Sign in now for great values at Agile BidHub</p>
</div>
<!-- Form Inputs -->
<form wire:submit.prevent="login" class="space-y-4">
<div class="input-group">
<div class="relative border border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="username">Username</label>
<input wire:model.defer="username" class="block w-full border-0 p-0 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="username" name="username" placeholder="Your username or email" type="text"/>
</div>
</div>
<div class="input-group">
<div class="relative border border-gray-300 rounded-lg p-3 focus-within:border-brand focus-within:ring-1 focus-within:ring-brand">
<label for="password">Password</label>
<input wire:model.defer="password" class="block w-full border-0 p-0 text-gray-900 placeholder-gray-400 focus:ring-0 sm:text-sm" id="password" name="password" placeholder="Enter Password" type="password"/>
</div>
</div>
<div class="flex items-center">
<input class="h-4 w-4 text-brand focus:ring-brand border-gray-300 rounded" id="stay-signed-in" type="checkbox"/>
<label class="ml-2 block text-sm text-gray-700" for="stay-signed-in">Stay signed In</label>
</div>
<button class="w-full bg-brand text-white py-3 rounded-lg font-bold text-lg hover:bg-brand-dark transition-colors shadow-md" type="submit">
          Sign In
        </button>
<div class="text-center pt-2">
<p class="text-sm text-gray-500">
            Forgot your <a class="text-brand hover:underline" href="#">username</a> or <a class="text-brand hover:underline" href="#">password</a>?
          </p>
</div>
</form>
</section>
<!-- Register CTA -->
<div class="w-full max-w-md text-center">
<h2 class="text-xl font-bold text-gray-800 mb-4">Don't have an account?</h2>
<a class="block w-full border border-gray-300 py-3 rounded-md text-brand font-semibold hover:bg-gray-200 transition-colors" href="/register" wire:navigate>
        Register
      </a>
</div>
</main>
<!-- END: MainContent -->
<script>
  window.addEventListener('login-success', function (e) {
    // Redirect to home or reload to show authenticated state
    window.location.href = '/';
  });
</script>
</body>
<x-footer></x-footer>
</html>
</div>