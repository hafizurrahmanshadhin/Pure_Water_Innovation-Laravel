<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class ContactController extends Controller {
    /**
     * Display the list of contacts.
     *
     * @param Request $request
     * @return View|JsonResponse
     */
    public function index(Request $request): JsonResponse | View {
        if ($request->ajax()) {
            $data = Contact::with(['photoGalleries'])->latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('name', function ($data) {
                    return $data->firstName . ' ' . $data->lastName;
                })
                ->addColumn('address', function ($data) {
                    return $data->house_address . ' ' . $data->city . ' ' . $data->postal_code;
                })
                ->addColumn('interested_in', function ($data) {
                    //! Convert interested_in JSON data to a list format
                    if (!empty($data->interested_in)) {
                        $interestedInArray = json_decode($data->interested_in, true);
                        return '<ul style="list-style-type: disc; padding-left: 20px;"><li>' . implode('</li><li>', $interestedInArray) . '</li></ul>';
                    }
                    return '';
                })
                ->addColumn('problems', function ($data) {
                    //! Convert problems JSON data to a list format
                    if (!empty($data->problems)) {
                        $problemsArray = json_decode($data->problems, true);
                        return '<ul style="list-style-type: disc; padding-left: 20px;"><li>' . implode('</li><li>', $problemsArray) . '</li></ul>';
                    }
                    return '';
                })
                ->addColumn('appointment_schedule', function ($data) {
                    return Carbon::parse($data->appointment_schedule)->format('d M Y, h:i A');
                })
                ->addColumn('status', function ($data) {
                    $backgroundColor  = $data->status == "active" ? '#4CAF50' : '#ccc';
                    $sliderTranslateX = $data->status == "active" ? '26px' : '2px';
                    $sliderStyles     = "position: absolute; top: 2px; left: 2px; width: 20px; height: 20px; background-color: white; border-radius: 50%; transition: transform 0.3s ease; transform: translateX($sliderTranslateX);";

                    $status = '<div class="form-check form-switch" style="margin-left:40px; position: relative; width: 50px; height: 24px; background-color: ' . $backgroundColor . '; border-radius: 12px; transition: background-color 0.3s ease; cursor: pointer;">';
                    $status .= '<input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status" style="position: absolute; width: 100%; height: 100%; opacity: 0; z-index: 2; cursor: pointer;">';
                    $status .= '<span style="' . $sliderStyles . '"></span>';
                    $status .= '<label for="customSwitch' . $data->id . '" class="form-check-label" style="margin-left: 10px;"></label>';
                    $status .= '</div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="#" type="button" onclick="showContactDetails(' . $data->id . ')" class="btn btn-info fs-14 text-white view-icn" title="View">
                                    <i class="fe fe-eye"></i>
                                </a>
                                <a href="#" type="button" onclick="showDeleteConfirm(' . $data->id . ')" class="btn btn-danger fs-14 text-white delete-icn" title="Delete">
                                    <i class="fe fe-trash"></i>
                                </a>
                            </div>';
                })

                ->rawColumns(['name', 'address', 'interested_in', 'problems', 'appointment_schedule', 'status', 'action'])
                ->make();
        }
        return view('backend.layouts.contacts.index');
    }

    /**
     * Display the specified contact.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse {
        $contact = Contact::with('photoGalleries')->findOrFail($id);
        return response()->json($contact);
    }

    /**
     * Change the status of the specified resource.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function status(int $id): JsonResponse {
        $data = Contact::findOrFail($id);
        if ($data->status == 'active') {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse {
        $data = Contact::findOrFail($id);
        $data->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }
}
