<?php
namespace App\Http\Controllers;

use App\Services\GoogleSheetsService;
use Illuminate\Http\Request;
use App\Services\GeneralService;
use App\Models\Empresas;

class GoogleSheetsController extends Controller
{
    protected $sheets;

    public function __construct(GoogleSheetsService $sheets)
    {
        $this->sheets = $sheets;
    }

    public function index(Request $request)
    {
        if($request->header('idEmpresa') && $request->header('idEmpresa') != null){
            $empresa = Empresas::find($request->header('idEmpresa'));
        }
        $range = $empresa->google_sheet_name.'!A1:Z100';
        $values = $this->sheets->getSheetValues($range);
      
        $cabeceraid = 0;
        if($request->filter)
        {
            $values2 = [];
            $generalService = new GeneralService();
            $condicion = $generalService->parseCondicion($request->filter);
            foreach($values as $key => $row) 
            {
                foreach($row as $keyline => $line)
                {
                    if($key == 0 && strtolower($line) == $condicion['campo'])
                    {
                        $values2[$key] = $row;
                        $cabeceraid = $keyline;
                    }
                    elseif($key > 0 && $cabeceraid == $keyline){
                        if($generalService->evaluarCondicion($condicion, strtolower($line)))
                        {
                            $values2[$key] = $row;

                        }
                    }
                }

            $values = $values2;
            }
            $values = array_values($values);
        }

        return response()->json($values);
    }
    public function getSheetsNames(Request $request)
    {
        $sheets = $this->sheets->getSheetsNames();
        return response()->json($sheets);
    }
    public function updateLine($id,Request $request){
        \Log::info('Request body recibido:', $request->all());
        \Log::info('Request inputbody recibido:', $request->input('values'));
        //dd($request->input('values'));
        $values = array_map(function($item) {
            return $item === null ? '' : $item;
        }, $request->input('values'));
        $this->sheets->updateRow(
            $id+2,
            $values
            //["22-10-2025", "pedro pablo2", "0987654321", "instagram", "", "", "completado", "", "completado"]
        );
        //return response()->json($request);
    }
}
