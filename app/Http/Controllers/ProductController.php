<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * 1. Lấy danh sách sản phẩm (Có Tìm kiếm & Phân trang 10 sản phẩm/trang)
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Tìm kiếm theo Name hoặc SKU nếu có tham số search truyền lên
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%");
            });
        }

        // Phân trang 10 sản phẩm/trang theo đúng yêu cầu đề bài
        $products = $query->latest()->paginate(10);

        return response()->json([
            'status' => 'success',
            'message' => 'Lấy danh sách sản phẩm thành công',
            'data' => $products
        ], 200);
    }

    /**
     * 2. Thêm mới sản phẩm (Có Validation khắt khe)
     */
    public function store(Request $request)
    {
        // Validation: Name bắt buộc, SKU không trùng, Price > 0, Quantity >= 0
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku|max:100',
            'price' => 'required|numeric|gt:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Tên sản phẩm là bắt buộc.',
            'sku.required' => 'Mã SKU là bắt buộc.',
            'sku.unique' => 'Mã SKU này đã tồn tại trong hệ thống.',
            'price.required' => 'Giá sản phẩm là bắt buộc.',
            'price.gt' => 'Giá sản phẩm phải lớn hơn 0.',
            'quantity.required' => 'Số lượng là bắt buộc.',
            'quantity.min' => 'Số lượng phải lớn hơn hoặc bằng 0.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422); // Status code 422 Unprocessable Entity
        }

        $product = Product::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Tạo sản phẩm thành công',
            'data' => $product
        ], 201); // Status code 201 Created
    }

    /**
     * 3. Xem chi tiết 1 sản phẩm theo ID
     */
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Không tìm thấy sản phẩm'
            ], 404); // Status code 404 Not Found
        }

        return response()->json([
            'status' => 'success',
            'data' => $product
        ], 200);
    }

    /**
     * 4. Cập nhật thông tin sản phẩm
     */
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Không tìm thấy sản phẩm'
            ], 404);
        }

        // Validation khi cập nhật (bỏ qua check trùng SKU cho chính sản phẩm này)
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'sku' => 'sometimes|required|string|max:100|unique:products,sku,' . $id,
            'price' => 'sometimes|required|numeric|gt:0',
            'quantity' => 'sometimes|required|integer|min:0',
            'description' => 'nullable|string',
        ], [
            'sku.unique' => 'Mã SKU này đã tồn tại trên hệ thống.',
            'price.gt' => 'Giá sản phẩm phải lớn hơn 0.',
            'quantity.min' => 'Số lượng phải lớn hơn hoặc bằng 0.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $product->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Cập nhật sản phẩm thành công',
            'data' => $product
        ], 200);
    }

    /**
     * 5. Xóa sản phẩm (Soft Delete)
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Không tìm thấy sản phẩm'
            ], 404);
        }

        $product->delete(); // Xóa mềm (Soft Delete)

        return response()->json([
            'status' => 'success',
            'message' => 'Xóa sản phẩm thành công (Soft Delete)'
        ], 200);
    }
}