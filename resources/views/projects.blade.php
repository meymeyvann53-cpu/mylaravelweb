
@extends('layouts.app')

@section('title', __('messages.projects') . ' - ' . __('messages.myPortfolio'))

@section('content')

<div class="projects-page">

    <div class="container py-5">

        <!-- HEADING -->
        <div class="text-center mb-5">

            <p class="projects-subtitle">
                {{ __('messages.projects_label') }}
            </p>

            <h1 class="projects-title">

                {{ __('messages.projects_title') }}

                <span>
                    {{ __('messages.projects_title_highlight') }}
                </span>

            </h1>

            <p class="projects-description">
                {{ __('messages.projects_description') }}
            </p>

        </div>


        <!-- PROJECT CARDS -->
        <div class="row g-4">


            <!-- PROJECT 1 -->
            <div class="col-md-6 col-lg-4">

                <div class="project-card h-100">

                    <div class="project-image">

                        <img
                            src="{{ asset('images/port_htmlcss_serv.png') }}"
                            alt="{{ __('messages.portfolio_image_alt') }}"
                        >

                        <span class="project-number">01</span>

                    </div>


                    <div class="project-content">

                        <p class="project-category">
                            {{ __('messages.web_development_category') }}
                        </p>

                        <h3>
                            {{ __('messages.portfolio_project') }}
                        </h3>

                        <p class="project-description">
                            {{ __('messages.portfolio_project_description') }}
                        </p>


                        <div class="project-technologies">

                            <span>HTML</span>
                            <span>CSS</span>
                            <span>JavaScript</span>
                            <span>Bootstrap</span>

                        </div>


                        <div class="project-links">

                            <a
                                href="https://meymeyvann53-cpu.github.io/myPortfolio/"
                                class="project-btn"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                {{ __('messages.view_project') }}
                            </a>

                            <a href="#" class="project-source">
                                {{ __('messages.source_code') }} ↗
                            </a>

                        </div>

                    </div>

                </div>

            </div>


            <!-- PROJECT 2 -->
            <div class="col-md-6 col-lg-4">

                <div class="project-card h-100">

                    <div class="project-image">

                        <img
                            src="{{ asset('images/dashbord_res.png') }}"
                            alt="{{ __('messages.restaurant_management_image_alt') }}"
                        >

                        <span class="project-number">02</span>

                    </div>


                    <div class="project-content">

                        <p class="project-category">
                            {{ __('messages.database_category') }}
                        </p>

                        <h3>
                            {{ __('messages.restaurant_management') }}
                        </h3>

                        <p class="project-description">
                            {{ __('messages.restaurant_management_description') }}
                        </p>


                        <div class="project-technologies">

                            <span>PHP</span>
                            <span>MySQL</span>
                            <span>Bootstrap</span>

                        </div>


                        <div class="project-links">

                            <a
                                href="https://meymey-restaurant.infinityfreeapp.com/php/index.php"
                                class="project-btn"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                {{ __('messages.view_project') }}
                            </a>

                            <a href="#" class="project-source">
                                {{ __('messages.source_code') }} ↗
                            </a>

                        </div>

                    </div>

                </div>

            </div>


            <!-- PROJECT 3 -->
            <div class="col-md-6 col-lg-4">

                <div class="project-card h-100">

                    <div class="project-image">

                        <img
                            src="{{ asset('images/about_user.png') }}"
                            alt="{{ __('messages.restaurant_image_alt') }}"
                        >

                        <span class="project-number">03</span>

                    </div>


                    <div class="project-content">

                        <p class="project-category">
                            {{ __('messages.learning_category') }}
                        </p>

                        <h3>
                            {{ __('messages.restaurant_project') }}
                        </h3>

                        <p class="project-description">
                            {{ __('messages.restaurant_project_description') }}
                        </p>


                        <div class="project-technologies">

                            <span>Laravel</span>
                            <span>PHP</span>
                            <span>MySQL</span>

                        </div>


                        <div class="project-links">

                            <a
                                href="https://meymey-restaurant.infinityfreeapp.com/user_interface/"
                                class="project-btn"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                {{ __('messages.view_project') }}
                            </a>

                            <a href="#" class="project-source">
                                {{ __('messages.source_code') }} ↗
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- BOTTOM MESSAGE -->
        <div class="projects-message text-center mt-5">

            <h3>
                {{ __('messages.more_projects') }}
            </h3>

            <p>
                {{ __('messages.more_projects_description') }}
            </p>

        </div>

    </div>

</div>

@endsection
