<?php

if (! function_exists('currency')) {
    /**
     * Format amount as currency
     *
     * @param  float|int  $amount
     * @param  bool  $showSymbol
     * @return string
     */
    function currency($amount, $showSymbol = true)
    {
        $symbol = config('app.currency.symbol', 'Q');
        $position = config('app.currency.position', 'before');
        $decimals = config('app.currency.decimals', 2);
        
        $formatted = number_format($amount, $decimals);
        
        if (! $showSymbol) {
            return $formatted;
        }
        
        return $position === 'before' 
            ? $symbol . $formatted 
            : $formatted . $symbol;
    }
}
