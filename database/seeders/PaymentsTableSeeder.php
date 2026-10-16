<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PaymentsTableSeeder extends Seeder
{
    public function run(): void
    {
        $bookings = Booking::with('service')->get();

        foreach ($bookings as $booking) {
            $newPayment = new Payment();
            $newPayment->booking_id = $booking->id;
            $newPayment->stripe_session_id = 'cs_test_' . Str::random(24);
            $newPayment->amount_cents = $booking->service->deposit_cents;
            $newPayment->currency = 'eur';

            if ($booking->status === BookingStatus::Pending) {
                $newPayment->status = 'pending';
            } else {
                $newPayment->stripe_payment_intent_id = 'pi_test_' . Str::random(24);
                $newPayment->paid_at = $booking->created_at;

                if ($booking->status === BookingStatus::Cancelled) {
                    $newPayment->status = 'refunded';
                    $newPayment->refunded_at = $booking->cancelled_at;
                } else {
                    $newPayment->status = 'paid';
                }
            }

            $newPayment->save();
        }
    }
}
