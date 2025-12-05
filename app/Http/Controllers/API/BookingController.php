<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function myBookings(Request $request)
    {
        $bookings = $request->user()->bookings()->with('room')->latest()->get();
        return response()->json($bookings);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id'=>'required|exists:rooms,id',
            'start_time'=>'required|date',
            'end_time'=>'required|date|after:start_time'
        ]);

        $room = Room::findOrFail($data['room_id']);

        // تحقق من التوفر: لا نجد حجز يتقاطع مع الفترة
        $start = Carbon::parse($data['start_time']);
        $end = Carbon::parse($data['end_time']);

        $conflict = Booking::where('room_id', $room->id)
            ->where(function($q) use ($start,$end){
                $q->whereBetween('start_time', [$start,$end])
                  ->orWhereBetween('end_time', [$start,$end])
                  ->orWhere(function($q2) use ($start,$end){
                      $q2->where('start_time','<',$start)
                         ->where('end_time','>',$end);
                  });
            })->exists();

        if($conflict){
            return response()->json(['message'=>'Room not available for selected time'], 422);
        }

        // حساب السعر حسب عدد الساعات (نستخدم diffInMinutes ثم نحسب كساعات)
        $minutes = $start->diffInMinutes($end);
        $hours = $minutes / 60;
        $total = $hours * floatval($room->hourly_price);

        // إنشاء الحجز
        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'room_id' => $room->id,
            'start_time' => $start,
            'end_time' => $end,
            'total_price' => round($total,2),
            'payment_status' => 'pending'
        ]);

        // تغيير حالة الغرفة إلى booked (اختياري بتفصيل أكثر حسب النظام)
        $room->update(['status'=>'booked']);

        return response()->json($booking, 201);
    }

    public function show($id)
    {
        $booking = Booking::with('room','user')->findOrFail($id);
        return response()->json($booking);
    }
}
