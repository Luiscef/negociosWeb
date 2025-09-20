<?php

namespace negocios\Controller\Productos;

abstract class ProductoDecorador{
    protected float $factor;
    protected int $operador;
    protected bool $useRoot;

    public function __construct(float $factor, int $operador, bool $useRoot = false)
    {
        $this->factor = $factor;
        $this->operador = $operador;
        $this->useRoot = $useRoot;
    }

    public public function calcularPrecio(float $footPrice, float $currentPrice){
        switch($this->operador){
                case 1: //multiplicador
                    return $this->factor * ($this->useRoot? $rootPrice: $currentPrice);
                case 2: //suma
                    return $this->factor + ($this->useRoot? $rootPrice: $currentPrice);
                case 3: //Acumulate Percentage
                    return $currentPrice +($factor * ($this->useRoot? $rootPrice: $currentPrice));
                case 4: //acumulate factor
                    return $currentPrice + ($factor);
                default
                    return $currentPrice;
            }
    };
}