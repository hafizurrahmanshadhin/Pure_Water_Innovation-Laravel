<?php

namespace App\Http\Controllers\Web\Frontend;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\PartnerLevel;
use App\Models\SystemSetting;
use App\Models\User;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ProfileController extends Controller {
    /**
     * Display the user's profile page.
     *
     * @return View
     */
    public function index(): View {
        $data = PartnerLevel::where('status', 'active')->whereNull('deleted_at')->get();
        return view('frontend.layouts.profile.index', compact('data'));
    }

    /**
     * Edit the user's profile.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function EditProfile(Request $request): RedirectResponse {
        $validator = Validator::make($request->all(), [
            'fullName'    => 'nullable|string|max:255|regex:/^[\pL\s]+$/u',
            'phoneNumber' => 'nullable|string|regex:/^[0-9]{10,15}$/',
            'address'     => 'nullable|string|max:500',
            'avatar'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            $user              = User::find(auth()->user()->id);
            $user->fullName    = $request->fullName;
            $user->phoneNumber = $request->phoneNumber;
            $user->address     = $request->address;

            if ($request->hasFile('avatar')) {
                //* Delete the old avatar if it exists
                if ($user->avatar) {
                    Helper::fileDelete(public_path($user->avatar));
                }

                //* Upload the new avatar
                $avatarPath   = Helper::fileUpload($request->file('avatar'), 'avatars', $user->id . '_avatar' . time());
                $user->avatar = $avatarPath;
            }

            $user->save();
            return redirect()->back()->with('t-success', 'Profile updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    /**
     * Show the partnership details.
     *
     * @return View
     */
    public function ShowPartnershipDetails(): View {
        $data     = PartnerLevel::where('status', 'active')->whereNull('deleted_at')->get();
        $settings = SystemSetting::whereNull('deleted_at')->first();
        return view('frontend.layouts.partner-details.index', compact('settings', 'data'));
    }
}
