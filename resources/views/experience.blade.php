
@extends('layouts.app')

@section('title', __('messages.experience_title') . ' - ' . __('messages.myPortfolio'))

@section('content')

<div class="container py-5 experience-page">

    <!-- PAGE HEADER -->
    <div class="text-center mb-5">

        <h1 class="page-title">
            {{ __('messages.experience_title') }}
        </h1>

        <p class="page-subtitle">
            {{ __('messages.experience_subtitle') }}
        </p>

    </div>


    <!-- EXPERIENCE TIMELINE -->
    <div class="timeline">

        <!-- EXPERIENCE 1 -->
        <div class="experience-card">

            <span class="experience-date">
                {{ __('messages.current') }}
            </span>

            <h3>
                {{ __('messages.web_development_learner') }}
            </h3>

            <h5>
                {{ __('messages.personal_learning') }}
            </h5>

            <p>
                {{ __('messages.experience_description_1') }}
            </p>

            <ul>
                <li>{{ __('messages.learning_html_css_js') }}</li>
                <li>{{ __('messages.practicing_php_laravel') }}</li>
                <li>{{ __('messages.learning_bootstrap') }}</li>
                <li>{{ __('messages.practicing_mysql') }}</li>
            </ul>

        </div>


        <!-- EXPERIENCE 2 -->
        <div class="experience-card">

            <span class="experience-date">
                {{ __('messages.academic_projects') }}
            </span>

            <h3>
                {{ __('messages.student_project_development') }}
            </h3>

            <h5>
                {{ __('messages.university_practice') }}
            </h5>

            <p>
                {{ __('messages.experience_description_2') }}
            </p>

            <ul>
                <li>{{ __('messages.created_web_pages') }}</li>
                <li>{{ __('messages.practiced_javascript') }}</li>
                <li>{{ __('messages.worked_php_mysql') }}</li>
            </ul>

        </div>


        <!-- EXPERIENCE 3 -->
        <div class="experience-card">

            <span class="experience-date">
                {{ __('messages.future_goal') }}
            </span>

            <h3>
                {{ __('messages.future_web_developer') }}
            </h3>

            <h5>
                {{ __('messages.career_development') }}
            </h5>

            <p>
                {{ __('messages.experience_description_3') }}
            </p>

        </div>

    </div>

</div>

@endsection
