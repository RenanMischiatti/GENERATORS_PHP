<?php

require_once __DIR__ . '/../Contracts/DataIntegration.php';
Class DataAPI extends DataIntegration 
{

    public function fetch() : Generator 
    {
        for ($i = 1; $i <= 10_000_000; $i++) {
            yield [
                'api_u_id' => $i,
                'api_client' => "Cliente API {$i}",
                'api_value' => rand(10, 1000),
                'api_state' => $i % 2 === 0 ? 'pago' : 'cancelado'
            ];
        }
    }

    public function normalize(iterable $data) : Generator 
    {
        foreach ($data as $record) {
            yield [
                'id' => $record['api_u_id'],
                'cliente' => $record['api_client'],
                'valor' => $record['api_value'],
                'status' => $record['api_state']
            ];
        }
    }
}