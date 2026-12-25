<?php
namespace App\Models;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use Auditable;
    protected $table = 'kategori';
    protected $fillable = ['nama_kategori', 'deskripsi'];
    public function destinasi() { return $this->hasMany(Destinasi::class); }
}
