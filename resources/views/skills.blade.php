
@extends('layouts.app')

@section('title', __('messages.skills') . ' - ' . __('messages.myPortfolio'))

@section('content')

<div class="skills-page">
    <div class="container py-5">

        <!-- Page Heading -->
        <div class="text-center mb-5">
            <p class="skills-subtitle">
                {{ __('messages.skills_subtitle') }}
            </p>

            <h1 class="skills-title">
                {{ __('messages.skills_title') }}
                <span>{{ __('messages.skills_title_highlight') }}</span>
            </h1>

            <p class="skills-description">
                {{ __('messages.skills_description') }}
            </p>
        </div>

        <div class="row g-4">

            <!-- Frontend Skills -->
            <div class="col-lg-6">
                <div class="skill-card h-100">
                    <div class="skill-card-heading">
                        <div class="skill-icon">💻</div>
                        <div>
                            <h3>{{ __('messages.frontend_development') }}</h3>
                            <p>{{ __('messages.frontend_description') }}</p>
                        </div>
                    </div>

                    <div class="skill-item">
                        <div class="skill-info">
                            <span>HTML</span>
                            <span>75%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: 75%"></div>
                        </div>
                    </div>

                    <div class="skill-item">
                        <div class="skill-info">
                            <span>CSS</span>
                            <span>65%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: 65%"></div>
                        </div>
                    </div>

                    <div class="skill-item">
                        <div class="skill-info">
                            <span>JavaScript</span>
                            <span>35%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: 35%"></div>
                        </div>
                    </div>

                    <div class="skill-item">
                        <div class="skill-info">
                            <span>Bootstrap</span>
                            <span>60%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: 60%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Backend Skills -->
            <div class="col-lg-6">
                <div class="skill-card h-100">
                    <div class="skill-card-heading">
                        <div class="skill-icon">⚙️</div>
                        <div>
                            <h3>{{ __('messages.backend_development') }}</h3>
                            <p>{{ __('messages.backend_description') }}</p>
                        </div>
                    </div>

                    <div class="skill-item">
                        <div class="skill-info">
                            <span>PHP</span>
                            <span>45%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: 45%"></div>
                        </div>
                    </div>

                    <div class="skill-item">
                        <div class="skill-info">
                            <span>Laravel</span>
                            <span>30%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: 30%"></div>
                        </div>
                    </div>

                    <div class="skill-item">
                        <div class="skill-info">
                            <span>MySQL</span>
                            <span>40%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: 40%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Development Tools -->
            <div class="col-lg-6">
                <div class="skill-card h-100">
                    <div class="skill-card-heading">
                        <div class="skill-icon">🛠️</div>
                        <div>
                            <h3>{{ __('messages.development_tools') }}</h3>
                            <p>{{ __('messages.development_tools_description') }}</p>
                        </div>
                    </div>

                    <div class="skill-badges">
                        <span>VS Code</span>
                        <span>Git</span>
                        <span>GitHub</span>
                        <span>NetBeans</span>
                        <span>Terminal</span>
                    </div>
                </div>
            </div>

            <!-- Other Knowledge -->
            <div class="col-lg-6">
                <div class="skill-card h-100">
                    <div class="skill-card-heading">
                        <div class="skill-icon">🌐</div>
                        <div>
                            <h3>{{ __('messages.other_knowledge') }}</h3>
                            <p>{{ __('messages.other_knowledge_description') }}</p>
                        </div>
                    </div>

                    <div class="skill-badges">
                        <span>{{ __('messages.networking') }}</span>
                        <span>SQL</span>
                        <span>{{ __('messages.linux_basics') }}</span>
                        <span>{{ __('messages.responsive_design') }}</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Learning Message -->
        <div class="learning-message text-center mt-5">
            <h3>{{ __('messages.always_learning') }}</h3>
            <p>
                {{ __('messages.learning_description') }}
            </p>
        </div>

    </div>
</div>

@endsection
