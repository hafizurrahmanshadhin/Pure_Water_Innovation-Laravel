<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\PartnerLevel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class PartnerLevelController extends Controller {
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return View|JsonResponse
     */
    public function index(Request $request): View | JsonResponse {
        if ($request->ajax()) {
            $data = PartnerLevel::latest();
            return DataTables::of($data)
                ->addIndexColumn()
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
                                <a href="#" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal" onclick="editPartnerLevel(' . $data->id . ')">
                                    <i class="fe fe-edit"></i>
                                </a>

                                <a href="#" type="button" onclick="showDeleteConfirm(' . $data->id . ')" class="btn btn-danger fs-14 text-white delete-icn" title="Delete">
                                    <i class="fe fe-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('backend.layouts.partner-level.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse {
        $validated = $request->validate([
            'name'                => 'required|in:Bronze Partner,Silver Partner,Gold Partner,Platinum Partner',
            'min_units_sold'      => 'nullable|integer|min:0',
            'max_units_sold'      => 'nullable|integer|min:0',
            'discount_percentage' => 'required|integer|between:0,100',
        ]);

        $partnerLevel                      = new PartnerLevel();
        $partnerLevel->name                = $validated['name'];
        $partnerLevel->min_units_sold      = $validated['min_units_sold'];
        $partnerLevel->max_units_sold      = $validated['max_units_sold'];
        $partnerLevel->discount_percentage = $validated['discount_percentage'];
        $partnerLevel->save();

        return response()->json(['success' => true, 'message' => 'Partner level created successfully']);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function edit($id): JsonResponse {
        $partnerLevel = PartnerLevel::find($id);
        if ($partnerLevel) {
            return response()->json(['success' => true, 'data' => $partnerLevel]);
        } else {
            return response()->json(['success' => false, 'message' => 'Partner level not found']);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse {
        $validated = $request->validate([
            'name'                => 'required|in:Bronze Partner,Silver Partner,Gold Partner,Platinum Partner',
            'min_units_sold'      => 'nullable|integer|min:0',
            'max_units_sold'      => 'nullable|integer|min:0',
            'discount_percentage' => 'required|integer|between:0,100',
        ]);

        $partnerLevel = PartnerLevel::find($id);
        if ($partnerLevel) {
            $partnerLevel->name                = $validated['name'];
            $partnerLevel->min_units_sold      = $validated['min_units_sold'];
            $partnerLevel->max_units_sold      = $validated['max_units_sold'];
            $partnerLevel->discount_percentage = $validated['discount_percentage'];
            $partnerLevel->save();

            return response()->json(['success' => true, 'message' => 'Partner level updated successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Partner level not found']);
        }
    }

    /**
     * Update the status of the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function status(int $id): JsonResponse {
        $data = PartnerLevel::findOrFail($id);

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
    public function destroy($id): JsonResponse {
        $propertyType = PartnerLevel::find($id);
        if ($propertyType) {
            $propertyType->delete();
            return response()->json(['success' => true, 'message' => 'Property type deleted successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Property type not found']);
        }
    }
}
