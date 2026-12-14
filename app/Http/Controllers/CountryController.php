<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'country_code' => [
                'required',
                'string',
                'in:id,us,my,sg,ph,th,vn,jp,kr',
            ],
        ]);

        $countryCode = strtolower($validated['country_code']);

        $countries = config('regions.countries', []);

        if (!isset($countries[$countryCode])) {
            return back()->with('error', 'Negara tidak tersedia.');
        }

        $country = $countries[$countryCode];

        session([
            'country_code' => $countryCode,
            'locale' => $country['locale'],
        ]);

        return back()->with(
            'success',
            'Negara berhasil diubah ke ' . $country['name'] . '.'
        );
    }
}
