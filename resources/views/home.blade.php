
@extends('layouts.app')

@section('title', __('messages.home_title') . ' - ' . __('messages.myPortfolio'))

@section('content')

<div class="home-hero">

    <div class="container">

        <div class="row align-items-center min-vh-75">

            <!-- LEFT SIDE: INTRODUCTION -->
            <div class="col-lg-7 home-intro">

                <span class="hero-label">

                    <span class="status-dot"></span>

                    {{ __('messages.welcome_portfolio') }}

                </span>


                <h1>

                    {{ __('messages.hello_i') }}

                    <span class="gradient-text">
                        {{ __('messages.web_developer_learner') }}
                    </span>

                    {{ __('messages.learner') }}

                </h1>


                <h3>
                    {{ __('messages.welcome_home') }}
                </h3>


                <p class="hero-description">

                    {{ __('messages.home_description') }}

                </p>


                <!-- BUTTONS -->
                <div class="hero-buttons">

                    <a href="{{ route('about') }}" class="btn-neon">

                        {{ __('messages.learn_more_about_me') }}

                        <span>→</span>

                    </a>


                    <a href="{{ route('contact') }}" class="btn-outline-neon">

                        {{ __('messages.contact_me') }}

                    </a>

                </div>


                <!-- TECHNOLOGIES -->
                <div class="hero-tech">

                    <span>HTML</span>
                    <span>CSS</span>
                    <span>JavaScript</span>
                    <span>PHP</span>
                    <span>Laravel</span>

                </div>

            </div>


            <!-- RIGHT SIDE: PROFILE -->
            <div class="col-md-5 mt-4 mb-4">

                <div class="profile-box d-flex flex-column align-items-center text-center">

                    <h2>
                        {{ __('messages.my_profile') }}
                    </h2>

                    <img
                        src="{{ asset('images/myphoto.jpg') }}"
                        alt="{{ __('messages.profile_image_alt') }}"
                        class="profile-photo"
                    >

                </div>

            </div>

        </div>

    </div>

</div>


<script>

    document.addEventListener('DOMContentLoaded', function () {

        const card = document.getElementById('holoCard');

        if (!card) return;

        // 3D movement when the mouse moves over the card
        card.addEventListener('pointermove', function (event) {

            const rect = card.getBoundingClientRect();

            const x = event.clientX - rect.left;
            const y = event.clientY - rect.top;

            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            const rotateY = ((x - centerX) / centerX) * 10;
            const rotateX = ((centerY - y) / centerY) * 10;

            card.style.setProperty('--rotateX', rotateX + 'deg');
            card.style.setProperty('--rotateY', rotateY + 'deg');

            card.style.setProperty('--mouseX', (x / rect.width) * 100 + '%');
            card.style.setProperty('--mouseY', (y / rect.height) * 100 + '%');

            card.classList.add('is-active');

        });


        // Reset card when the mouse leaves
        card.addEventListener('pointerleave', function () {

            card.style.setProperty('--rotateX', '0deg');
            card.style.setProperty('--rotateY', '0deg');

            card.style.setProperty('--mouseX', '50%');
            card.style.setProperty('--mouseY', '50%');

            card.classList.remove('is-active');

        });

    });

</script>

@endsection
