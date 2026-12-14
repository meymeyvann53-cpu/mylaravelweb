
<nav class="navbar navbar-expand-lg custom-header sticky-top"
     style="background-color: #12345A !important;">

    <!-- Animated Network Background -->
    <canvas class="navbar-particles"></canvas>

    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand"
           href="{{ route('home') }}"
           style="color: #00E5FF !important;
                  -webkit-text-fill-color: #00E5FF !important;
                  font-weight: 800;">

            {{ __('messages.portfolio') }}<span
                style="color: #00E5FF !important;
                       -webkit-text-fill-color: #00E5FF !important;">.</span>
        </a>

        <!-- Mobile Menu Button -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Menu -->
        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">
                        {{ __('messages.home') }}
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                       href="{{ route('about') }}">
                        {{ __('messages.about') }}
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('skills') ? 'active' : '' }}"
                       href="{{ route('skills') }}">
                        {{ __('messages.skills') }}
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('projects') ? 'active' : '' }}"
                       href="{{ route('projects') }}">
                        {{ __('messages.projects') }}
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('experience') ? 'active' : '' }}"
                       href="{{ route('experience') }}">
                        {{ __('messages.experience') }}
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('education') ? 'active' : '' }}"
                       href="{{ route('education') }}">
                        {{ __('messages.education') }}
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                       href="{{ route('contact') }}">
                        {{ __('messages.contact') }}
                    </a>
                </li>

            </ul>

            <!-- Language and Theme Buttons -->
            <div class="nav-tools d-flex align-items-center gap-3 ms-lg-3">

                <!-- Language Switch -->
                <div class="language-switch">

                    <a href="{{ route('language.switch', 'en') }}"
                       class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">
                        EN
                    </a>

                    <span>|</span>

                    <a href="{{ route('language.switch', 'kh') }}"
                       class="{{ app()->getLocale() === 'kh' ? 'active' : '' }}">
                        ខ្មែរ
                    </a>

                </div>

                <!-- Day / Night Toggle -->
                <button
                    type="button"
                    class="theme-toggle"
                    id="theme-toggle"
                    aria-label="Switch theme"
                    title="Switch Day / Night Mode">

                    <span id="theme-icon">Light</span>
                    <span id="theme-text">Dark</span>

                </button>

            </div>

        </div>
    </div>
</nav>
