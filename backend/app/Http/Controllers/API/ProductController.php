<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Exception;

class ProductController extends Controller
{
    /**
     * ດຶງລາຍການສິນຄ້າທັງໝົດ ພ້ອມກັບຊື່ Category
     */
    public function index()
    {
        try {
            // ໃຊ້ Eager Loading 'with' ເພື່ອດຶງຂໍ້ມູນຈາກ Table categories ມາພ້ອມກັນ
            // ຈະເຮັດໃຫ້ໃນ Vue ສາມາດເອີ້ນໃຊ້ item.category.name ໄດ້ເລີຍ
            $products = Product::with('category')->latest()->get();

            return response()->json($products, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'ບໍ່ສາມາດດຶງຂໍ້ມູນໄດ້',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ບັນທຶກສິນຄ້າໃໝ່
     */
    public function store(Request $request)
    {
        try {
            // 1. Validation ຂໍ້ມູນໃຫ້ລະອຽດ
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'category_id' => 'nullable|exists:categories,id', // ກວດສອບວ່າ ID ມີແທ້ໃນ Table categories
                'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
                'description' => 'nullable|string'
            ]);

            // 2. ສ້າງ Instance ໃໝ່
            $product = new Product();
            $product->name = $validated['name'];
            $product->price = $validated['price'];
            $product->stock = $validated['stock'];
            $product->category_id = $validated['category_id'] ?? null;
            $product->description = $request->description;

            // 3. ຈັດການອັບໂຫຼດຮູບພາບ
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('products', 'public');
                // ເກັບສະເພາະ Path ທີ່ເປັນ Relative (ແນະນຳ)
                // ແລ້ວຄ່ອຍໄປຈັດການ asset() ຢູ່ຝັ່ງ Model ຫຼື Vue
                $product->image_url = asset('storage/' . $path);
            }

            $product->save();

            return response()->json([
                'success' => true,
                'message' => 'ເພີ່ມສິນຄ້າສຳເລັດ',
                'data' => $product->load('category') // Load category ກັບໄປໃຫ້ Vue ນຳ
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'ເກີດຂໍ້ຜິດພາດໃນການບັນທຶກ',
                'debug' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ອັບເດດຂໍ້ມູນສິນຄ້າ
     */
    public function update(Request $request, Product $product)
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'price' => 'sometimes|numeric|min:0',
                'stock' => 'sometimes|integer|min:0',
                'category_id' => 'nullable|exists:categories,id',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
                'description' => 'nullable|string'
            ]);

            // ຈັດການຮູບພາບໃໝ່ ແລະ ລຶບຮູບເກົ່າ
            if ($request->hasFile('image')) {
                if ($product->image_url) {
                    // ແປງ URL ໃຫ້ເປັນ Path ເພື່ອລຶບໄຟລ໌ໃນ Storage
                    $oldPath = str_replace(asset('storage/'), '', $product->image_url);
                    Storage::disk('public')->delete($oldPath);
                }

                $path = $request->file('image')->store('products', 'public');
                $product->image_url = asset('storage/' . $path);
            }

            // ອັບເດດຂໍ້ມູນທີ່ສົ່ງມາ
            $product->fill($request->only(['name', 'price', 'stock', 'category_id', 'description']));
            $product->save();

            return response()->json([
                'success' => true,
                'message' => 'ອັບເດດຂໍ້ມູນສຳເລັດ',
                'data' => $product->load('category')
            ], 200);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * ລຶບສິນຄ້າ
     */
    public function destroy(Product $product)
    {
        try {
            // ລຶບໄຟລ໌ຮູບພາບອອກຈາກ Disk ນຳ
            if ($product->image_url) {
                $path = str_replace(asset('storage/'), '', $product->image_url);
                Storage::disk('public')->delete($path);
            }

            $product->delete();
            return response()->json(['message' => 'ລຶບສິນຄ້າສຳເລັດ'], 200);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
