<?php

namespace App\Http\Controllers\Web\Backend;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class AboutUsController extends Controller {
    /**
     * Display the About Us Page.
     *
     * @return View
     */
    public function index(): View {
        $aboutUs = AboutUs::latest('id')->first();
        return view('backend.layouts.about-us.index', compact('aboutUs'));
    }

    /**
     * Update About Us Details.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function update(Request $request): RedirectResponse {
        $validator = Validator::make($request->all(), [
            'name'             => 'nullable|string|max:150',
            'signature'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'company_name'     => 'nullable|string|max:150',
            'designation'      => 'nullable|string|max:150',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'description'      => 'nullable|string',
            'remove_signature' => 'nullable|boolean',
            'remove_image'     => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $aboutUs               = AboutUs::firstOrNew();
            $aboutUs->name         = $request->name;
            $aboutUs->company_name = $request->company_name;
            $aboutUs->designation  = $request->designation;
            $aboutUs->description  = $request->description;

            //* Handle signature removal
            if ($request->boolean('remove_signature')) {
                if ($aboutUs->signature) {
                    Helper::fileDelete(public_path($aboutUs->signature));
                    $aboutUs->signature = null;
                }
            } elseif ($request->hasFile('signature')) {
                if ($aboutUs->signature) {
                    Helper::fileDelete(public_path($aboutUs->signature));
                }
                $aboutUs->signature = Helper::fileUpload($request->file('signature'), 'Signature', $aboutUs->signature);
            }

            //* Handle image removal
            if ($request->boolean('remove_image')) {
                if ($aboutUs->image) {
                    Helper::fileDelete(public_path($aboutUs->image));
                    $aboutUs->image = null;
                }
            } elseif ($request->hasFile('image')) {
                if ($aboutUs->image) {
                    Helper::fileDelete(public_path($aboutUs->image));
                }
                $aboutUs->image = Helper::fileUpload($request->file('image'), 'About_Us_Image', $aboutUs->image);
            }

            $aboutUs->save();
            return back()->with('t-success', 'Updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }
}
