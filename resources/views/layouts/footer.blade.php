
<footer class="custom-footer text-light mt-5 py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5> {{ __('messages.myPortfolio') }}</h5>
                <p> {{ __('messages.des_footer') }}</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5>{{ __('messages.quicklink') }}</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-white text-decoration-none">{{ __('messages.home') }}</a></li>
                    <li><a href="{{ route('about') }}" class="text-white text-decoration-none">{{ __('messages.about') }}</a></li>
                    <li><a href="{{ route('contact') }}" class="text-white text-decoration-none">{{ __('messages.contact') }}</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h5>{{ __('messages.contact') }}</h5>
                <p>Email: meymeyvann53@gmail.com</p>
                <p>{{ __('messages.phone') }}:+855 966 851 662</p>
            </div>
        </div>
        <hr>
        <p class="text-center mb-0">
            &copy; {{ date('Y') }} MeyMey Vann -Portfolio
        </p>
    </div>
</footer>