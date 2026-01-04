<?php

require_once __DIR__ . '/../Contracts/DataIntegration.php';
Class DataXML extends DataIntegration 
{

    public function fetch() : Generator 
    {
        for ($i = 1; $i <= 10_000_000; $i++) {
            yield "<record>
                        <id>{$i}</id>
                        <costumer>Cliente XML {$i}</costumer>
                        <value>" . rand(10, 1000) . "</value>
                        <state>" . ($i % 2 === 0 ? 'pago' : 'cancelado') . "</state>
                   </record>";
        }
    }

    public function normalize(iterable $data) : Generator 
    {
        foreach ($data as $xmlString) {
            $xml = new SimpleXMLElement($xmlString);
            yield [
                'id' => (int)$xml->id,
                'cliente' => (string)$xml->costumer,
                'valor' => (float)$xml->value,
                'status' => (string)$xml->state
            ];
        }
    }
}