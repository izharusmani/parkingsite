 <!-- <div class="w-full xxxxl:h bg-light-blue xxxxl:pl-[300px] xxxxl:pr-[300px] pt-[24px] pb-[24px] s:pr-[10px] s:pl-[10px] xl:pr-[30px] xl:pl-[30px] xxl:pr-[100px] xxl:pl-[100px] xxxl:pr-[150px] xxxl:pl-[150px]">
     <div class="flex justify-between sm:items-center mb-2 sm:flex-row s:flex-col pb-3">
        <?php
        $setting = App\AdminSetting::first();
        ?>
         <a href="{{url('/')}}"><img src="{{asset('upload/'.$setting->logo)}}" alt="" style="height:90px"></a>
         <div class="flex gap-5 l:flex-row s:flex-col s:mt-5 xxxxl:mt-0">
             <a href="https://play.google.com" target="_blank"><img src="{{asset('website/image/Googleplay.png')}}" alt=""></a>
             <a href="https://www.apple.com/in/app-store" target="_blank"><img src="{{asset('website/image/Appstore.png')}}" alt=""></a>
         </div>
     </div>
     <div class="flex justify-between lg:items-center lg:flex-row s:flex-col">
         <div>
             <ul class="flex xxxxl:gap-8 sm:flex-row s:flex-col s:gap-5 p-0 m-0">
                 <a href="{{url('/')}}">
                     <li class="font-mulish font-medium text-lg text-dark-blue">{{__('Home')}}</li>
                 </a>
                 <a href="{{url('/about_us')}}">
                     <li class="font-mulish font-medium text-lg text-dark-blue">{{__('About us')}}</li>
                 </a>
                 <a href="{{url('/contact_us')}}">
                     <li class="font-mulish font-medium text-lg text-dark-blue">{{__('Contact us')}}</li>
                 </a>
                 <a href="{{url('/privacy_policy')}}">
                     <li class="font-mulish font-medium text-lg text-dark-blue">{{__('Privacy policy')}}</li>
                 </a>
                 <a href="{{url('/terms_condition')}}">
                     <li class="font-mulish font-medium text-lg text-dark-blue">{{__('Terms and condition')}}</li>
                 </a>
                 <a href="{{url('/faqs')}}">
                     <li class="font-mulish font-medium text-lg text-dark-blue">{{__('FAQ')}}</li>
                 </a>
                 <a href="{{url('/feedback')}}">
                     <li class="font-mulish font-medium text-lg text-dark-blue">{{__('Feedback')}}</li>
                 </a>
             </ul>
         </div>
         @php
         $setting = \App\AdminSetting::first();
         @endphp
         <div class="flex gap-3 lg:mt-0 s:mt-5">
             <a href="{{$setting->facebook_url}}" target="_blank"><img src="{{asset('website/icon/facebook.svg')}}" alt=""></a>
             <a href="{{$setting->twitter_url}}" target="_blank"><img src="{{asset('website/icon/Twitter.svg')}}" alt=""></a>
             <a href="{{$setting->instagram_url}}" target="_blank"><img src="{{asset('website/icon/Instagram.svg')}}" alt=""></a>
             <a href="{{$setting->linkdin_url}}" target="_blank"><img src="{{asset('website/icon/LinkedIn.svg')}}" alt=""></a>
         </div>


         @php
         if (Auth::check()) {
         if (auth()->user()->language) {
         $lang_name = Auth::user()->language;
         $lang_image = App\Language::where('name', $lang_name)->first()->image;
         } else {
         $lang_name = 'English';
         $lang_image = "English.png";
         }
         } else {
         $icon = App\Language::where('name',session('locale'))->first();
         if($icon) {
         $lang_name = session('locale');
         $lang_image = $icon->image;
         } else {
         $lang_name = 'English';
         $lang_image = "English.png";
         }
         }
         $language = App\Language::where('status',1)->get();
         @endphp
        
         <button type="button" data-dropdown-toggle="language-dropdown-menu" class="inline-flex items-center justify-center text-sm text-gray-500 rounded-lg cursor-pointer bg-white w-[128px] h-[50px] border border-[#A2CFFF] gap-2 s:mt-5 lg:mt-0">
             @if(session()->get('lngimage'))
             <img src="{{ asset('upload')}}/{{session()->get('lngimage')}}" class="w-[24px] h-[24px] mr-2" alt="">
             <h6 class="font-mulish font-normal text-base text-[#404F65] capitalize">{{app()->getLocale()}}</h6>
             @else
             <img src="{{ asset('argon') }}/img/theme/english.png" class="w-5 h-5 mr-2 rounded-full" alt="">
             <h6 class="font-mulish font-normal text-base text-[#404F65] capitalize">{{ __('English')}}</h6>
             @endif
         </button>

         <div class="z-50 hidden my-4 text-base list-none divide-y divide-gray-100 rounded-lg shadow bg-white" id="language-dropdown-menu">
             <ul class="py-2" role="none">
                 @foreach ($language as $lng )
                 <li>
                     <a href="{{ url('selectlanguage',$lng->id) }}" class="block px-4 py-2 text-sm text-black-700" role="menuitem">
                         <div class="inline-flex items-center">
                             <img alt="Image placeholder" src="{{ asset('upload')}}/{{$lng['image'] }}" class="h-3.5 w-3.5 rounded-full mr-2">
                             {{ $lng->name }}
                         </div>
                     </a>
                 </li>
                 @endforeach
             </ul>
         </div>
     </div>
 </div> -->



 <!-- Footer -->
