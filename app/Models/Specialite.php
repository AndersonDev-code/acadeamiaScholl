<?php
// app/Models/Specialite.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Specialite extends Model
{
    use HasFactory;
    protected $fillable = ['nom', 'code', 'description', 'filiere_id'];

    public function filiere()  { return $this->belongsTo(Filiere::class); }
    public function niveaux()  { return $this->hasMany(Niveau::class); }
}
