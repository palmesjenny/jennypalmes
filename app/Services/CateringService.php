<?php

namespace App\Services;

use App\Models\CateringEvent;
use App\Models\Client;
use App\Models\MenuPackage;
use App\Models\Venue;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CateringService
{
    // Format Philippine phone numbers
    private function formatPhone($phone)
    {
        $phone = preg_replace('/\D/', '', $phone);

        if (strlen($phone) === 11 && str_starts_with($phone, '0')) {
            $phone = '63'.substr($phone, 1);
        }

        if (strlen($phone) === 10) {
            $phone = '63'.$phone;
        }

        return '+'.$phone;
    }

    // Sanitize venue address
    private function cleanAddress($address)
    {
        $address = strip_tags($address);

        return trim(preg_replace('/\s+/', ' ', $address));
    }

    // Calculate total cost
    private function calculateTotal($guests, $price, $waiters, $rate)
    {
        return ($guests * $price) + ($waiters * $rate);
    }

    // Check waiter staffing ratio
    private function checkStaffing($guests, $waiters)
    {
        $minimumWaiters = (int) ceil($guests / CateringEvent::GUESTS_PER_WAITER);

        if ($waiters < $minimumWaiters) {
            throw ValidationException::withMessages([
                'extra_waiter_count' => "At least {$minimumWaiters} waiters are required for {$guests} guests.",
            ]);
        }
    }

    // Create catering event
    public function createEvent(array $data)
    {
        return DB::transaction(function () use ($data) {

            $package = MenuPackage::findOrFail($data['package_id']);

            $this->checkStaffing(
                $data['guest_count'],
                $data['extra_waiter_count']
            );

            $client = Client::create([
                'client_name' => trim($data['client_name']),
                'client_phone' => $this->formatPhone(
                    $data['client_phone']
                ),
            ]);

            $venue = Venue::create([
                'venue_address' => $this->cleanAddress(
                    $data['venue_address']
                ),
            ]);

            $total = $this->calculateTotal(
                $data['guest_count'],
                $package->per_head_cost,
                $data['extra_waiter_count'],
                $data['waiter_rate']
            );

            return CateringEvent::create([
                'booking_id' => $data['booking_id'],
                'client_id' => $client->client_id,
                'venue_id' => $venue->venue_id,
                'package_id' => $package->package_id,
                'event_date' => $data['event_date'],
                'guest_count' => $data['guest_count'],
                'extra_waiter_count' => $data['extra_waiter_count'],
                'waiter_rate' => $data['waiter_rate'],
                'total_event_cost' => $total,
                'deposit_amount' => $data['deposit_amount'] ?? 0,
            ]);
        });
    }

    // Update catering event
    public function updateEvent($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {

            $event = CateringEvent::findOrFail($id);

            $package = MenuPackage::findOrFail(
                $data['package_id'] ?? $event->package_id
            );

            $guests = $data['guest_count'] ?? $event->guest_count;
            $waiters = $data['extra_waiter_count']
                ?? $event->extra_waiter_count;

            $rate = $data['waiter_rate'] ?? $event->waiter_rate;

            $this->checkStaffing($guests, $waiters);

            if (isset($data['client_name']) ||
                isset($data['client_phone'])) {

                $clientData = [];

                if (isset($data['client_name'])) {
                    $clientData['client_name'] =
                        trim($data['client_name']);
                }

                if (isset($data['client_phone'])) {
                    $clientData['client_phone'] =
                        $this->formatPhone($data['client_phone']);
                }

                $event->client->update($clientData);
            }

            if (isset($data['venue_address'])) {
                $event->venue->update([
                    'venue_address' => $this->cleanAddress($data['venue_address']),
                ]);
            }

            $total = $this->calculateTotal(
                $guests,
                $package->per_head_cost,
                $waiters,
                $rate
            );

            $event->update([
                'package_id' => $package->package_id,
                'event_date' => $data['event_date']
                    ?? $event->event_date,
                'guest_count' => $guests,
                'extra_waiter_count' => $waiters,
                'waiter_rate' => $rate,
                'total_event_cost' => $total,
                'deposit_amount' => $data['deposit_amount']
                    ?? $event->deposit_amount,
            ]);

            return $event->load([
                'client',
                'venue',
                'menuPackage',
            ]);
        });
    }

    // Create menu package
    public function createPackage(array $data)
    {
        return DB::transaction(function () use ($data) {
            return MenuPackage::create([
                'menu_package_name' => trim($data['menu_package_name']),
                'per_head_cost' => $data['per_head_cost'],
            ]);
        });
    }

    // Update menu package
    public function updatePackage($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $package = MenuPackage::findOrFail($id);
            $package->update($data);

            return $package;
        });
    }
}
