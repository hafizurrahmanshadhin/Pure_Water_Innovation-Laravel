<?php

namespace App\Http\Controllers\Web\Backend;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\FabricationTechnology;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class FabricationTechnologyController extends Controller {
    /**
     * Display the Fabrication Technology Page.
     *
     * @return View
     */
    public function index(): View {
        $fabricationTechnology = FabricationTechnology::latest('id')->first();
        return view('backend.layouts.fabrication-technology.index', compact('fabricationTechnology'));
    }

    /**
     * Update Fabrication Technology Details.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function update(Request $request): RedirectResponse {
        $validator = Validator::make($request->all(), [
            'video'        => 'nullable|mimetypes:video/mp4,video/mpeg,video/quicktime,video/x-msvideo,video/x-ms-wmv,video/x-flv,video/x-matroska,video/3gpp,video/ogg|max:102400',
            'description'  => 'nullable|string',
            'remove_video' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $fabricationTechnology              = FabricationTechnology::firstOrNew();
            $fabricationTechnology->description = $request->description;

            //* Handle video removal
            if ($request->boolean('remove_video')) {
                if ($fabricationTechnology->video) {
                    Helper::fileDelete(public_path($fabricationTechnology->video));
                    $fabricationTechnology->video = null;
                }
            } elseif ($request->hasFile('video')) {
                if ($fabricationTechnology->video) {
                    Helper::fileDelete(public_path($fabricationTechnology->video));
                }
                $fabricationTechnology->video = Helper::fileUpload(
                    $request->file('video'),
                    'fabrication-technology',
                    $fabricationTechnology->video
                );
            }
            $fabricationTechnology->save();

            return back()->with('t-success', 'Updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }
}
