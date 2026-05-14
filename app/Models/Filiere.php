<?php
// app/Models/Filiere.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Filiere extends Model
{
    use HasFactory;
    protected $fillable = ['nom', 'code', 'cycle'];

    public function specialites()
    { 
        return $this->hasMany(Specialite::class);
    }
    public function cycle()
    {
        return $this->belongsTo(Cycle::class, 'cycle_id');
    }
}
