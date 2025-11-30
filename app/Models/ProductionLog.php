<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ProductionLog extends Model
{
    protected $fillable = ['date', 'product_id', 'target', 'realization', 'reject'];

    public function product() {
        return $this->belongsTo(Product::class);
    }
}