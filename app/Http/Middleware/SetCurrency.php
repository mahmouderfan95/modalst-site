<?php

namespace App\Http\Middleware;

use App\Enums\StatusEnum;
use App\Models\Currency;
use App\Models\CurrencyRate;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCurrency
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $currencyId = $request->header('X-Currency-Id');

        if ($currencyId) {
            $currency = Currency::find($currencyId);

            if ($currency) {
                $rate = CurrencyRate::where('currency_id', $currencyId)
                    ->where('status', StatusEnum::ACTIVE)
                    ->value('change_factor');

                app()->singleton('currency', function () use ($currency, $rate) {
                    return [
                        'id'   => $currency->id,
                        'iso'  => $currency->iso,
                        'rate' => $rate,
                    ];
                });
            }
        }
        return $next($request);
    }
}
