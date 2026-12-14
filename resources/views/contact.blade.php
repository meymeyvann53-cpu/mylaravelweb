
@extends('layouts.app')

@section('title', __('messages.contact') . ' - ' . __('messages.myPortfolio'))

@section('content')

<div class="contact-page">

    <!-- HERO SECTION -->
    <section class="contact-hero container">

        <h1>
            {{ __('messages.contact_title') }}
            <span>{{ __('messages.contact_title_highlight') }}</span>
        </h1>

        <p>
            {{ __('messages.contact_description') }}
        </p>

    </section>


    <!-- CONTACT CONTENT -->
    <section class="container contact-container">

        <div class="row g-4">

            <!-- LEFT SIDE -->
            <div class="col-lg-5">

                <div class="contact-info-panel">

                    <h2>
                        {{ __('messages.get_in_touch') }}
                    </h2>

                    <p class="contact-info-description">
                        {{ __('messages.contact_info_description') }}
                    </p>


                    <!-- EMAIL -->
                    <div class="contact-info-item">

                        <div class="contact-icon">
                            ✉
                        </div>

                        <div>
                            <span>
                                {{ __('messages.email') }}
                            </span>

                            <a href="mailto:meymeyvann53@gmail.com">
                                meymeyvann53@gmail.com
                            </a>
                        </div>

                    </div>


                    <!-- LOCATION -->
                    <div class="contact-info-item">

                        <div class="contact-icon">
                            ◎
                        </div>

                        <div>
                            <span>
                                {{ __('messages.location') }}
                            </span>

                            <a href="https://maps.app.goo.gl/ErdvqJrGe7YHZ5Y3A"
                               target="_blank"
                               rel="noopener noreferrer">

                                {{ __('messages.view_location') }}

                            </a>
                        </div>

                    </div>


                    <!-- GITHUB -->
                    <div class="contact-info-item">

                        <div class="contact-icon">
                            ◈
                        </div>

                        <div>
                            <span>
                                {{ __('messages.github') }}
                            </span>

                            <a href="https://github.com/meymeyvann53-cpu"
                               target="_blank"
                               rel="noopener noreferrer">

                                {{ __('messages.view_github') }}

                            </a>
                        </div>

                    </div>


                    <!-- FACEBOOK -->
                    <div class="contact-info-item">

                        <div class="contact-icon">
                            f
                        </div>

                        <div>
                            <span>
                                {{ __('messages.facebook') }}
                            </span>

                            <a href="https://web.facebook.com/vann.meymey.56"
                               target="_blank"
                               rel="noopener noreferrer">

                                {{ __('messages.facebook_page') }}

                            </a>
                        </div>

                    </div>


                    <!-- TELEGRAM -->
                    <div class="contact-info-item">

                        <div class="contact-icon">
                            ➤
                        </div>

                        <div>
                            <span>
                                {{ __('messages.telegram') }}
                            </span>

                            <a href="https://t.me/meymeyvann"
                               target="_blank"
                               rel="noopener noreferrer">

                                {{ __('messages.send_message_link') }}

                            </a>
                        </div>

                    </div>


                    <!-- AVAILABILITY -->
                    <div class="availability-card">

                        <span class="status-dot"></span>

                        <div>

                            <h5>
                                {{ __('messages.availability_title') }}
                            </h5>

                            <p>
                                {{ __('messages.availability_description') }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <!-- RIGHT SIDE CONTACT FORM -->
            <div class="col-lg-7">

                <div class="contact-form-panel">

                    <div class="form-heading">

                        <h2>
                            {{ __('messages.send_message_title') }}
                        </h2>

                        <p>
                            {{ __('messages.form_description') }}
                        </p>

                    </div>


                    <form action="#" method="POST">

                        @csrf

                        <div class="row">

                            <!-- NAME -->
                            <div class="col-md-6 mb-4">

                                <label for="name">
                                    {{ __('messages.your_name') }}
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="contact-input"
                                    placeholder="{{ __('messages.enter_name') }}"
                                    required
                                >

                            </div>


                            <!-- EMAIL -->
                            <div class="col-md-6 mb-4">

                                <label for="email">
                                    {{ __('messages.your_email') }}
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="contact-input"
                                    placeholder="{{ __('messages.enter_email') }}"
                                    required
                                >

                            </div>


                            <!-- SUBJECT -->
                            <div class="col-12 mb-4">

                                <label for="subject">
                                    {{ __('messages.subject') }}
                                </label>

                                <input
                                    type="text"
                                    id="subject"
                                    name="subject"
                                    class="contact-input"
                                    placeholder="{{ __('messages.enter_subject') }}"
                                    required
                                >

                            </div>


                            <!-- MESSAGE -->
                            <div class="col-12 mb-4">

                                <label for="message">
                                    {{ __('messages.message') }}
                                </label>

                                <textarea
                                    id="message"
                                    name="message"
                                    rows="6"
                                    class="contact-input contact-textarea"
                                    placeholder="{{ __('messages.write_message') }}"
                                    required
                                ></textarea>

                            </div>


                            <!-- BUTTON -->
                            <div class="col-12">

                                <button
                                    type="submit"
                                    class="contact-submit-btn"
                                >

                                    {{ __('messages.send_message_button') }}

                                    <span>→</span>

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection
