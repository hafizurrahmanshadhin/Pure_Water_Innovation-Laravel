<?php

namespace App\Http\Controllers\Web\Backend;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Mission;
use App\Models\MissionItem;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class MissionController extends Controller {
    /**
     * Display the Mission Page.
     *
     * @return View
     */
    public function index(): View {
        $mission = Mission::with('missionItems')->latest('id')->first();
        return view('backend.layouts.mission.index', compact('mission'));
    }

    /**
     * Update Mission Details.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function update(Request $request): RedirectResponse {
        $validator = Validator::make($request->all(), [
            'description'          => 'nullable|string',
            'image'                => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'remove_image'         => 'nullable|boolean',
            'titles.*'             => 'nullable|string|max:255',
            'short_descriptions.*' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $mission              = Mission::firstOrNew();
            $mission->description = $request->description;

            //* Handle image removal
            if ($request->boolean('remove_image')) {
                if ($mission->image) {
                    Helper::fileDelete(public_path($mission->image));
                    $mission->image = null;
                }
            } elseif ($request->hasFile('image')) {
                if ($mission->image) {
                    Helper::fileDelete(public_path($mission->image));
                }
                $mission->image = Helper::fileUpload($request->file('image'), 'Mission', $mission->image);
            }

            $mission->save();

            //! Remove existing mission items
            $mission->missionItems()->delete();

            //? Add new mission items
            foreach ($request->titles as $index => $title) {
                MissionItem::create([
                    'mission_id'        => $mission->id,
                    'title'             => $title,
                    'short_description' => $request->short_descriptions[$index],
                ]);
            }

            return redirect()->back()->with('t-success', 'Mission updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', 'An error occurred: ' . $e->getMessage());
        }
    }
}
