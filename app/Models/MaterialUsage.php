<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MaterialUsage extends Model
{
    protected $fillable = ['date', 'material_id', 'amount', 'product_name_context', 'description'];

    public function material() {
        return $this->belongsTo(Material::class);
    }
}