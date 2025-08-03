<?php

namespace App\Http\Controllers\Web\Frontend;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\PhotoGallery;
use App\Models\SystemSetting;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ContactController extends Controller {
    /**
     * Display the contact us page.
     *
     * @return View
     */
    public function index(): View {
        $support = SystemSetting::whereNull('deleted_at')->first();
        return view('frontend.layouts.contact.index', compact('support'));
    }

    /**
     * Store a newly created contact in storage.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse {
        $validator = Validator::make($request->all(), [
            'firstName'            => 'required|string|max:100',
            'lastName'             => 'required|string|max:100',
            'email'                => 'required|string|email|max:150|unique:contacts',
            'phone_number'         => 'required|string|max:25',
            'city'                 => 'required|string|max:100',
            'postal_code'          => 'required|string|max:50',
            'house_address'        => 'required|string',
            'user_type'            => 'required|string',
            'property_consult'     => 'required|string|in:yes,no',
            'interested_in'        => 'required|array',
            'interested_in.*'      => 'string',
            'problems'             => 'required|array',
            'problems.*'           => 'string',
            'appointment_schedule' => 'required|date',
            'notes'                => 'nullable|string',
            'images'               => 'nullable|array',
            'images.*'             => 'image|mimes:jpg,jpeg,png,gif,svg,webp|max:10240',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput()->with('t-error', 'Please correct the errors.');
        }

        try {
            $contact                       = new Contact();
            $contact->firstName            = $request->firstName;
            $contact->lastName             = $request->lastName;
            $contact->email                = $request->email;
            $contact->phone_number         = $request->phone_number;
            $contact->city                 = $request->city;
            $contact->postal_code          = $request->postal_code;
            $contact->house_address        = $request->house_address;
            $contact->user_type            = $request->user_type;
            $contact->property_consult     = $request->property_consult;
            $contact->interested_in        = json_encode($request->interested_in);
            $contact->problems             = json_encode($request->problems);
            $contact->appointment_schedule = $request->appointment_schedule;
            $contact->notes                = $request->notes;
            $contact->save();

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $key => $image) {
                    $imageName = ($key + 1) . '_' . time() . '_' . $image->getClientOriginalName();
                    $imagePath = Helper::fileUpload($image, 'contact', $imageName);

                    $contactImage             = new PhotoGallery();
                    $contactImage->contact_id = $contact->id;
                    $contactImage->image      = $imagePath;
                    $contactImage->save();
                }
            }

            return redirect()->back()->with('t-success', 'Contact created successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }
}