<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-column">
                <?php
                $setting = App\AdminSetting::first();
                ?>
                <h3>{{ $setting->company_name ?? 'SS Enterprises' }}</h3>
                <p>Empowering seamless parking solutions with innovative technology and trusted expertise.</p>
                <div class="social-links">
                    @php
                    $setting = \App\AdminSetting::first();
                    @endphp
                    <a href="{{ $setting->facebook_url ?? '#' }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="{{ $setting->twitter_url ?? '#' }}" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="{{ $setting->instagram_url ?? '#' }}" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="{{ $setting->linkdin_url ?? '#' }}" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                </div>
                <!-- App Download Buttons -->
                <div class="app-downloads mt-4">
                    <div class="flex gap-3">
                        <a href="https://play.google.com" target="_blank" class="app-download-btn">
                            <img src="{{ asset('website/image/Googleplay.png') }}" alt="Google Play" class="h-10">
                        </a>
                        <a href="https://www.apple.com/in/app-store" target="_blank" class="app-download-btn">
                            <img src="{{ asset('website/image/Appstore.png') }}" alt="App Store" class="h-10">
                        </a>
                    </div>
                </div>
            </div>
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="{{ url('/') }}">{{ __('Home') }}</a></li>
                    <li><a href="{{ url('/about_us') }}">{{ __('About us') }}</a></li>
                    <li><a href="{{ url('/contact_us') }}">{{ __('Contact us') }}</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Support</h3>
                <ul class="footer-links">
                    <li><a href="{{ url('/privacy_policy') }}">{{ __('Privacy policy') }}</a></li>
                    <li><a href="{{ url('/terms_condition') }}">{{ __('Terms and condition') }}</a></li>
                    <li><a href="{{ url('/faqs') }}">{{ __('FAQ') }}</a></li>
                    <li><a href="{{ url('/feedback') }}">{{ __('Feedback') }}</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact Info</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-map-marker-alt"></i> {{ $setting->address ?? '123 Parking Ave, City' }}</li>
                    <li><i class="fas fa-phone"></i> {{ $setting->phone ?? '+1 (555) 123-4567' }}</li>
                    <li><i class="fas fa-envelope"></i> {{ $setting->email ?? 'info@ssenterprises.com' }}</li>
                </ul>
                
                <!-- Language Selector -->
                <div class="language-selector mt-4">
                    @php
                    if (Auth::check()) {
                        if (auth()->user()->language) {
                            $lang_name = Auth::user()->language;
                            $lang_image = App\Language::where('name', $lang_name)->first()->image;
                        } else {
                            $lang_name = 'English';
                            $lang_image = "English.png";
                        }
                    } else {
                        $icon = App\Language::where('name',session('locale'))->first();
                        if($icon) {
                            $lang_name = session('locale');
                            $lang_image = $icon->image;
                        } else {
                            $lang_name = 'English';
                            $lang_image = "English.png";
                        }
                    }
                    $language = App\Language::where('status',1)->get();
                    @endphp

                    <button type="button" data-dropdown-toggle="language-dropdown-menu" 
                            class="language-btn inline-flex items-center justify-center w-full text-sm text-gray-700 rounded-lg cursor-pointer bg-white border border-gray-300 gap-2 py-2 px-3 hover:bg-gray-50 transition-colors duration-300">
                        @if(session()->get('lngimage'))
                        <img src="{{ asset('upload')}}/{{session()->get('lngimage')}}" class="w-5 h-5 rounded-full" alt="">
                        <span class="font-medium text-gray-700 capitalize">{{app()->getLocale()}}</span>
                        @else
                        <img src="{{ asset('argon') }}/img/theme/english.png" class="w-5 h-5 rounded-full" alt="">
                        <span class="font-medium text-gray-700">{{ __('English')}}</span>
                        @endif
                        <i class="fas fa-chevron-down ml-auto text-gray-400 text-xs"></i>
                    </button>

                    <div class="language-dropdown hidden absolute bg-white rounded-lg shadow-lg border border-gray-200 min-w-48 z-50 mt-1" id="language-dropdown-menu">
                        <ul class="py-2">
                            @foreach ($language as $lng )
                            <li>
                                <a href="{{ url('selectlanguage',$lng->id) }}" 
                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 transition-colors duration-200">
                                    <img src="{{ asset('upload')}}/{{$lng['image'] }}" class="w-5 h-5 rounded-full mr-3" alt="{{ $lng->name }}">
                                    {{ $lng->name }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} {{ $setting->company_name ?? 'SS Enterprises' }}. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{asset('website/js/custom.js')}}"></script>
