<?php
namespace App\Services;

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;

class GoogleSheetsService
{
    protected $client;
    protected $service;
    protected $spreadsheetId;
    protected $empresa;

    public function __construct()
    {
        $this->client = new Client();
        $this->client->setApplicationName('Laravel Google Sheets');
        //$this->client->setScopes([Sheets::SPREADSHEETS_READONLY]);
        $this->client->setScopes([Sheets::SPREADSHEETS]);
        $this->client->setAuthConfig(storage_path('app/google/credentials.json'));
        $this->client->setAccessType('offline');

        $this->service = new Sheets($this->client);
        
        $request = app('request');
        $empresaId = $request->header('idempresa');
        $this->empresa = \App\Models\Empresas::select('google_sheets_id')->find($empresaId);

        $this->spreadsheetId =  $this->empresa->google_sheets_id ?? env('GOOGLE_SHEETS_ID');
    }

    public function getSheetValues(string $range)
    {
        $response = $this->service->spreadsheets_values->get($this->spreadsheetId, $range);
        return $response->getValues();
    }
    public function getSheetsNames(string $id)
    {
        // Obtener metadatos del spreadsheet
        $spreadsheet = $this->service->spreadsheets->get($id);

        // Recorrer las hojas
        $sheets = $spreadsheet->getSheets();

        $nombresHojas = [];

        foreach ($sheets as $sheet) {
            $nombresHojas[] = $sheet->getProperties()->getTitle();
        }

        return $nombresHojas;   
    }
    public function updateRow(int $id, array $values)
    {
        \Log::info('values recibido:',$values);
        print_r(array_values($values));
        $body = new ValueRange([
            'values' => [$values],
        ]);
        $params = ['valueInputOption' => 'USER_ENTERED'];

        $range = $this->empresa->google_sheet_name . '!A' .$id;

        return $this->service
            ->spreadsheets_values
            ->update($this->spreadsheetId, $range, $body, $params);
    }
}
