
@extends('layouts.app')

@section('title', __('messages.about') . ' - ' . __('messages.myPortfolio'))

@section('content')

<section class="about-page">

    <div class="container">

        <!-- About Introduction -->
        <div class="about-hero">

            <!-- Left: Profile Image -->
            <div class="about-visual">

                <div class="about-image-frame">
                    <img
                        src="{{ asset('images/black.jpg') }}"
                        alt="{{ __('messages.hello_im') }}"
                    >
                </div>

                <div class="about-image-caption">
                    <span class="caption-line"></span>
                    <span>{{ __('messages.about_label') }}</span>
                </div>

            </div>

            <!-- Right: About Information -->
            <div class="about-content">

                <span class="about-label">
                    {{ __('messages.about_label') }}
                </span>

                <h1>
                    {{ __('messages.about_title') }}
                    <span>{{ __('messages.about_me') }}</span>
                </h1>

                <h2>
                    {{ __('messages.hello_im') }}
                </h2>

                <p>
                    {{ __('messages.about_intro_1') }}
                </p>

                <p>
                    {{ __('messages.about_intro_2') }}
                </p>

                <p>
                    {{ __('messages.about_intro_3') }}
                </p>

                <div class="about-details">

                    <div>
                        <span class="detail-label">
                            {{ __('messages.field') }}
                        </span>

                        <strong>
                            {{ __('messages.field_value') }}
                        </strong>
                    </div>

                    <div>
                        <span class="detail-label">
                            {{ __('messages.interest') }}
                        </span>

                        <strong>
                            {{ __('messages.interest_value') }}
                        </strong>
                    </div>

                    <div>
                        <span class="detail-label">
                            {{ __('messages.current_focus') }}
                        </span>

                        <strong>
                            {{ __('messages.current_focus_value') }}
                        </strong>
                    </div>

                </div>

            </div>

        </div>


        <!-- Information Sections -->
        <div class="about-sections">

            <div class="about-section-heading">

                <span class="about-label">
                    {{ __('messages.my_journey') }}
                </span>

                <h2>
                    {{ __('messages.journey_title') }}
                    <span>
                        {{ __('messages.journey_title_highlight') }}
                    </span>
                </h2>

                <p>
                    {{ __('messages.journey_description') }}
                </p>

            </div>


            <div class="about-info-grid">

                <!-- Education -->
                <div class="about-info-card">

                    <div class="info-icon">
                        <i class="bi bi-mortarboard"></i>
                    </div>

                    <h3>
                        {{ __('messages.education_title') }}
                    </h3>

                    <p>
                        {{ __('messages.education_description') }}
                    </p>

                </div>


                <!-- Learning -->
                <div class="about-info-card">

                    <div class="info-icon">
                        <i class="bi bi-code-slash"></i>
                    </div>

                    <h3>
                        {{ __('messages.learning_title') }}
                    </h3>

                    <p>
                        {{ __('messages.learning_description') }}
                    </p>

                </div>


                <!-- Goals -->
                <div class="about-info-card">

                    <div class="info-icon">
                        <i class="bi bi-rocket-takeoff"></i>
                    </div>

                    <h3>
                        {{ __('messages.goals_title') }}
                    </h3>

                    <p>
                        {{ __('messages.goals_description') }}
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
