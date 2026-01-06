<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order; // ຕ້ອງເພີ່ມແຖວນີ້ເພື່ອເອີ້ນໃຊ້ Model
use Illuminate\Http\Request;
use Exception;

class OrderController extends Controller
{
    /**
     * ດຶງລາຍການຄຳສັ່ງຊື້ທັງໝົດ
     */
    public function index()
    {
        try {
            // ແກ້ໄຂຈາກ latest->get() ເປັນ latest()->get()
            // ຖ້າມີການຜູກຄວາມສຳພັນກັບ OrderItems ຫຼື User ສາມາດໃຊ້ with() ໄດ້
            $orders = Order::latest()->get();
            return response()->json($orders);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * ບັນທຶກການສັ່ງຊື້ໃໝ່ (ປົກກະຕິຈະເຮັດຢູ່ໜ້າ POS)
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'customer_name' => 'nullable|string',
                'total_amount' => 'required|numeric',
                'status' => 'required|string',
                // 'items' => 'required|array' // ຖ້າມີການສົ່ງລາຍການສິນຄ້າມານຳ
            ]);

            $order = Order::create($validated);

            return response()->json([
                'message' => 'ສ້າງຄຳສັ່ງຊື້ສຳເລັດ',
                'order' => $order
            ], 201);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * ສະແດງລາຍລະອຽດຂອງ 1 ຄຳສັ່ງຊື້
     */
    public function show($id)
    {
        try {
            // ດຶງຂໍ້ມູນ Order ພ້ອມກັບລາຍການສິນຄ້າທີ່ຢູ່ໃນ Order ນັ້ນ (ຖ້າມີ Model OrderItem)
            $order = Order::find($id);

            if (!$order) {
                return response()->json(['message' => 'ບໍ່ພົບຂໍ້ມູນ'], 404);
            }

            return response()->json($order);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * ອັບເດດສະຖານະການສັ່ງຊື້ (Pending -> Processing -> Completed)
     */
    public function update(Request $request, $id)
    {
        try {
            $order = Order::findOrFail($id);

            $validated = $request->validate([
                'status' => 'required|string|in:pending,processing,completed,cancelled',
            ]);

            $order->update($validated);

            return response()->json([
                'message' => 'ອັບເດດສະຖານະສຳເລັດ',
                'order' => $order
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * ລຶບຂໍ້ມູນການສັ່ງຊື້
     */
    public function destroy($id)
    {
        try {
            $order = Order::findOrFail($id);
            $order->delete();

            return response()->json(['message' => 'ລຶບລາຍການສັ່ງຊື້ສຳເລັດ']);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
