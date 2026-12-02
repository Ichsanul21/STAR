<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NormalizeMoneyInputs
{
    /**
     * Accept Indonesian formatted money strings (1.000.000,50) before validation.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $fields = [
            'contract_value',
            'amount',
            'unit_price',
            'revenue',
            'planned_amount',
            'actual_amount',
        ];

        foreach ($fields as $field) {
            $value = $request->input($field);

            if (! is_string($value) || trim($value) === '') {
                continue;
            }

            $value = trim($value);

            if (str_contains($value, ',')) {
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            } elseif (substr_count($value, '.') > 1 || preg_match('/^\d{1,3}(\.\d{3})+$/', $value)) {
                $value = str_replace('.', '', $value);
            }

            $request->merge([$field => $value]);
        }

        return $next($request);
    }
}
