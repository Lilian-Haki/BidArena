<?php

namespace Database\Seeders;

use App\Models\Listings;
use Illuminate\Database\Seeder;

class HomepageListingsSeeder extends Seeder
{
    public function run(): void
    {
        $today = today();
        $upcomingStart = $today->copy()->addDays(5);
        $secondUpcomingStart = $today->copy()->addDays(9);
        $endingSoon = $today->copy()->addDays(2);
        $secondEndingSoon = $today->copy()->addDays(4);
        $savedEnd = $today->copy()->addDays(12);
        $secondSavedEnd = $today->copy()->addDays(16);
        $trendingEnd = $today->copy()->addDays(7);

        $listings = [
            [
                'property_document' => 'DEMO-TRENDING-001',
                'name' => 'Contemporary Family Villa with Pool',
                'description' => 'A bright modern villa with a private pool, landscaped garden, and generous family living spaces.',
                'location' => 'Runda, Nairobi, Kenya',
                'image' => 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1200&q=80',
                'start_date' => $today,
                'end_date' => $trendingEnd,
                'reserve_price' => 'KES 32,000,000',
                'viewing_days' => 'Ends in '.$today->diffInDays($trendingEnd).' days',
                'status' => 'trending',
            ],
            [
                'property_document' => 'DEMO-TRENDING-002',
                'name' => 'Penthouse Apartment with City Views',
                'description' => 'A spacious penthouse featuring a wraparound balcony, secure parking, and panoramic city views.',
                'location' => 'Westlands, Nairobi, Kenya',
                'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80',
                'start_date' => $today,
                'end_date' => $trendingEnd,
                'reserve_price' => 'KES 21,500,000',
                'viewing_days' => 'Ends in '.$today->diffInDays($trendingEnd).' days',
                'status' => 'trending',
            ],
            [
                'property_document' => 'DEMO-TRENDING-003',
                'name' => 'Serviced Coastal Townhouse',
                'description' => 'A move-in-ready townhouse in a gated community, minutes from the beach and local amenities.',
                'location' => 'Nyali, Mombasa, Kenya',
                'image' => 'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1200&q=80',
                'start_date' => $today,
                'end_date' => $trendingEnd,
                'reserve_price' => 'KES 16,800,000',
                'viewing_days' => 'Ends in '.$today->diffInDays($trendingEnd).' days',
                'status' => 'trending',
            ],
            [
                'property_document' => 'DEMO-UPCOMING-001',
                'name' => 'Modern 4-Bedroom Home with Garden',
                'description' => 'A spacious family home with an enclosed garden, secure parking, and bright open-plan living areas.',
                'location' => 'Karen, Nairobi, Kenya',
                'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
                'start_date' => $upcomingStart,
                'end_date' => $upcomingStart->copy()->addDays(7),
                'reserve_price' => 'KES 18,500,000',
                'viewing_days' => 'Starts in '.$today->diffInDays($upcomingStart).' days',
                'status' => 'upcoming',
            ],
            [
                'property_document' => 'DEMO-UPCOMING-002',
                'name' => 'Three-Bedroom Townhouse near the Coast',
                'description' => 'A low-maintenance townhouse in a gated community, close to local shops and the beach.',
                'location' => 'Nyali, Mombasa, Kenya',
                'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80',
                'start_date' => $secondUpcomingStart,
                'end_date' => $secondUpcomingStart->copy()->addDays(6),
                'reserve_price' => 'KES 12,800,000',
                'viewing_days' => 'Starts in '.$today->diffInDays($secondUpcomingStart).' days',
                'status' => 'upcoming',
            ],
            [
                'property_document' => 'DEMO-ENDING-001',
                'name' => 'Corner-Plot Bungalow with Detached Garage',
                'description' => 'A well-kept bungalow on a generous corner plot, with mature trees and a detached garage.',
                'location' => 'Ruiru, Kiambu, Kenya',
                'image' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1200&q=80',
                'start_date' => $today->copy()->subDays(5),
                'end_date' => $endingSoon,
                'reserve_price' => 'KES 9,750,000',
                'viewing_days' => 'Ends in '.$today->diffInDays($endingSoon).' days',
                'status' => 'ending',
            ],
            [
                'property_document' => 'DEMO-ENDING-002',
                'name' => 'Serviced Apartment with Rooftop Views',
                'description' => 'A furnished apartment in a secure development with lift access and a shared rooftop terrace.',
                'location' => 'Kilimani, Nairobi, Kenya',
                'image' => 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1200&q=80',
                'start_date' => $today->copy()->subDays(3),
                'end_date' => $secondEndingSoon,
                'reserve_price' => 'KES 7,200,000',
                'viewing_days' => 'Ends in '.$today->diffInDays($secondEndingSoon).' days',
                'status' => 'ending',
            ],
            [
                'property_document' => 'DEMO-SAVED-001',
                'name' => 'Five-Acre Agricultural Land with Road Access',
                'description' => 'Productive agricultural land with road frontage, a reliable water source, and established boundary markers.',
                'location' => 'Nanyuki, Laikipia, Kenya',
                'image' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=80',
                'start_date' => $today->copy()->subDay(),
                'end_date' => $savedEnd,
                'reserve_price' => 'KES 6,400,000',
                'viewing_days' => 'Ends in '.$today->diffInDays($savedEnd).' days',
                'status' => 'saved',
            ],
            [
                'property_document' => 'DEMO-SAVED-002',
                'name' => 'Two-Bedroom Apartment near the University',
                'description' => 'A practical investment apartment near public transport, campus facilities, and everyday amenities.',
                'location' => 'Kahawa Wendani, Nairobi, Kenya',
                'image' => 'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1200&q=80',
                'start_date' => $today->copy()->subDay(),
                'end_date' => $secondSavedEnd,
                'reserve_price' => 'KES 4,850,000',
                'viewing_days' => 'Ends in '.$today->diffInDays($secondSavedEnd).' days',
                'status' => 'saved',
            ],
        ];

        foreach ($listings as $listing) {
            Listings::updateOrCreate(
                ['property_document' => $listing['property_document']],
                $listing,
            );
        }
    }
}