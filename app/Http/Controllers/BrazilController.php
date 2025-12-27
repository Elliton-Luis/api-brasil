<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Http;


class BrazilController extends Controller
{
    private function fail(): JsonResponse
    {
        return response()->json([
            'error' => 'Falha ao consultar dados financeiros'
        ], 503);
    }


    public function brazil(): JsonResponse
    {
        $data = Http::timeout(3)->retry(3, 100)->get('https://api.hgbrasil.com/finance',['key'=> config('services.hg_brasil.key')]);

        $selic = Http::timeout(3)->retry(3, 100)->get('https://api.bcb.gov.br/dados/serie/bcdata.sgs.1178/dados/ultimos/1?formato=json');
        
        $ipca = Http::timeout(3)->retry(3, 100)->get('https://api.bcb.gov.br/dados/serie/bcdata.sgs.433/dados/ultimos/1?formato=json');

        if(!$data->successful()) return $this->fail();
        if(!$selic->successful()) return $this->fail();
        if(!$ipca->successful()) return $this->fail();

        $api = $data->json('results');

        $crypto = data_get($api,'currencies.BTC',[]);
        $dollar = data_get($api,'currencies.USD',[]);
        $euro = data_get($api,'currencies.EUR',[]);
        $ibovespa = data_get($api,'stocks.IBOVESPA',[]);



        return response()->json(
        [
            'service' => 'horizo',
            'scope' => 'brazil',
            'date' => now()->toDateString(),
            'economy' =>
            [
                'selic' => $selic->json(0 . '.valor'),
                'ipca' => $ipca->json(0 .'.valor')
            ],

            'crypto' =>
            [
                'bitcoin' =>
                [
                    'name' => 'bitcoin',
                    'value' => $crypto['buy'] ?? 0,
                    'currency' => 'BRL',
                    'variation' => $crypto['variation'] ?? 0
                ]
            ],
            'dollar' =>
            [
                'name' => $dollar['name'] ?? 'dólar',
                'value' => $dollar['buy'] ?? 0,
            ],
            'euro' =>
            [
                'name' => $euro['name'] ?? 'euro',
                'value' => $euro['buy'] ?? 0,
            ],
            'ibovespa' =>
            [
                'name' => $ibovespa['name'] ?? 'ibovespa',
                'points' => $ibovespa['points'] ?? 0,
                'variation' => $ibovespa['variation'] ?? 0
            ]
        ]);
    }
}
