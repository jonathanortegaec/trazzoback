<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Services\GoogleSheetsService;

class Empresas extends Model
{
    use HasFactory;
    protected $fillable = ['nombre', 'ruc', 'plan','direccion','email','pais','telefono','estado','google_sheets_id','google_sheet_name'];
    protected $appends = ['sheets'];
    public function getSheetsAttribute()
    {
        if($this->google_sheets_id && $this->google_sheets_id != '')
        {
            $service = new GoogleSheetsService();
            return $service->getSheetsNames($this->google_sheets_id);
        }
        else{
            return [];
        }
    }
}
