<?php

namespace App\Http\Controllers\Web\Backend;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\PhotoGallery;
use App\Models\Product;
use App\Models\ProductDetail;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class ProductController extends Controller {
    /**
     * Display a listing of the product.
     *
     * @param Request $request
     * @return JsonResponse|View
     */
    public function index(Request $request): JsonResponse | View {
        if ($request->ajax()) {
            $data = Product::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('feature_image', function ($data) {
                    $url = asset($data->feature_image);
                    return '<img src="' . $url . '" alt="Feature image" width="50px" height="50px">';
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
                                <a href="' . route('product.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary fs-14 text-white edit-icn" title="Edit">
                                    <i class="fe fe-edit"></i>
                                </a>

                                <a href="#" type="button" onclick="showDeleteConfirm(' . $data->id . ')" class="btn btn-danger fs-14 text-white delete-icn" title="Delete">
                                    <i class="fe fe-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['feature_image', 'status', 'action'])
                ->make();
        }
        return view('backend.layouts.product.index');
    }

    /**
     * Show the form for creating a new product.
     *
     * @return View
     */
    public function create(): View {
        return view('backend.layouts.product.create');
    }

    /**
     * Store a newly created product in storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse {
        $validate = Validator::make($request->all(), [
            'title'           => 'required|string|max:255',
            'category'        => 'required|in:stationary,management,service',
            'feature_image'   => 'required|image|mimes:jpg,jpeg,png,gif,svg,webp|max:10240',
            'price'           => 'required|numeric|min:0',
            'quantity'        => 'required|numeric',
            'feature_details' => 'required|string',
            'product_details' => 'required|string',
            'images'          => 'nullable|array',
            'images.*'        => 'image|mimes:jpg,jpeg,png,gif,svg,webp|max:10240',
        ]);

        if ($validate->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validate->errors(),
            ], 200);
        }

        DB::beginTransaction();
        try {
            //* Create Product
            $product                = new Product();
            $product->title         = $request->input('title');
            $product->slug          = Helper::makeSlug(Product::class, $request->input('title'));
            $product->category      = $request->input('category');
            $product->feature_image = Helper::fileUpload($request->file('feature_image'), 'products', $request->input('title'));
            $product->user_id       = auth()->id();
            $product->save();

            //* Create ProductDetail
            $productDetail                  = new ProductDetail();
            $productDetail->product_id      = $product->id;
            $productDetail->price           = $request->input('price');
            $productDetail->quantity        = $request->input('quantity');
            $productDetail->feature_details = $request->input('feature_details');
            $productDetail->product_details = $request->input('product_details');
            $productDetail->save();

            //* Create PhotoGalleries
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $key => $image) {
                    $imageName = ($key + 1) . '_' . time() . '_' . $image->getClientOriginalName();
                    $imagePath = Helper::fileUpload($image, 'photo_galleries', $imageName);

                    $photoGallery             = new PhotoGallery();
                    $photoGallery->product_id = $product->id;
                    $photoGallery->image      = $imagePath;
                    $photoGallery->save();
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Successfully uploaded',
            ], 200);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong..!',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified product.
     *
     * @param int $id
     * @return View
     */
    public function edit(int $id): View {
        $product = Product::with('productDetail', 'photoGalleries')->findOrFail($id);
        return view('backend.layouts.product.edit', compact('product'));
    }

    /**
     * Update the specified product in storage.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse {
        $validate = Validator::make($request->all(), [
            'title'           => 'required|string|max:255',
            'category'        => 'required|in:stationary,management,service',
            'feature_image'   => 'nullable|image|mimes:jpg,jpeg,png,gif,svg,webp|max:10240',
            'price'           => 'required|numeric|min:0',
            'quantity'        => 'required|numeric',
            'feature_details' => 'required|string',
            'product_details' => 'required|string',
            'images'          => 'nullable|array',
            'images.*'        => 'image|mimes:jpg,jpeg,png,gif,svg,webp|max:10240',
        ]);

        if ($validate->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validate->errors(),
            ], 200);
        }

        DB::beginTransaction();

        try {
            $product           = Product::findOrFail($id);
            $product->title    = $request->input('title');
            $product->slug     = Helper::makeSlug(Product::class, $request->input('title'));
            $product->category = $request->input('category');
            if ($request->hasFile('feature_image')) {
                Helper::fileDelete($product->feature_image);
                $temp                   = Helper::fileUpload($request->file('feature_image'), 'products', $request->input('title'));
                $product->feature_image = $temp;
            }
            $product->save();

            $productDetail                  = $product->productDetail;
            $productDetail->price           = $request->input('price');
            $productDetail->quantity        = $request->input('quantity');
            $productDetail->feature_details = $request->input('feature_details');
            $productDetail->product_details = $request->input('product_details');
            $productDetail->save();

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $key => $image) {
                    $imageName = ($key + 1) . '_' . time() . '_' . $image->getClientOriginalName();
                    $imagePath = Helper::fileUpload($image, 'photo_galleries', $imageName);

                    $photoGallery             = new PhotoGallery();
                    $photoGallery->product_id = $product->id;
                    $photoGallery->image      = $imagePath;
                    $photoGallery->save();
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Successfully uploaded',
            ], 200);

        } catch (Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong..!',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Change the status of the specified product.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function status(int $id): JsonResponse {
        $data = Product::findOrFail($id);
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
     * Remove the specified photo gallery from storage.
     *
     * @param PhotoGallery $photoGallery
     * @return RedirectResponse
     */
    public function imageDestory(PhotoGallery $photoGallery): RedirectResponse {
        Helper::fileDelete($photoGallery->image);
        $photoGallery->delete();
        return redirect()->back()->with('t-success', 'Image deleted successfully');
    }

    /**
     * Remove the specified product from storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse {
        try {
            $data = Product::findOrFail($id);
            $data->delete();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully.',
            ]);
        } catch (Exception) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete the Product',
            ]);
        }
    }
}