<script src="{{asset('js/app.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/tw-elements/dist/js/index.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.2/dist/js/splide.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.8.2/dist/alpine.min.js" defer></script>
<!-- <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.3/flowbite.min.js"></script>

<script>
  flatpickr("#arrivingdatetime", {
    enableTime: true,
    dateFormat: "d-m-Y h:i K",
    minDate: "today", // no past dates
    time_24hr: false,
    minuteIncrement: 15,
    //defaultDate: new Date(), // set default to current date/time

    onClose: function(selectedDates, dateStr, instance) {
      if (!selectedDates.length) return;

      const selectedTime = selectedDates[0].getTime();
      const now = new Date().getTime();
      const diffMinutes = (selectedTime - now) / (1000 * 60);

      if (diffMinutes < 30) {
        alert("Reservation must be at least 30 minutes from now.");
        instance.clear();
      } else if (diffMinutes > 180) {
        alert("Reservation cannot be more than 3 hours from now.");
        instance.clear();
      }
    }
  });

  flatpickr("#leavingdatetime", {
    enableTime: true,
    dateFormat: "d-m-Y h:i K",
    minDate: "today", // no past dates
    time_24hr: false,
    minuteIncrement: 15,
    //defaultDate: new Date(), // set default to current date/time

    onClose: function(selectedDates, dateStr, instance) {
      if (!selectedDates.length) return;

      const selectedTime = selectedDates[0].getTime();
      const now = new Date().getTime();
      const diffMinutes = (selectedTime - now) / (1000 * 60);

      if (diffMinutes < 30) {
        alert("Reservation must be at least 30 minutes from now.");
        instance.clear();
      } else if (diffMinutes > 180) {
        alert("Reservation cannot be more than 3 hours from now.");
        instance.clear();
      }
    }
  });
</script>

