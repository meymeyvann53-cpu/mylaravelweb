
@extends('layouts.app')

@section('title', __('messages.study_title') . ' - ' . __('messages.myPortfolio'))

@section('content')

<div class="container py-5 study-page">

    <!-- PAGE HEADER -->
    <div class="text-center mb-5">

        <h1 class="page-title">
            {{ __('messages.study_title') }}
        </h1>

        <p class="page-subtitle">
            {{ __('messages.study_subtitle') }}
        </p>

    </div>


    <!-- EDUCATION CARD -->
    <div class="study-card">

        <h2>
            {{ __('messages.university_student') }}
        </h2>

        <h4>
            {{ __('messages.year_3_student') }}
        </h4>

        <p class="study-description">
            {{ __('messages.study_description') }}
        </p>

        <div class="study-details">

            <p>
                <strong>{{ __('messages.education_level') }}:</strong>
                {{ __('messages.bachelor_degree') }}
            </p>

            <p>
                <strong>{{ __('messages.current_year') }}:</strong>
                {{ __('messages.year_3') }}
            </p>

            <p>
                <strong>{{ __('messages.field_of_study') }}:</strong>
                {{ __('messages.information_technology') }}
            </p>

            <p>
                <strong>{{ __('messages.learning_focus') }}:</strong>
                {{ __('messages.web_development') }}
            </p>

        </div>

    </div>


    <!-- WHAT I AM LEARNING -->
    <h2 class="text-center learning-title">
        {{ __('messages.what_learning') }}
    </h2>

    <div class="row g-4 mt-2">

        <!-- FRONTEND -->
        <div class="col-md-4">

            <div class="learning-card">

                 <h4>Frontend Development</h4>
                <p>HTML, CSS, JavaScript and Bootstrap.</p>

            </div>

        </div>


        <!-- BACKEND -->
        <div class="col-md-4">

            <div class="learning-card">

               <h4>Backend Development</h4>
                <p>PHP, Laravel and MySQL.</p>

            </div>

        </div>


        <!-- PROGRAMMING -->
        <div class="col-md-4">

            <div class="learning-card">

                <h4>
                    {{ __('messages.programming') }}
                </h4>

                <p>
                    {{ __('messages.programming_description') }}
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
