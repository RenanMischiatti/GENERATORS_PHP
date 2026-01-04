<?php

declare(strict_types=1);

abstract class DataIntegration
{
    abstract protected function fetch(): Generator;
    abstract protected function normalize(iterable $data): Generator;

    public function get(): Generator
    {
        yield from $this->pipeline(
            $this->normalize(
                $this->fetch()
            )
        );
    }

    protected function pipeline(iterable $data): Generator
    {
        $data = $this->validate($data);
        $data = $this->applyTax($data);

        yield from $data;
    }

    protected function validate(iterable $data): Generator
    {
        foreach ($data as $pedido) {
            if ($pedido['valor'] <= 0) {
                continue;
            }

            if ($pedido['status'] !== 'pago') {
                continue;
            }

            yield $pedido;
        }
    }

    protected function applyTax(iterable $data): Generator
    {
        foreach ($data as $pedido) {
            if ($pedido['valor'] > 500) {
                $pedido['valor'] *= 0.9;
            }

            yield $pedido;
        }
    }
}
