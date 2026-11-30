<x-new.layout-component>
    <x-slot name="body">

        <main>

            <section class="ui-main-section ui-cta-login">

                <div data-w-id="b9ff7d8e-3357-e943-2a1f-73b06a66319f" style="width:50%" class="ui-hero-animation-div">
                </div>
                <div data-w-id="22626249-b95c-1fb7-8e33-4c7e52b5e13c" style="width:50%"
                    class="ui-hero-animation-div ui-right">
                </div>




                <div style="padding-top:100px" class="w-layout-blockcontainer ui-container w-container">
                    <div class="ui-cta-wrapper">
                        <div class="ui-common-div">
                            <div data-w-id="54e15092-f59e-a7ab-09a2-0ea5bc4a1a5d" class="ui-small-paragraph"> {{ __('Register to begin') }}
                            </div>
                            <h1 data-w-id="54e15092-f59e-a7ab-09a2-0ea5bc4a1a5f" class="ui-cta-heading">{{ __('Welcome to our platform! Your journey starts here.') }}</h1>
                            <p data-w-id="54e15092-f59e-a7ab-09a2-0ea5bc4a1a61"
                                class="ui-small-paragraph ui-cta-paragraph">
                                {{ __('I&M Limited: Redefining how global organizations discover, build, and work with exceptional talent across borders..') }}</p>
                        </div>

                    </div>
                </div>
            </section>






            <section id="contact" class="ui-main-section">
                <div class="w-layout-blockcontainer ui-container w-container">
                    <div class="w-layout-grid ui-contact-grid">
                        <div class="ui-contact-div">
                            <div class="ui-contact-wrapper-div">
                                <div data-w-id="0618073a-11e3-4c98-ced6-4d6913b06b90" style="opacity:0"
                                    class="ui-common-div">
                                    <div class="ui-small-paragraph ui-orange-color-text">{{ __('Welcome!') }}</div>
                                    <h2 class="ui-contact-heading">{{ __('Create Account') }} <i class="fa fa-arrow-right"></i></h2>
                                    {{-- <p class="ui-small-paragraph ui-contact-paragraph">Reach out to our team for questions,
                                    support, or guidance. We’ll get back to you with clear answers and next
                                    steps.<br /><br />Every day, 9 AM–8 PM ET</p> --}}
                                </div>
                                {{-- <div data-w-id="cda9e9df-2475-7b5c-faad-acfcad7beff8" style="opacity:0"
                                class="ui-contact-detail-div">
                                <div class="ui-contact-info-div">
                                    <div class="ui-contact-icon-box">
                                        <div class="ui-contact-icon w-embed"><svg viewBox="0 0 22 22" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M12.3982 3.94694C12.4215 3.85968 12.4618 3.77789 12.5168 3.70622C12.5718 3.63455 12.6403 3.57441 12.7185 3.52924C12.7967 3.48407 12.8831 3.45475 12.9726 3.44296C13.0622 3.43117 13.1532 3.43714 13.2404 3.46053C14.5149 3.79306 15.6777 4.45933 16.6091 5.39072C17.5405 6.3221 18.2068 7.48493 18.5393 8.75944C18.5627 8.84667 18.5687 8.93766 18.5569 9.02721C18.5451 9.11675 18.5158 9.2031 18.4706 9.28131C18.4254 9.35952 18.3653 9.42806 18.2936 9.48303C18.2219 9.53799 18.1401 9.57829 18.0529 9.60162C17.9948 9.61688 17.935 9.62467 17.875 9.62483C17.7235 9.62482 17.5762 9.57478 17.4561 9.48246C17.336 9.39015 17.2497 9.26075 17.2107 9.11436C16.9395 8.07393 16.3957 7.12465 15.6354 6.36438C14.8752 5.6041 13.9259 5.06033 12.8855 4.78912C12.7981 4.76588 12.7163 4.72564 12.6445 4.67072C12.5727 4.6158 12.5125 4.54727 12.4672 4.46905C12.422 4.39083 12.3926 4.30445 12.3807 4.21487C12.3689 4.12528 12.3748 4.03423 12.3982 3.94694ZM12.198 7.53912C13.383 7.85537 14.1445 8.61678 14.4607 9.80186C14.4997 9.94825 14.586 10.0777 14.7061 10.17C14.8262 10.2623 14.9735 10.3123 15.125 10.3123C15.185 10.3122 15.2448 10.3044 15.3029 10.2891C15.3901 10.2658 15.4719 10.2255 15.5436 10.1705C15.6153 10.1156 15.6754 10.047 15.7206 9.96881C15.7658 9.8906 15.7951 9.80425 15.8069 9.71471C15.8187 9.62516 15.8127 9.53417 15.7893 9.44694C15.3493 7.80037 14.1995 6.65053 12.5529 6.21053C12.3767 6.16346 12.189 6.18831 12.0312 6.27961C11.8733 6.37091 11.7582 6.52118 11.7111 6.69737C11.6641 6.87355 11.6889 7.06121 11.7802 7.21907C11.8715 7.37693 12.0218 7.49206 12.198 7.53912ZM19.2397 15.7333C19.0865 16.8977 18.5146 17.9666 17.6309 18.7403C16.7471 19.5139 15.612 19.9394 14.4375 19.9373C7.61406 19.9373 2.0625 14.3858 2.0625 7.56233C2.06039 6.38781 2.4859 5.25269 3.25955 4.36897C4.0332 3.48525 5.10208 2.91337 6.26656 2.76014C6.56103 2.72418 6.85923 2.78443 7.11664 2.93187C7.37406 3.07932 7.57689 3.30607 7.69484 3.57826L9.50984 7.63022V7.64053C9.60015 7.84889 9.63745 8.07637 9.61841 8.30266C9.59936 8.52894 9.52457 8.74699 9.4007 8.93733C9.38523 8.96053 9.36891 8.98201 9.35172 9.0035L7.5625 11.1244C8.20617 12.4324 9.5743 13.7885 10.8995 14.4339L12.9912 12.6541C13.0117 12.6369 13.0332 12.6208 13.0556 12.606C13.2458 12.4792 13.4646 12.4017 13.6922 12.3807C13.9198 12.3597 14.1491 12.3958 14.3593 12.4857L14.3705 12.4908L18.419 14.305C18.6917 14.4225 18.919 14.6252 19.0669 14.8826C19.2148 15.1401 19.2754 15.4385 19.2397 15.7333ZM17.875 15.5614C17.875 15.5614 17.869 15.5614 17.8655 15.5614L13.8265 13.7524L11.7339 15.5322C11.7136 15.5494 11.6924 15.5654 11.6703 15.5803C11.4724 15.7123 11.2437 15.7907 11.0065 15.8079C10.7692 15.8251 10.5316 15.7804 10.3168 15.6783C8.70719 14.9005 7.10273 13.3081 6.32414 11.7157C6.22104 11.5024 6.17478 11.2662 6.18983 11.0298C6.20489 10.7934 6.28076 10.5649 6.41008 10.3665C6.42465 10.3432 6.44103 10.321 6.45906 10.3003L8.25 8.17678L6.44531 4.13772C6.44497 4.13429 6.44497 4.13083 6.44531 4.1274C5.61194 4.23611 4.84677 4.64489 4.2931 5.27717C3.73944 5.90946 3.43525 6.72189 3.4375 7.56233C3.44068 10.4787 4.60063 13.2748 6.66284 15.337C8.72505 17.3992 11.5211 18.5591 14.4375 18.5623C15.2774 18.5652 16.0896 18.2621 16.7223 17.7096C17.3549 17.1572 17.7647 16.3932 17.875 15.5605V15.5614Z"
                                                    fill="white" />
                                            </svg></div>
                                    </div>
                                    <div class="ui-small-paragraph ui-contact-info-text">Phone support hours:</div>
                                    <div class="ui-paragraph">Toll-free: (123) 123-4567</div>
                                </div>
                                <div class="ui-contact-info-div">
                                    <div class="ui-contact-icon-box">
                                        <div class="ui-contact-icon w-embed"><svg viewBox="0 0 22 22" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M19.25 4.125H2.75C2.56766 4.125 2.3928 4.19743 2.26386 4.32636C2.13493 4.4553 2.0625 4.63016 2.0625 4.8125V16.5C2.0625 16.8647 2.20737 17.2144 2.46523 17.4723C2.72309 17.7301 3.07283 17.875 3.4375 17.875H18.5625C18.9272 17.875 19.2769 17.7301 19.5348 17.4723C19.7926 17.2144 19.9375 16.8647 19.9375 16.5V4.8125C19.9375 4.63016 19.8651 4.4553 19.7361 4.32636C19.6072 4.19743 19.4323 4.125 19.25 4.125ZM11 11.4426L4.51773 5.5H17.4823L11 11.4426ZM8.48289 11L3.4375 15.6243V6.3757L8.48289 11ZM9.50039 11.9324L10.5316 12.882C10.6585 12.9985 10.8244 13.0631 10.9966 13.0631C11.1687 13.0631 11.3346 12.9985 11.4615 12.882L12.4927 11.9324L17.4771 16.5H4.51773L9.50039 11.9324ZM13.5171 11L18.5625 6.37484V15.6252L13.5171 11Z"
                                                    fill="white" />
                                            </svg></div>
                                    </div>
                                    <div class="ui-small-paragraph ui-contact-info-text">Replies within 2 business days:
                                    </div>
                                    <div class="ui-paragraph">Email Us at: support@name.com</div>
                                </div>
                            </div> --}}
                            </div>
                        </div>
                        <div class="ui-contact-div">
                            <div data-w-id="1345066b-4c5a-d231-9ea4-b9133ae6e27c" style="opacity:0"
                                class="ui-contact-form-wrapper">
                                <div class="ui-contact-form-block w-form">
                                    <form id="wf-form-Contact-Form" action="{{route('clint_reg')}}" name="wf-form-Contact-Form" data-name="Contact Form"
                                        method="POST" class="ui-form" data-wf-page-id="693310ec12ccb07495272b21"
                                        data-wf-element-id="a02f20df-07e7-5b07-3e5a-fea7f7633cff">
                                        <div class="w-layout-grid ui-form-grid">

                                            @csrf

                                            <input
                                                class="ui-input w-node-b0aedaf5-67c9-7632-abdb-f20367399d2b-95272b21 w-input"
                                                name="name" data-name="Number" placeholder="{{ __('Enter name') }}"
                                                type="name" />

                                            <input
                                                class="ui-input w-node-b0aedaf5-67c9-7632-abdb-f20367399d2b-95272b21 w-input"
                                                name="code" value="3188" data-name="Number"
                                                type="hidden" />

                                            

                                            <input
                                                class="ui-input w-node-b0aedaf5-67c9-7632-abdb-f20367399d2b-95272b21 w-input"
                                                name="email" data-name="Number" placeholder="{{ __('Enter email') }}"
                                                type="email" />



                                            <input
                                                class="ui-input w-node-b20691c0-cdd9-501b-782e-d6e789f4283f-95272b21 w-input"
                                                maxlength="256" name="password" data-name="Password"
                                                placeholder="{{ __('Password') }}" type="password" id="password" />

                                            <input
                                                class="ui-input w-node-b20691c0-cdd9-501b-782e-d6e789f4283f-95272b21 w-input"
                                                maxlength="256" name="password_confirmation" data-name="Password"
                                                placeholder="{{ __('Confirm Password') }}" type="password" id="password" />

                                            <select
                                                id="General-inquiry" name="rob" data-name="General inquiry"
                                                aria-label="{{ __('select Inquiry') }}"
                                                class="ui-input w-node-_0b2d16cb-743c-44b8-7af1-c044c410868b-95272b21 w-select">
                                                <option selected disabled>{{ __('Choose yes and submit') }}</option>
                                                <option value="clinton">{{ __('Yes') }}</option>
                                                <option value="notclinton">{{ __('No') }}</option>
                                                
                                            </select>

                         
                                        </div>
                                       

                                        <div
                                            style="display:flex; justify-content:space-between;
                                                align-items:center; flex-wrap:wrap;
                                                gap:12px; margin:20px 0;">

                                            <label
                                                style="display:flex; align-items:center;
                                                    gap:8px; color:#fff; font-size:14px;
                                                    cursor:pointer;">
                                                <input type="checkbox" name="remember" value="1"
                                                    style="accent-color:#cf4c00;">
                                                {{ __('Remember me') }}
                                            </label>

                                           

                                        </div>

                                        @if ($errors->any())
                                            <div
                                                style="color:#cf4c00; font-size:14px;
                                                    margin-bottom:15px;">
                                                {{ $errors->first() }}
                                            </div>
                                        @endif



                                        <button type="submit"
                                            style="width: 100%; height: 48px; margin-top: 24px; border: none; border-radius: 8px; background: #cf4c00; color: #000; font-size: 13px; font-weight: 700; letter-spacing: 1px; cursor: pointer;">
                                            {{ __('REGISTER') }} <span style="margin-left: 8px;">&#8594;</span>
                                        </button>

                                        <div class="ui-small-paragraph" style="text-align:center; margin-top:20px;">
                                            {{ __('Already have an account?') }}
                                            <a href="{{ route('login') }}"
                                                style="color:#cf4c00; text-decoration:none;">
                                                {{ __('Login') }}
                                            </a>
                                        </div>

                                    </form>
                                    <div class="ui-success-message w-form-done">
                                        <div class="ui-paragraph">{{ __('Thank you! Your submission has been received!') }}</div>
                                    </div>
                                    <div class="w-form-fail">
                                        <div>{{ __('Oops! Something went wrong while submitting the form.') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </main>

    </x-slot>

</x-new.layout-component>
