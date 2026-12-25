<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 2
declare(strict_types=1);

    class Product{
        protected string $name;
        protected float $price;
        private string $sku;

        function __construct(string $name, float $price, string $sku)
        {
            $this->name = $name;
            $this->price = $price;
            $this->sku = $sku;
        }

        final public function getSku(): string{
            return $this->sku;
        }

        public function getPrice(): float{
            return $this->price;
        }

        public function getSummary(): string{
            return $this->name." (".$this->getSku().") - GHS " . number_format($this->getPrice(), 2);
        }

        final public function applyDiscount(float $percent): float{
            return $this->getPrice() -($this->getPrice() * $percent);
        }
    }

?>