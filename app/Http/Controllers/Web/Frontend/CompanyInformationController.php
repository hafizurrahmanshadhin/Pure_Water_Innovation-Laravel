<?php

namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CompanyInformation;
use App\Models\SystemSetting;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class CompanyInformationController extends Controller {
    /**
     * Display the company information page.
     *
     * @return View
     */
    public function index(): View {
        $settings           = SystemSetting::first();
        $companyInformation = CompanyInformation::where('user_id', auth()->id())->first();
        return view('auth.layouts.company-information', compact('settings', 'companyInformation'));
    }

    /**
     * Store or update the company information.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse {
        $validator = Validator::make($request->all(), [
            'companyName'          => 'required|string',
            'firstName'            => 'required|string|max:100|min:2',
            'lastName'             => 'required|string|max:100|min:2',
            'email'                => 'required|email|max:150|unique:company_information,email,' . auth()->id() . ',user_id',
            'phone_number'         => 'required|string|regex:/^[0-9]{10,15}$/',
            'vat_id_number'        => 'nullable|string',
            'city'                 => 'required|string|max:100|min:2',
            'postal_code'          => 'required|string|max:50|min:2',
            'house_address'        => 'required|string',
            'special_instructions' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            //* Check if a company information record exists for the user
            $companyInformation = CompanyInformation::where('user_id', auth()->id())->first();

            if ($companyInformation) {
                //! Update the existing record
                $companyInformation->update([
                    'companyName'          => $request->input('companyName'),
                    'firstName'            => $request->input('firstName'),
                    'lastName'             => $request->input('lastName'),
                    'email'                => $request->input('email'),
                    'phone_number'         => $request->input('phone_number'),
                    'vat_id_number'        => $request->input('vat_id_number'),
                    'city'                 => $request->input('city'),
                    'postal_code'          => $request->input('postal_code'),
                    'house_address'        => $request->input('house_address'),
                    'special_instructions' => $request->input('special_instructions'),
                ]);
            } else {
                //! Create a new record
                CompanyInformation::create([
                    'user_id'              => auth()->id(),
                    'companyName'          => $request->input('companyName'),
                    'firstName'            => $request->input('firstName'),
                    'lastName'             => $request->input('lastName'),
                    'email'                => $request->input('email'),
                    'phone_number'         => $request->input('phone_number'),
                    'vat_id_number'        => $request->input('vat_id_number'),
                    'city'                 => $request->input('city'),
                    'postal_code'          => $request->input('postal_code'),
                    'house_address'        => $request->input('house_address'),
                    'special_instructions' => $request->input('special_instructions'),
                ]);
            }

            return redirect()->route('dashboard')->with('t-success', 'Company information saved successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }
}
