@extends('layouts.frontend.app')
@section('title', 'invoice')
@section('content')


    <div class="s-invoice">
        <div class="container">
            <h1 class="heading fw-semibold text-center">Amerce. Invoice</h1>
            <div class="wg-invoice">
                <div class="invoice-head">
                    <p class="h4 invoice_number">Number #0079347644</p>
                    <a href="#" class="invoice_download-btn tf-btn animate-btn">
                        Download
                        <i class="icon icon-download"></i>
                    </a>
                </div>
                <div class="invoice-info">
                    <div class="invoice-info_item invoice-info_date">
                        <p class="h6 invoice_label fw-semibold">Invoice date:</p>
                        <p class="invoice_value ">December 30, 2025</p>
                    </div>
                    <div class="invoice-info_item invoice-info_date">
                        <p class="h6 invoice_label fw-semibold">Due date:</p>
                        <p class="invoice_value ">December 30, 2025</p>
                    </div>
                    <div class="invoice-info_item">
                        <p class="h6 invoice_label fw-semibold">Supplier:</p>
                        <p class="invoice_value">
                            <span class="fw-medium text-black">
                                Themesflat LLC
                            </span>
                            8500 Lorem Street Chicago, IL 55030 Dolor sit amet
                        </p>
                    </div>
                    <div class="invoice-info_item">
                        <p class="h6 invoice_label fw-semibold">Invoice date:</p>
                        <p class="invoice_value">
                            <span class="fw-medium text-black">
                                Brooklyn Simmons
                            </span>
                            2972 Westheimer Rd. Santa Ana, Illinois 85486
                        </p>
                    </div>
                </div>
                <div class="overflow-auto">
                    <table class="invoice-table">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th>Price</th>
                                <th>VAT (20%)</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-body-1 invoice__desc">Standard Plan</td>
                                <td class="text-body-1 invoice__price">$20.00</td>
                                <td class="text-body-1 invoice__vat">$10.00</td>
                                <td class="text-body-1 invoice__total">$60.00</td>
                            </tr>
                            <tr>
                                <td class="text-body-1 invoice__desc">Extra Plan</td>
                                <td class="text-body-1 invoice__price">$20.00</td>
                                <td class="text-body-1 invoice__vat">$10.00</td>
                                <td class="text-body-1 invoice__total">$60.00</td>
                            </tr>
                            <tr>
                                <td class="text-body-1 invoice__desc fw-semibold">Total Due</td>
                                <td></td>
                                <td></td>
                                <td class="text-body-1 invoice__amount fw-semibold text-primary">$60.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <ul class="invoice-social">
                    <li>
                        <a href="index.html" class="invoice_link link text-body-1">
                            www.amerce.com
                        </a>
                    </li>
                    <li>
                        <a href="tel:+88001234567" class="invoice_link link text-body-1">
                            +8(800) 123 4567
                        </a>
                    </li>
                    <li>
                        <a href="mailto:themesflat@support.com" class="invoice_link link text-body-1">
                            themesflat@support.com
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
