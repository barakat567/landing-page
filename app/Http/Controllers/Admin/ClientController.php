<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::all();
        return view('admin.clients.index', compact('clients'));
    }

    public function store(Request $request)
    {
        $client = new Client();
        $client->name = $request->name;

        if ($request->hasFile('logo')) {
            $client->logo = $request->file('logo')->store('clients', 'public');
        }

        $client->save();
        return redirect()->back()->with('success', 'Client added successfully!');
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);
        $client->name = $request->name;

        if ($request->hasFile('logo')) {
            $client->logo = $request->file('logo')->store('clients', 'public');
        }

        $client->save();
        return redirect()->back()->with('success', 'Client updated successfully!');
    }

    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        if ($client->logo) Storage::disk('public')->delete($client->logo);
        $client->delete();

        return redirect()->back()->with('success', 'Client deleted successfully!');
    }
}
