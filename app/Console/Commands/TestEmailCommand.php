<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\CarEmail;
use App\Models\Car;

class TestEmailCommand extends Command
{
    protected $signature = 'email:test';
    protected $description = 'Test email functionality';

    public function handle()
    {
        $car = Car::first();
        if (!$car) {
            $this->error('No cars found. Please seed the database first.');
            return;
        }

        $this->info('Testing email to: ' . config('mail.from.address'));

        try {
            Mail::to(config('mail.from.address'))->send(new CarEmail($car, 'Test Email', 'This is a test email from the car shop.'));
            $this->info('Email sent successfully!');
        } catch (\Exception $e) {
            $this->error('Failed to send email: ' . $e->getMessage());
        }
    }
}
