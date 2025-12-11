<?php
namespace App;

class PRNG {
    private int $seed;

    /**
     * Constructor
     * @param string $seedStr Any string seed to generate reproducible numbers
     */
    public function __construct(string $seedStr) {
        $this->seed = crc32($seedStr);
    }

    /**
     * Returns a random integer between $min and $max (inclusive)
     */
    public function nextInt(int $min, int $max): int {
        $this->seed = ($this->seed * 1664525 + 1013904223) & 0xFFFFFFFF;
        return $min + ($this->seed % ($max - $min + 1));
    }

    /**
     * Returns a random float between 0 and 1
     */
    public function nextFloat(): float {
        return $this->nextInt(0, 1000000) / 1000000;
    }
}
