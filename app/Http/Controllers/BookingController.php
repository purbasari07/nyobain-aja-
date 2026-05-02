<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $query = Booking::with(['user', 'vehicle', 'mechanic', 'transaction']);

        if (auth()->user()->role === 'customer') {
            $query->where('user_id', auth()->id());
        } elseif (auth()->user()->role === 'mekanik') {
            $query->where('mechanic_id', auth()->id());
        }

        $data = $query->get();
        return view('booking.index', compact('data'));
    }

    public function create()
    {
        $customers = User::where('role', 'customer')->get();
        $vehicles = Vehicle::with('customer')->get();
        $mechanics = User::where('role', 'mekanik')->get();
        $services = Service::all();

        $customer = null;
        if (auth()->user()->role === 'customer') {
            $customer = Customer::where('user_id', auth()->id())->first();
        }

        return view('booking.create', compact('customers', 'vehicles', 'mechanics', 'customer', 'services'));
    }

    public function store(Request $request)
    {
        $rules = [
            'vehicle_id'   => 'required',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
        ];

        if (auth()->user()->role === 'customer') {
            $checkCustomer = Customer::where('user_id', auth()->id())->first();
            if (!$checkCustomer || !$checkCustomer->no_hp) {
                $rules['no_hp'] = 'required|string|min:10|max:15';
            }
        }

        $request->validate($rules);

        $data = $request->all();
        
        if (auth()->user()->role === 'customer') {
            $data['user_id'] = auth()->id();
            $data['status'] = 'pending';
            $data['type']   = 'online';

            $customer = Customer::where('user_id', auth()->id())->first();
            if (!$customer) {
                $customer = Customer::create([
                    'user_id' => auth()->id(),
                    'nama' => auth()->user()->name,
                    'no_hp' => $request->no_hp
                ]);
            } elseif ($request->filled('no_hp')) {
                $customer->update(['no_hp' => $request->no_hp]);
            }
        } elseif (auth()->user()->role === 'mekanik') {
            $data['type'] = 'walk-in';
            $data['status'] = 'dikerjakan'; // Langsung dikerjakan jika walk-in
            $data['mechanic_id'] = auth()->id();
        }

        $booking = Booking::create($data);

        // Sync services if provided
        if ($request->has('services')) {
            $services = Service::find($request->services);
            $syncData = [];
            foreach ($services as $svc) {
                $syncData[$svc->id] = ['price' => $svc->harga];
            }
            $booking->services()->sync($syncData);
        }

        return redirect()->route('booking.index')->with('success', 'Booking berhasil dibuat');
    }

    public function show($id)
    {
        $booking = Booking::with(['user.customer', 'vehicle', 'mechanic', 'services'])->findOrFail($id);

        if (auth()->user()->role === 'customer' && $booking->user_id !== auth()->id()) {
            abort(403);
        }

        return view('booking.show', compact('booking'));
    }

    public function edit($id)
    {
        $booking = Booking::with('services')->findOrFail($id);

        if (auth()->user()->role === 'customer' && $booking->user_id !== auth()->id()) {
            abort(403);
        }

        $customers = User::where('role', 'customer')->get();
        $vehicles = Vehicle::all();
        $mechanics = User::where('role', 'mekanik')->get();
        $services = Service::all();

        return view('booking.edit', compact('booking', 'customers', 'vehicles', 'mechanics', 'services'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if (auth()->user()->role === 'customer' && $booking->user_id !== auth()->id()) {
            abort(403);
        }

        if (auth()->user()->role === 'mekanik') {
            $request->validate(['status' => 'required']);
            $booking->update(['status' => $request->status]);
        } elseif (auth()->user()->role === 'kasir') {
            $booking->update($request->all());
            
            // Kasir can update services
            if ($request->has('services')) {
                $services = Service::find($request->services);
                $syncData = [];
                foreach ($services as $svc) {
                    $syncData[$svc->id] = ['price' => $svc->harga];
                }
                $booking->services()->sync($syncData);
            }
        }

        return redirect()->route('booking.index')->with('success', 'Booking berhasil diupdate');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        if (auth()->user()->role === 'customer' && $booking->user_id !== auth()->id()) {
            abort(403);
        }
        $booking->delete();
        return redirect()->route('booking.index')->with('success', 'Booking berhasil dihapus');
    }
}