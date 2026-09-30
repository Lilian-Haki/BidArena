<?php

namespace App\Livewire;

use App\Models\Listings;
use App\Mail\ViewingCalendarInvite;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Property extends Component
{
  public Listings $listing;

  public array $similarListings = [];

  public bool $showViewingModal = false;

  public bool $showViewingEmailModal = false;

  public int $calendarMonthOffset = 0;

  public ?string $viewingDate = null;

  public string $viewingEmail = '';

  public ?string $viewingConfirmation = null;

  public ?string $viewingConfirmationEmail = null;

  public function mount(?int $id = null): void
  {
    $this->listing = $id
      ? Listings::query()->findOrFail($id)
      : Listings::query()->firstOrFail();

    $this->similarListings = Listings::query()
      ->where('id', '!=', $this->listing->id)
      ->latest()
      ->limit(4)
      ->get()
      ->map(fn (Listings $listing): array => [
        'id' => $listing->id,
        'name' => $listing->name ?: 'Untitled Listing',
        'location' => $listing->location ?: 'Nairobi, Kenya',
        'image' => $listing->image ?: 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=900&q=80',
        'start_date' => $listing->start_date?->format('jS M, Y') ?: 'To be announced',
        'end_date' => $listing->end_date?->format('jS M, Y') ?: 'To be announced',
        'viewing_days' => $listing->viewing_days ?: 'Available',
      ])
      ->all();
  }

  public function openViewingModal(): void
  {
    $this->resetValidation('viewingDate');
    $this->calendarMonthOffset = 0;
    $this->viewingDate = null;
    $this->viewingConfirmation = null;
    $this->showViewingModal = true;
  }

  public function closeViewingModal(): void
  {
    $this->showViewingModal = false;
  }

  public function viewingDateRangeAvailable(): bool
  {
    return $this->listing->start_date !== null
      && $this->listing->end_date !== null
      && $this->listing->start_date->lte($this->listing->end_date);
  }

  public function calendarMonth(): Carbon
  {
    $month = $this->viewingDateRangeAvailable()
      ? $this->listing->start_date->copy()->startOfMonth()
      : today()->startOfMonth();

    return $month->addMonthsNoOverflow(max(0, $this->calendarMonthOffset));
  }

  public function calendarDays(): array
  {
    $month = $this->calendarMonth();
    $firstDay = $month->copy()->startOfWeek(Carbon::SUNDAY);
    $days = [];

    for ($offset = 0; $offset < 42; $offset++) {
      $date = $firstDay->copy()->addDays($offset);
      $days[] = [
        'date' => $date->toDateString(),
        'day' => $date->day,
        'in_month' => $date->month === $month->month,
        'available' => $this->isViewingDateAvailable($date->toDateString()),
      ];
    }

    return $days;
  }

  public function canGoToPreviousMonth(): bool
  {
    return $this->viewingDateRangeAvailable() && $this->calendarMonthOffset > 0;
  }

  public function canGoToNextMonth(): bool
  {
    return $this->viewingDateRangeAvailable()
      && $this->calendarMonth()->addMonthNoOverflow()->startOfMonth()
        ->lte($this->listing->end_date->copy()->startOfMonth());
  }

  public function previousCalendarMonth(): void
  {
    if ($this->canGoToPreviousMonth()) {
      $this->calendarMonthOffset--;
    }
  }

  public function nextCalendarMonth(): void
  {
    if ($this->canGoToNextMonth()) {
      $this->calendarMonthOffset++;
    }
  }

  public function selectViewingDate(string $date): void
  {
    $this->resetValidation('viewingDate');

    if (! $this->isViewingDateAvailable($date)) {
      $this->addError('viewingDate', 'Choose a highlighted date within the available range.');

      return;
    }

    $this->viewingDate = $date;
  }

  public function confirmViewingDate(): void
  {
    if (! $this->viewingDate || ! $this->isViewingDateAvailable($this->viewingDate)) {
      $this->addError('viewingDate', 'Choose a highlighted date within the available range.');

      return;
    }

    $this->showViewingModal = false;
    $this->viewingEmail = '';
    $this->showViewingEmailModal = true;
  }

  public function scheduleViewing(): void
  {
    $validated = $this->validate([
      'viewingEmail' => ['required', 'email', 'max:255'],
    ]);

    if (! $this->viewingDate || ! $this->isViewingDateAvailable($this->viewingDate)) {
      $this->addError('viewingDate', 'Choose a date within the listing availability range.');

      return;
    }

    Mail::to($validated['viewingEmail'])->send(
      new ViewingCalendarInvite($this->listing, $this->viewingDate, $validated['viewingEmail']),
    );

    $this->viewingConfirmation = $this->viewingDate;
    $this->viewingConfirmationEmail = $validated['viewingEmail'];
    $this->showViewingEmailModal = false;
  }

  public function closeViewingEmailModal(): void
  {
    $this->showViewingEmailModal = false;
  }

  private function isViewingDateAvailable(string $date): bool
  {
    if (! $this->viewingDateRangeAvailable()) {
      return false;
    }

    try {
      $selectedDate = Carbon::createFromFormat('!Y-m-d', $date);
    } catch (\Throwable) {
      return false;
    }

    return $selectedDate !== false
      && $selectedDate->format('Y-m-d') === $date
      && $selectedDate->betweenIncluded(
        $this->listing->start_date->copy()->startOfDay(),
        $this->listing->end_date->copy()->startOfDay(),
      );
  }

    public function render()
    {
    return view('livewire.pages.property');
    }
}