<script>
// Mobile menu functionality
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const mobileMenu = document.querySelector('.mobile-menu');
    const collapseToggle = document.querySelector('[data-collapse-toggle="navbar-default"]');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
            
            // Update aria-expanded attribute
            const isExpanded = mobileMenu.classList.contains('active');
            mobileMenuBtn.setAttribute('aria-expanded', isExpanded);
        });
    }
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        if (!mobileMenuBtn.contains(event.target) && !mobileMenu.contains(event.target)) {
            mobileMenu.classList.remove('active');
            mobileMenuBtn.setAttribute('aria-expanded', 'false');
        }
    });
    
    // Close mobile menu when clicking on links
    const mobileLinks = mobileMenu.querySelectorAll('a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', function() {
            mobileMenu.classList.remove('active');
            mobileMenuBtn.setAttribute('aria-expanded', 'false');
        });
    });
    
    // Modal functionality (keep your existing modal code)
    const modalButtons = document.querySelectorAll('[data-modal-toggle]');
    modalButtons.forEach(button => {
        button.addEventListener('click', function() {
            const target = this.getAttribute('data-modal-target');
            const modal = document.querySelector(target);
            if (modal) {
                modal.classList.toggle('hidden');
            }
        });
    });
    
    const closeButtons = document.querySelectorAll('[data-modal-hide]');
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const target = this.getAttribute('data-modal-hide');
            const modal = document.querySelector(target);
            if (modal) {
                modal.classList.add('hidden');
            }
        });
    });
});
</script>

<script>
    $(document).ready(function() {
        $(".btn1").click(function() {
            $("#SignIn").addClass('hidden').removeClass('flex');
        });
    });
</script>
<script>
    $(document).ready(function () {
        const $signUpModal = $('#SignUp');
        const $signInModal = $('#SignIn');
        const $backdrop = $('[modal-backdrop]');

        // Universal function to show modal
        function showModal($modal) {
            $('.modal').addClass('hidden').removeClass('flex'); // hide all
            $modal.removeClass('hidden').addClass('flex').attr('aria-modal', 'true').removeAttr('aria-hidden');
            $('[modal-backdrop]').removeClass('hidden');
        }

        // Universal function to hide all modals
        function hideAllModals() {
            $('[modal-backdrop]').addClass('hidden');
            $('.modal').addClass('hidden').removeClass('flex').attr('aria-hidden', 'true').removeAttr('aria-modal');
            
        }

        // Open Signup
        $(document).on('click', '[data-modal-target="SignUp"]', function () {
            $('[modal-backdrop]').removeClass('hidden');
            showModal($signUpModal);
        });

        // Open Signin
        $(document).on('click', '[data-modal-target="SignIn"]', function () {
            $('[modal-backdrop]').removeClass('hidden');
            showModal($signInModal);
        });

        // Close modal on close button
        $(document).on('click', '.close-modal', function () {
            hideAllModals();
        });

        // Close modal when clicking backdrop
        $backdrop.on('click', function () {
            hideAllModals();
        });

        // Switch to SignUp (from SignIn)
        $('#switchToSignUp').on('click', function () {
            showModal($signUpModal);
        });

        // Switch to SignIn (from SignUp)
        $('#openLoginFromSignup').on('click', function () {
            showModal($signInModal);
        });
    });

</script>
<script>
    $(document).ready(function () {
        const $modal = $('#SignIn');
        const $backdrop = $('#modal-backdrop');

        $(document).on('click', function (e) {
            const $target = $(e.target);

            // Open Modal
            if ($target.hasClass('open-signin-modal')) {
                $modal.removeClass('hidden').addClass('flex');
                $backdrop.removeClass('hidden');
            }
        });
        $(document).on('click', '.close-modal', function(){
            $('#modal-backdrop').addClass('hidden')
        })
    });
</script>
<script>
    $(document).ready(function () {
        $('.tab-button').on('click', function () {
            const target = $(this).data('target');

            // Toggle button styles
            $('.tab-button').removeClass('text-primary border-primary').addClass('text-gray-500');
            $(this).removeClass('text-gray-500').addClass('text-primary border-b-2 border-primary');

            // Show/hide tab panes
            $('.tab-pane').addClass('hidden').removeClass('block');
            $('#' + target).removeClass('hidden').addClass('block');
        });
    });
</script>