<?php

namespace App\Livewire;

use App\Models\Listings;
use Livewire\Component;

class Bid extends Component
{
  public ?Listings $listing = null;

  public bool $showBidModal = false;

  public string $bidAmount = '';

  public ?string $bidConfirmation = null;

  public function mount(?int $id = null): void
  {
    $this->listing = $id
      ? Listings::query()->findOrFail($id)
      : Listings::query()->first();
  }

  public function openBidModal(): void
  {
    $this->resetValidation('bidAmount');
    $this->bidAmount = '';
    $this->showBidModal = true;
  }

  public function closeBidModal(): void
  {
    $this->showBidModal = false;
  }

  public function confirmBidAmount(): void
  {
    $validated = $this->validate([
      'bidAmount' => ['required', 'numeric', 'gt:0'],
    ]);

    $this->bidConfirmation = number_format((float) $validated['bidAmount'], 2);
    $this->showBidModal = false;
  }

    public function render()
    {
    return view('livewire.pages.bid');
    }
}