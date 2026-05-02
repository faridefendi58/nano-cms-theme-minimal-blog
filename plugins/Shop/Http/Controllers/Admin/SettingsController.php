<?php

namespace Plugins\Shop\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Plugins\Shop\Http\Requests\Admin\UpdateSettingsRequest;

class SettingsController extends Controller
{
    public function __construct(private readonly SettingsService $settings)
    {
    }

    public function index(): View
    {
        /** @phpstan-ignore argument.type */
        return view('shop::admin.settings.index', [
            'perPage'               => (int) $this->settings->get('shop_per_page', config('shop.per_page')),
            'currency'              => (string) $this->settings->get('shop_currency', config('shop.currency')),
            'currencySymbol'        => (string) $this->settings->get('shop_currency_symbol', config('shop.currency_symbol')),
            'guestCheckout'         => (bool) ($this->settings->get('shop_guest_checkout') ?? config('shop.guest_checkout')),
            'freeShippingThreshold' => $this->settings->get('shop_free_shipping_threshold'),
            'shippingRate'          => $this->settings->get('shop_shipping_rate', config('shop.shipping_rate')),
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->settings->setMany([
            'shop_per_page'                => (string) $data['per_page'],
            'shop_currency'                => (string) $data['currency'],
            'shop_currency_symbol'         => (string) $data['currency_symbol'],
            'shop_guest_checkout'          => $request->boolean('guest_checkout') ? '1' : '0',
            'shop_free_shipping_threshold' => isset($data['free_shipping_threshold']) && $data['free_shipping_threshold'] !== ''
                ? (string) $data['free_shipping_threshold']
                : '',
            'shop_shipping_rate'           => (string) $data['shipping_rate'],
        ]);

        return back()->with('success', 'Shop settings saved.');
    }
}
