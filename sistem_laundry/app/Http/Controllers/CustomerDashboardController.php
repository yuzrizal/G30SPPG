<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class CustomerDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $pelanggan = $user->email_verified_at
            ? Pelanggan::where('email', $user->email)->first()
            : null;

        $kolom = ['nama' => 'Nama', 'email' => 'Email', 'telepon' => 'Telepon'];
        $belumDiisi = collect($kolom)
            ->filter(fn ($label, $field) => blank($pelanggan?->{$field}))
            ->values()
            ->all();

        return view('customer.dashboard', [
            'user' => $user,
            'pelanggan' => $pelanggan,
            'bergabung' => $pelanggan?->created_at,
            'belumDiisi' => $belumDiisi,
            'kelengkapan' => (int) round((count($kolom) - count($belumDiisi)) / count($kolom) * 100),
        ]);
    }
}