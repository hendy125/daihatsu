<?php

namespace App\Http\Controllers;

use App\Mail\LeadReceived;
use App\Models\Car;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class LeadController extends Controller
{
    public function create(Request $request)
    {
        return view('site.simulation', [
            'cars' => Car::active()->get(),
            'selected' => $request->query('unit'),
        ]);
    }

    public function store(Request $request)
    {
        // Honeypot: kolom tersembunyi ini hanya diisi bot.
        if ($request->filled('website')) {
            return redirect()->route('home');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^(\+?62|0)8[0-9\- ]{7,15}$/'],
            'car' => ['required', Rule::exists('cars', 'slug')->where('is_active', true)],
            'down_payment' => ['nullable', 'string', 'max:50'],
            'tenor' => ['nullable', Rule::in([12, 24, 36, 48, 60])],
            'test_drive_date' => ['nullable', 'date', 'after_or_equal:today'],
            'test_drive_time' => ['nullable', 'date_format:H:i'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $lead = Lead::create([
            ...collect($data)->except('car')->all(),
            'car_name' => Car::where('slug', $data['car'])->value('name'),
        ]);

        // Gagal kirim email tidak boleh menghalangi pengunjung menuju WhatsApp.
        rescue(fn () => Mail::to(content('email'))->send(new LeadReceived($lead)));

        return redirect()->away(wa_url(
            wa_text('wa_lead')."\n\n".$lead->summary()
        ));
    }
}
