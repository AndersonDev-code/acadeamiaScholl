<?php
// app/Models/Cycle.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cycle extends Model
{
    use HasFactory;
    protected $fillable = ['nom', 'code', 'duree_annees', 'etablissement_id'];

    public function etablissement() { return $this->belongsTo(Etablissement::class); }
    public function filieres()      { return $this->hasMany(Filiere::class); }
}
