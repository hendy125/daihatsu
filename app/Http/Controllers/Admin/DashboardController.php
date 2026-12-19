<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Lead;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', ['leads' => Lead::latest('id')->paginate(20)]);
    }

    public function updateLead(Request $request, Lead $lead)
    {
        $lead->update($request->validate(['status' => ['required', Rule::in(array_keys(Lead::STATUSES))]]));

        return back()->with('ok', 'Status prospek diperbarui.');
    }

    public function destroyLead(Lead $lead)
    {
        $lead->delete();

        return back()->with('ok', 'Prospek dihapus.');
    }

    public function deliveries()
    {
        return view('admin.deliveries', ['deliveries' => Delivery::latest('id')->get()]);
    }

    public function storeDelivery(Request $request)
    {
        $data = $request->validate([
            'caption' => ['required', 'string', 'max:150'],
            'delivered_at' => ['nullable', 'date'],
            'photo' => ['required', ...ImageUploader::RULES],
        ]);
        Delivery::create([...$data, 'photo' => ImageUploader::store($request->file('photo'), 'deliveries', 1200)]);

        return back()->with('ok', 'Foto serah terima ditambahkan.');
    }

    public function destroyDelivery(Delivery $delivery)
    {
        ImageUploader::delete($delivery->photo);
        $delivery->delete();

        return back()->with('ok', 'Foto dihapus.');
    }
}
