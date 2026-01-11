<?php
namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Mail\CarEmail;
use Illuminate\Support\Facades\Mail;

class CarController extends Controller
{

    public function index()
    {
        $cars = Car::latest()->paginate(12);
        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        return view('cars.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'price' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'color' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'transmission' => 'required|string|max:255',
            'fuel_type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:available,sold,pending',
        ]);

        Car::create($validated);
        return redirect()->route('cars.index')->with('success', 'Car added successfully!');
    }

    public function show(Car $car)
    {
        return view('cars.show', compact('car'));
    }

    public function edit(Car $car)
    {
        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'price' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'color' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'transmission' => 'required|string|max:255',
            'fuel_type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:available,sold,pending',
        ]);

        $car->update($validated);
        return redirect()->route('cars.index')->with('success', 'Car updated successfully!');
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return redirect()->route('cars.index')->with('success', 'Car deleted successfully!');
    }

    public function emailForm(Car $car)
    {
        $customers = Customer::all();
        return view('cars.email', compact('car', 'customers'));
    }

    public function sendEmail(Request $request, Car $car)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $customer = Customer::findOrFail($request->customer_id);

        try {
            Mail::to($customer->email)->send(new CarEmail($car, $request->subject, $request->message));

            return redirect()->route('cars.show', $car)
                ->with('success', 'Email sent successfully to ' . $customer->email);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to send email: ' . $e->getMessage());
        }
    }
}
