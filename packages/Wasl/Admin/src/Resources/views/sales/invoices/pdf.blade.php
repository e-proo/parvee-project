<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html
    lang="{{ app()->getLocale() }}"
    dir="{{ core()->getCurrentLocale()->direction }}"
>
    <head>
        <!-- meta tags -->
        <meta
            http-equiv="Cache-control"
            content="no-cache"
        >

        <meta
            http-equiv="Content-Type"
            content="text/html; charset=utf-8"
        />

        @php
            $fontPath = [];

            // Get the default locale code.
            $getLocale = app()->getLocale();

            // Get the current currency code.
            $currencyCode = core()->getBaseCurrencyCode();

            if ($getLocale == 'en' && $currencyCode == 'INR') {
                $fontFamily = [
                    'regular' => 'DejaVu Sans',
                    'bold'    => 'DejaVu Sans',
                ];
            }  else {
                $fontFamily = [
                    'regular' => 'Arial, sans-serif',
                    'bold'    => 'Arial, sans-serif',
                ];
            }


            if (in_array($getLocale, ['ar', 'he', 'fa', 'tr', 'ru', 'uk'])) {
                $fontFamily = [
                    'regular' => 'DejaVu Sans',
                    'bold'    => 'DejaVu Sans',
                ];
            } elseif ($getLocale == 'zh_CN') {
                $fontPath = [
                    'regular' => asset('fonts/NotoSansSC-Regular.ttf'),
                    'bold'    => asset('fonts/NotoSansSC-Bold.ttf'),
                ];

                $fontFamily = [
                    'regular' => 'Noto Sans SC',
                    'bold'    => 'Noto Sans SC Bold',
                ];
            } elseif ($getLocale == 'ja') {
                $fontPath = [
                    'regular' => asset('fonts/NotoSansJP-Regular.ttf'),
                    'bold'    => asset('fonts/NotoSansJP-Bold.ttf'),
                ];

                $fontFamily = [
                    'regular' => 'Noto Sans JP',
                    'bold'    => 'Noto Sans JP Bold',
                ];
            } elseif ($getLocale == 'hi_IN') {
                $fontPath = [
                    'regular' => asset('fonts/Hind-Regular.ttf'),
                    'bold'    => asset('fonts/Hind-Bold.ttf'),
                ];

                $fontFamily = [
                    'regular' => 'Hind',
                    'bold'    => 'Hind Bold',
                ];
            } elseif ($getLocale == 'bn') {
                $fontPath = [
                    'regular' => asset('fonts/NotoSansBengali-Regular.ttf'),
                    'bold'    => asset('fonts/NotoSansBengali-Bold.ttf'),
                ];

                $fontFamily = [
                    'regular' => 'Noto Sans Bengali',
                    'bold'    => 'Noto Sans Bengali Bold',
                ];
            } elseif ($getLocale == 'sin') {
                $fontPath = [
                    'regular' => asset('fonts/NotoSansSinhala-Regular.ttf'),
                    'bold'    => asset('fonts/NotoSansSinhala-Bold.ttf'),
                ];

                $fontFamily = [
                    'regular' => 'Noto Sans Sinhala',
                    'bold'    => 'Noto Sans Sinhala Bold',
                ];
            }
        @endphp

        <!-- lang supports inclusion -->
        <style type="text/css">
            @if (! empty($fontPath['regular']))
                @font-face {
                    src: url({{ $fontPath['regular'] }}) format('truetype');
                    font-family: {{ $fontFamily['regular'] }};
                }
            @endif

            @if (! empty($fontPath['bold']))
                @font-face {
                    src: url({{ $fontPath['bold'] }}) format('truetype');
                    font-family: {{ $fontFamily['bold'] }};
                    font-style: bold;
                }
            @endif

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: {{ $fontFamily['regular'] }};
            }

            body {
                font-size: 10px;
                color: #091341;
                font-family: "{{ $fontFamily['regular'] }}";
            }

            b, th {
                font-family: "{{ $fontFamily['bold'] }}";
            }

            .page-content {
                padding: 12px;
            }

            .page-header {
                border-bottom: 1px solid #E9EFFC;
                text-align: center;
                font-size: 24px;
                text-transform: uppercase;
                color: #000DBB;
                padding: 24px 0;
                margin: 0;
            }

            .logo-container {
                position: absolute;
                top: 20px;
                left: 20px;
            }

            .logo-container.rtl {
                left: auto;
                right: 20px;
            }

            .logo-container img {
                max-width: 100%;
                height: auto;
            }

            .page-header b {
                display: inline-block;
                vertical-align: middle;
            }

            .small-text {
                font-size: 7px;
            }

            table {
                width: 100%;
                border-spacing: 1px 0;
                border-collapse: separate;
                margin-bottom: 16px;
            }

            table thead th {
                background-color: #E9EFFC;
                color: #000DBB;
                padding: 6px 18px;
                text-align: left;
            }

            table.rtl thead tr th {
                text-align: right;
            }

            table tbody td {
                padding: 9px 18px;
                border-bottom: 1px solid #E9EFFC;
                text-align: left;
                vertical-align: top;
            }

            table.rtl tbody tr td {
                text-align: right;
            }

            .summary {
                width: 100%;
                display: inline-block;
            }

            .summary table {
                float: right;
                width: 250px;
                padding-top: 5px;
                padding-bottom: 5px;
                background-color: #E9EFFC;
                white-space: nowrap;
            }

            .summary table.rtl {
                width: 280px;
            }

            .summary table.rtl {
                margin-right: 480px;
            }

            .summary table td {
                padding: 5px 10px;
            }

            .summary table td:nth-child(2) {
                text-align: center;
            }

            .summary table td:nth-child(3) {
                text-align: right;
            }
        </style>
    </head>

    <body dir="{{ core()->getCurrentLocale()->direction }}">
        <div class="logo-container {{ core()->getCurrentLocale()->direction }}">
            @if (core()->getConfigData('sales.invoice_settings.pdf_print_outs.logo'))
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(Storage::url(core()->getConfigData('sales.invoice_settings.pdf_print_outs.logo')))) }}"/>
            @else
                <img  src="data:image/png;base64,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"/>
            @endif
        </div>

        <div class="page">
            <!-- Header -->
            <div class="page-header">
                <b>@lang('admin::app.sales.invoices.invoice-pdf.invoice')</b>
            </div>

            <div class="page-content">
                <!-- Invoice Information -->
                <table class="{{ core()->getCurrentLocale()->direction }}">
                    <tbody>
                        <tr>
                            @if (core()->getConfigData('sales.invoice_settings.pdf_print_outs.invoice_id'))
                                <td style="width: 50%; padding: 2px 18px;border:none;">
                                    <b>
                                        @lang('admin::app.sales.invoices.invoice-pdf.invoice-id'):
                                    </b>

                                    <span>
                                        #{{ $invoice->increment_id ?? $invoice->id }}
                                    </span>
                                </td>
                            @endif

                            @if (core()->getConfigData('sales.invoice_settings.pdf_print_outs.order_id'))
                                <td style="width: 50%; padding: 2px 18px;border:none;">
                                    <b>
                                        @lang('admin::app.sales.invoices.invoice-pdf.order-id'):
                                    </b>

                                    <span>
                                        #{{ $invoice->order->increment_id }}
                                    </span>
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 50%; padding: 2px 18px;border:none;">
                                <b>
                                    @lang('admin::app.sales.invoices.invoice-pdf.date'):
                                </b>

                                <span>
                                    {{ core()->formatDate($invoice->created_at, 'd-m-Y') }}
                                </span>
                            </td>

                            <td style="width: 50%; padding: 2px 18px;border:none;">
                                <b>
                                    @lang('admin::app.sales.invoices.invoice-pdf.order-date'):
                                </b>

                                <span>
                                    {{ core()->formatDate($invoice->order->created_at, 'd-m-Y') }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Invoice Information -->
                <table class="{{ core()->getCurrentLocale()->direction }}">
                    <tbody>
                        <tr>
                            @if (! empty(core()->getConfigData('sales.shipping.origin.country')))
                                <td style="width: 50%; padding: 2px 18px;border:none;">
                                    <b style="display: inline-block; margin-bottom: 4px;">
                                        {{ core()->getConfigData('sales.shipping.origin.store_name') }}
                                    </b>

                                    <div>
                                        <div>{{ core()->getConfigData('sales.shipping.origin.address') }}</div>

                                        <div>{{ core()->getConfigData('sales.shipping.origin.zipcode') . ' ' . core()->getConfigData('sales.shipping.origin.city') }}</div>

                                        <div>{{ core()->getConfigData('sales.shipping.origin.state') . ', ' . core()->getConfigData('sales.shipping.origin.country') }}</div>
                                    </div>
                                </td>
                            @endif

                            <td style="width: 50%; padding: 2px 18px;border:none;">
                                @if ($invoice->hasPaymentTerm())
                                    <div style="margin-bottom: 12px">
                                        <b style="display: inline-block; margin-bottom: 4px;">
                                            @lang('admin::app.sales.invoices.invoice-pdf.payment-terms'):
                                        </b>

                                        <span>
                                            {{ $invoice->getFormattedPaymentTerm() }}
                                        </span>
                                    </div>
                                @endif

                                @if (core()->getConfigData('sales.shipping.origin.bank_details'))
                                    <div>
                                        <b style="display: inline-block; margin-bottom: 4px;">
                                            @lang('admin::app.sales.invoices.invoice-pdf.bank-details'):
                                        </b>

                                        <div>
                                            {!! nl2br(core()->getConfigData('sales.shipping.origin.bank_details')) !!}
                                        </div>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Billing & Shipping Address -->
                <table class="{{ core()->getCurrentLocale()->direction }}">
                    <thead>
                        <tr>
                            @if ($invoice->order->billing_address)
                                <th style="width: 50%;">
                                    <b>
                                        @lang('admin::app.sales.invoices.invoice-pdf.bill-to')
                                    </b>
                                </th>
                            @endif

                            @if ($invoice->order->shipping_address)
                                <th style="width: 50%">
                                    <b>
                                        @lang('admin::app.sales.invoices.invoice-pdf.ship-to')
                                    </b>
                                </th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            @if ($invoice->order->billing_address)
                                <td style="width: 50%">
                                    <div>{{ $invoice->order->billing_address->company_name ?? '' }}<div>

                                    <div>{{ $invoice->order->billing_address->name }}</div>

                                    <div>{{ $invoice->order->billing_address->address }}</div>

                                    <div>{{ $invoice->order->billing_address->postcode . ' ' . $invoice->order->billing_address->city }}</div>

                                    <div>{{ $invoice->order->billing_address->state . ', ' . core()->country_name($invoice->order->billing_address->country) }}</div>

                                    <div>@lang('admin::app.sales.invoices.invoice-pdf.contact'): {{ $invoice->order->billing_address->phone }}</div>
                                </td>
                            @endif

                            @if ($invoice->order->shipping_address)
                                <td style="width: 50%">
                                    <div>{{ $invoice->order->shipping_address->company_name ?? '' }}<div>

                                    <div>{{ $invoice->order->shipping_address->name }}</div>

                                    <div>{{ $invoice->order->shipping_address->address }}</div>

                                    <div>{{ $invoice->order->shipping_address->postcode . ' ' . $invoice->order->shipping_address->city }}</div>

                                    <div>{{ $invoice->order->shipping_address->state . ', ' . core()->country_name($invoice->order->shipping_address->country) }}</div>

                                    <div>@lang('admin::app.sales.invoices.invoice-pdf.contact'): {{ $invoice->order->shipping_address->phone }}</div>
                                </td>
                            @endif
                        </tr>
                    </tbody>
                </table>

                <!-- Payment & Shipping Methods -->
                <table class="{{ core()->getCurrentLocale()->direction }}">
                    <thead>
                        <tr>
                            <th style="width: 50%">
                                <b>
                                    @lang('admin::app.sales.invoices.invoice-pdf.payment-method')
                                </b>
                            </th>

                            @if ($invoice->order->shipping_address)
                                <th style="width: 50%">
                                    <b>
                                        @lang('admin::app.sales.invoices.invoice-pdf.shipping-method')
                                    </b>
                                </th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td style="width: 50%">
                                {{ core()->getConfigData('sales.payment_methods.' . $invoice->order->payment->method . '.title') }}

                                @php $additionalDetails = \Wasl\Payment\Payment::getAdditionalDetails($invoice->order->payment->method); @endphp

                                @if (! empty($additionalDetails))
                                    <div class="row small-text">
                                        <span>{{ $additionalDetails['title'] }}:</span>

                                        <span>{{ $additionalDetails['value'] }}</span>
                                    </div>
                                @endif
                            </td>

                            @if ($invoice->order->shipping_address)
                                <td style="width: 50%">
                                    {{ $invoice->order->shipping_title }}
                                </td>
                            @endif
                        </tr>
                    </tbody>
                </table>

                <!-- Items -->
                <div class="items">
                    <table class="{{ core()->getCurrentLocale()->direction }}">
                        <thead>
                            <tr>
                                <th>
                                    @lang('admin::app.sales.invoices.invoice-pdf.sku')
                                </th>

                                <th>
                                    @lang('admin::app.sales.invoices.invoice-pdf.product-name')
                                </th>

                                <th>
                                    @lang('admin::app.sales.invoices.invoice-pdf.price')
                                </th>

                                <th>
                                    @lang('admin::app.sales.invoices.invoice-pdf.qty')
                                </th>

                                <th>
                                    @lang('admin::app.sales.invoices.invoice-pdf.subtotal')
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($invoice->items as $item)
                                <tr>
                                    <td>
                                        {{ $item->getTypeInstance()->getOrderedItem($item)->sku }}
                                    </td>

                                    <td>
                                        {{ $item->name }}

                                        @if (isset($item->additional['attributes']))
                                            <div>
                                                @foreach ($item->additional['attributes'] as $attribute)
                                                    @if (
                                                        ! isset($attribute['attribute_type'])
                                                        || $attribute['attribute_type'] !== 'file'
                                                    )
                                                        <b>{{ $attribute['attribute_name'] }} : </b>{{ $attribute['option_label'] }}<br>
                                                    @else
                                                        <b>{{ $attribute['attribute_name'] }} : </b>

                                                        <a
                                                            href="{{ Storage::url($attribute['option_label']) }}"
                                                            class="text-blue-600 hover:underline"
                                                            download="{{ File::basename($attribute['option_label']) }}"
                                                        >
                                                            {{ File::basename($attribute['option_label']) }}
                                                        </a>

                                                        <br>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if (core()->getConfigData('sales.taxes.sales.display_prices') == 'including_tax')
                                            {!! core()->formatBasePrice($item->base_price_incl_tax, true) !!}
                                        @elseif (core()->getConfigData('sales.taxes.sales.display_prices') == 'both')
                                            {!! core()->formatBasePrice($item->base_price_incl_tax, true) !!}

                                            <div class="small-text">
                                                @lang('admin::app.sales.invoices.invoice-pdf.excl-tax')

                                                <span>
                                                    {{ core()->formatPrice($item->base_price) }}
                                                </span>
                                            </div>
                                        @else
                                            {!! core()->formatBasePrice($item->base_price, true) !!}
                                        @endif
                                    </td>

                                    <td>
                                        {{ $item->qty }}
                                    </td>

                                    <td>
                                        @if (core()->getConfigData('sales.taxes.sales.display_subtotal') == 'including_tax')
                                            {!! core()->formatBasePrice($item->base_total_incl_tax, true) !!}
                                        @elseif (core()->getConfigData('sales.taxes.sales.display_subtotal') == 'both')
                                            {!! core()->formatBasePrice($item->base_total_incl_tax, true) !!}

                                            <div class="small-text">
                                                @lang('admin::app.sales.invoices.invoice-pdf.excl-tax')

                                                <span>
                                                    {{ core()->formatPrice($item->base_total) }}
                                                </span>
                                            </div>
                                        @else
                                            {!! core()->formatBasePrice($item->base_total, true) !!}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Summary Table -->
                <div class="summary">
                    <table class="{{ core()->getCurrentLocale()->direction }}">
                        <tbody>
                            @if (core()->getConfigData('sales.taxes.sales.display_subtotal') == 'including_tax')
                                <tr>
                                    <td>@lang('admin::app.sales.invoices.invoice-pdf.subtotal')</td>
                                    <td>-</td>
                                    <td>{!! core()->formatBasePrice($invoice->base_sub_total_incl_tax, true) !!}</td>
                                </tr>
                            @elseif (core()->getConfigData('sales.taxes.sales.display_subtotal') == 'both')
                                <tr>
                                    <td>@lang('admin::app.sales.invoices.invoice-pdf.subtotal-incl-tax')</td>
                                    <td>-</td>
                                    <td>{!! core()->formatBasePrice($invoice->base_sub_total_incl_tax, true) !!}</td>
                                </tr>

                                <tr>
                                    <td>@lang('admin::app.sales.invoices.invoice-pdf.subtotal-excl-tax')</td>
                                    <td>-</td>
                                    <td>{!! core()->formatBasePrice($invoice->base_sub_total, true) !!}</td>
                                </tr>
                            @else
                                <tr>
                                    <td>@lang('admin::app.sales.invoices.invoice-pdf.subtotal')</td>
                                    <td>-</td>
                                    <td>{!! core()->formatBasePrice($invoice->base_sub_total, true) !!}</td>
                                </tr>
                            @endif

                            @if (core()->getConfigData('sales.taxes.sales.display_shipping_amount') == 'including_tax')
                                <tr>
                                    <td>@lang('admin::app.sales.invoices.invoice-pdf.shipping-handling')</td>
                                    <td>-</td>
                                    <td>{!! core()->formatBasePrice($invoice->base_shipping_amount_incl_tax, true) !!}</td>
                                </tr>
                            @elseif (core()->getConfigData('sales.taxes.sales.display_shipping_amount') == 'both')
                                <tr>
                                    <td>@lang('admin::app.sales.invoices.invoice-pdf.shipping-handling-incl-tax')</td>
                                    <td>-</td>
                                    <td>{!! core()->formatBasePrice($invoice->base_shipping_amount_incl_tax, true) !!}</td>
                                </tr>

                                <tr>
                                    <td>@lang('admin::app.sales.invoices.invoice-pdf.shipping-handling-excl-tax')</td>
                                    <td>-</td>
                                    <td>{!! core()->formatBasePrice($invoice->base_shipping_amount, true) !!}</td>
                                </tr>
                            @else
                                <tr>
                                    <td>@lang('admin::app.sales.invoices.invoice-pdf.shipping-handling')</td>
                                    <td>-</td>
                                    <td>{!! core()->formatBasePrice($invoice->base_shipping_amount, true) !!}</td>
                                </tr>
                            @endif

                            <tr>
                                <td>@lang('admin::app.sales.invoices.invoice-pdf.tax')</td>
                                <td>-</td>
                                <td>{!! core()->formatBasePrice($invoice->base_tax_amount, true) !!}</td>
                            </tr>

                            <tr>
                                <td>@lang('admin::app.sales.invoices.invoice-pdf.discount')</td>
                                <td>-</td>
                                <td>{!! core()->formatBasePrice($invoice->base_discount_amount, true) !!}</td>
                            </tr>

                            <tr>
                                <td style="border-top: 1px solid #FFFFFF;">
                                    <b>@lang('admin::app.sales.invoices.invoice-pdf.grand-total')</b>
                                </td>
                                <td style="border-top: 1px solid #FFFFFF;">-</td>
                                <td style="border-top: 1px solid #FFFFFF;">
                                    <b>{!! core()->formatBasePrice($invoice->base_grand_total, true) !!}</b>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Footer Content -->
                @if (core()->getConfigData('sales.invoice_settings.pdf_print_outs.footer_text'))
                    <div>
                        {{ core()->getConfigData('sales.invoice_settings.pdf_print_outs.footer_text') }}
                    </div>
                @endif
            </div>
        </div>
    </body>
</html>
