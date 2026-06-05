@extends('layouts.frontend.app')
@section('title', 'track order')
@section('content')
        <!-- Page Title -->
        <section class="section-page-title text-center flat-spacing-2">
            <div class="container">
                <div class="main-page-title">
                    <div class="breadcrumbs">
                        <a href="index.html" class="text-caption-01 cl-text-3 link">Home</a>
                        <i class="icon icon-CaretRightThin cl-text-3"></i>
                        <P class="text-caption-01">
                            Order Tracking
                        </P>
                    </div>
                    <h3>
                        Order Tracking
                    </h3>
                    <p class="text-body-1 cl-text-2">
                        To track your order, please enter your order ID in the box below and press the "Track" button.
                        <br class="d-none d-lg-block">
                        The ID has been sent to you on your receipt and in the confirmation email you received.
                    </p>
                </div>
            </div>
        </section>
        <!-- /Page Title -->
        <!-- Order Tracking -->
        <div class="flat-spacing pt-0">
            <div class="container">
                <div class="row">
                    <div class="col-sm-10 col-lg-8 col-xl-6 mx-auto">
                        <form class="form-tracking">
                            <div class="form-content">
                                <fieldset>
                                    <input type="email" placeholder="Emaill Addess*" required>
                                </fieldset>
                                <fieldset>
                                    <input type="text" placeholder="Billing Email*" required>
                                </fieldset>
                            </div>
                            <button type="submit" class="tf-btn animate-btn w-100">
                                Track
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Order Tracking -->
        @endsection