<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use Illuminate\Support\Facades\Storage;

class AdminRoomController extends Controller
{
    public function index()
    {
        return Room::paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string',
            'description'=>'nullable|string',
            'features'=>'nullable|array',
            'hourly_price'=>'required|numeric',
            'capacity'=>'required|integer',
            'status'=>'nullable|in:available,booked,cleaning',
            'images.*'=>'nullable|image|max:4096'
        ]);

        // معالجة رفع الصور إن وجدت
        $images = [];
        if($request->hasFile('images')){
            foreach($request->file('images') as $img){
                $path = $img->store('rooms','public');
                $images[] = $path;
            }
        }
        $data['images'] = $images;
        $data['features'] = $data['features'] ?? [];

        $room = Room::create($data);
        return response()->json($room, 201);
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        $data = $request->validate([
            'name'=>'sometimes|required|string',
            'description'=>'nullable|string',
            'features'=>'nullable|array',
            'hourly_price'=>'nullable|numeric',
            'capacity'=>'nullable|integer',
            'status'=>'nullable|in:available,booked,cleaning',
            'images.*'=>'nullable|image|max:4096'
        ]);

        if($request->hasFile('images')){
            $images = $room->images ?? [];
            foreach($request->file('images') as $img){
                $path = $img->store('rooms','public');
                $images[] = $path;
            }
            $data['images'] = $images;
        }

        $room->update($data);
        return response()->json($room);
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
