<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;
    protected $fillable = ['name','description','room_id','date','time','duration','max_participants','poster'];

    public function room(){ return $this->belongsTo(Room::class); }
}
