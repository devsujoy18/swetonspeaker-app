<x-frontend_layout>
    <x-slot:styles>
        <link rel="stylesheet" href="{{ asset('public_assets/css/product-whatsapp-connect.css') }}">
        <style>
            .datasheet-modal[hidden], .datasheet-whatsapp-trigger[hidden] { display: none !important; }
            .datasheet-modal { position: fixed; inset: 0; z-index: 1200; display: grid; place-items: center; padding: 20px; background: rgba(0, 0, 0, .78); }
            .datasheet-modal__dialog { position: relative; box-sizing: border-box; width: min(100%, 700px); min-height: 290px; padding: 23px 30px 24px; border-radius: 20px; background: #fff; text-align: center; box-shadow: 0 18px 55px rgba(0, 0, 0, .24); font-family: 'Open Sans', sans-serif; }
            .datasheet-modal__close { position: absolute; top: -17px; right: -17px; display: grid; width: 46px; height: 46px; place-items: center; border: 2px solid #fff; border-radius: 50%; outline: 1px solid rgba(255, 255, 255, .85); background: #454545; color: #fff; font-size: 30px; font-weight: 300; line-height: 1; cursor: pointer; box-shadow: 0 2px 7px rgba(0, 0, 0, .25); }
            .datasheet-modal__heading { display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 10px; }
            .datasheet-modal__pdf { display: block; flex: 0 0 auto; width: 52px; height: 62px; }
            .datasheet-modal__title { margin: 0; color: #303030; font-size: clamp(27px, 5vw, 38px); font-weight: 500; line-height: 1.18; text-align: left; }
            .datasheet-modal__product { margin: 0 0 3px; color: #202020; font-size: clamp(25px, 4.5vw, 34px); font-weight: 800; line-height: 1.25; overflow-wrap: anywhere; }
            .datasheet-modal__subtitle { margin: 0 0 15px; color: #454545; font-size: clamp(15px, 2.5vw, 18px); line-height: 1.4; }
            .datasheet-modal__cta { display: flex; box-sizing: border-box; width: 100%; min-height: 65px; align-items: center; justify-content: center; gap: 12px; padding: 12px 20px; border-radius: 14px; background: #1DAF61; color: #fff; font-size: clamp(19px, 3.5vw, 24px); font-weight: 700; line-height: 1.2; text-decoration: none; box-shadow: 0 5px 13px rgba(29, 175, 97, .28); }
            .datasheet-modal__cta:hover, .datasheet-modal__cta:focus { background: #169652; color: #fff; }
            .datasheet-modal__cta i { font-size: 1.2em; }
            .datasheet-whatsapp-trigger { position: fixed; top: calc(50% + 41px); right: 24px; bottom: auto; z-index: 1100; display: grid; width: 62px; height: 62px; place-items: center; border: 0; border-radius: 50%; background: #20b65b; color: #fff; box-shadow: 0 5px 18px rgba(0, 0, 0, .22); font-size: 34px; cursor: pointer; }
            .datasheet-whatsapp-trigger::before, .datasheet-whatsapp-trigger::after { position: absolute; inset: 0; z-index: 0; border: 2px solid rgba(32, 182, 91, .62); border-radius: 50%; content: ''; opacity: 0; pointer-events: none; animation: datasheet-whatsapp-ripple 2.4s ease-out infinite; }
            .datasheet-whatsapp-trigger::after { animation-delay: 1.2s; }
            .datasheet-whatsapp-trigger > i { position: relative; z-index: 1; animation: datasheet-whatsapp-icon-pulse 1.8s ease-in-out infinite; }
            .datasheet-whatsapp-trigger:hover::before, .datasheet-whatsapp-trigger:hover::after, .datasheet-whatsapp-trigger:hover > i { animation-play-state: paused; }
            @keyframes datasheet-whatsapp-ripple { 0% { opacity: .55; transform: scale(1); } 100% { opacity: 0; transform: scale(1.34); } }
            @keyframes datasheet-whatsapp-icon-pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.07); } }
            @media (prefers-reduced-motion: reduce) { .datasheet-whatsapp-trigger::before, .datasheet-whatsapp-trigger::after, .datasheet-whatsapp-trigger > i { animation: none; } .datasheet-whatsapp-trigger::before, .datasheet-whatsapp-trigger::after { display: none; } }
            body.datasheet-modal-open { overflow: hidden; }
            @media (max-width: 575px) { .datasheet-whatsapp-trigger { right: 16px; } }
            @media (max-width: 575px) {
                .datasheet-modal { padding: 24px; }
                .datasheet-modal__dialog { min-height: 0; padding: 32px 18px 20px; }
                .datasheet-modal__close { top: -14px; right: -12px; width: 42px; height: 42px; }
                .datasheet-modal__heading { gap: 10px; margin-bottom: 12px; }
                .datasheet-modal__pdf { width: 42px; height: 50px; }
                .datasheet-modal__title { font-size: clamp(23px, 6vw, 30px); }
                .datasheet-modal__subtitle { margin-bottom: 16px; }
                .datasheet-modal__cta { min-height: 58px; padding: 10px 12px; font-size: clamp(17px, 4.8vw, 21px); }
            }
        </style>
    </x-slot:styles>

    <style>
        .item {
          height: auto;
          width: 100%;
          background: #fff;
        }

        .gallery_sec a {
            position: relative;
            transition: 0.3s ease-in-out;
            -webkit-transition: 0.3s ease-in-out;
            -moz-transition: 0.3s ease-in-out;
            -ms-transition: 0.3s ease-in-out;
            -o-transition: 0.3s ease-in-out;
        }


        .gallery_sec a::before {
            position: absolute;
            content: "";
            width: 30px;
            height: 30px;
            background: none;
            background-size: contain;
            background-repeat: no-repeat;
          top:45%;
          left:50%;
          transform:translate(-50%, -50%);
        }

        .gallery_sec img {
            transition: 0.3s ease-in-out;
            -webkit-transition: 0.3s ease-in-out;
            -moz-transition: 0.3s ease-in-out;
            -ms-transition: 0.3s ease-in-out;
            -o-transition: 0.3s ease-in-out;
        }

        .gallery_sec a:hover img {
            position: relative;
            width: 100%;
        }

        .gallery_sec a:hover img {
            opacity: 1;
        }

        .gallery_sec a:hover::before {
            position: absolute;
            content: "";
            width: 50px;
            height: 50px;
            background: url(https://i.ibb.co/3fMkjjF/Resize.png);
            background-size: contain;
            background-repeat: no-repeat;
            z-index: 99;
            background-color:#fff;
            opacity: .2;
        }
        .fancybox-image {
            background: #fff !important;
        }
        .key_features li{
            padding: 10px 0;
        }

    </style>
	<section class="page-header">
        <div class="page-header-bg" style="background-image: url('{{ asset("public_assets/images/backgrounds/page-header-bg.jpg") }}')"></div>
        <div class="container">
                <div class="page-header__inner">
                    <h2>Products</h2>
                    
                    <ul class="thm-breadcrumb list-unstyled">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><span>></span></li>
                        <li>
                            <a href="{{ route('category.list', $type) }}">
                                {{ $type == 'pro-loudspeaker' ? 'Pro Loudspeaker' : 'Home Loudspeaker'}}
                            </a>
                        </li>
                        <li><span>></span></li>
                        <li>
                           <a href="{{ url('speaker') }}/{{ $type }}/{{ $category->slug }}">
                                {{ $category->name }}
                            </a> 
                        </li>
                        <li><span>></span></li>
                        <li>{{ $product->name }} </li>
                    </ul>
                </div>
            </div>

    </section>

    <!--Product Details Start-->
        <section class="product-details">
            <div class="container">
                
                <div class="row">
                    <div class="col-lg-6 col-xl-6">
                        <section class="gallery_sec">
                        <div class="product-details__img">
                            <div id="owl-demo" class="owlprodet owl-carousel owl-theme">
                                @if($product->productimages)
                                @foreach($product->productimages as $productimg)
                                <div class="item">
                                    <a  class="example-image-link" data-lightbox="example-set" href="{{ url('/') }}/uploads/{{ $productimg->path }}">
                                        <img class="example-image img-fluid" src="{{ url('/') }}/uploads/{{ $productimg->path }}">
                                    </a>
                                </div>
                                @endforeach
                                @endif

                              <!-- <div class="item"><a  data-fancybox="gallery" href="assets/images/pro/MAD_4881.png"><img class="img-fluid" src="assets/images/pro/MAD_4881.png"></a></div>
                              <div class="item"><a  data-fancybox="gallery" href="assets/images/pro/MAD_4881.png"><img class="img-fluid" src="assets/images/pro/MAD_4881.png"></a></div>
                              <div class="item"><a  data-fancybox="gallery" href="assets/images/pro/MAD_4881.png"><img class="img-fluid" src="assets/images/pro/MAD_4881.png"></a></div>
                              <div class="item"><a  data-fancybox="gallery" href="assets/images/pro/MAD_4881.png"><img class="img-fluid" src="assets/images/pro/MAD_4881.png"></a></div>
                              <div class="item"><a  data-fancybox="gallery" href="assets/images/pro/MAD_4881.png"><img class="img-fluid" src="assets/images/pro/MAD_4881.png"></a></div>
                              <div class="item"><a  data-fancybox="gallery" href="assets/images/pro/MAD_4881.png"><img class="img-fluid" src="assets/images/pro/MAD_4881.png"></a></div> -->
                            </div>
                        </div>
                        </section>
                    </div>
                    <div class="col-lg-6 col-xl-6">
                        <div class="row">
                    <div class="col-md-12 mb-4">
                        <!--<span class="inchesWrapper"><i class="fas fa-circle-notch"></i> 21.0 In</span>-->
                        @foreach($product->combinations as $combination)
                        <span class="oham">{{ $combination->display_name }}</span>
                        @endforeach
                        {{--<a href="#" class="compare"><i class="fas fa-balance-scale"></i> Compare</a>--}}
                        @if($product->drawing)
                        <a href="{{ url('/') }}/uploads/{{ $product->drawing }}" class="sidebarDownloadElem" target="_blank"><i class="fas fa-arrow-down"></i> Drawing</a>
                        @endif
                        @if($product->datasheet)
                        <a href="{{ url('/') }}/uploads/{{ $product->datasheet }}" class="sidebarDownloadElem" target="_blank"><i class="fas fa-file-download"></i> Datasheet</a>
                        @endif
                    </div>
                </div>
                        <div class="product-details__top">
                            <h3 class="product-details__title">{{ $product->name }}</h3>
                        </div>
                        
                        <div style="margin0: 1em; 0px">
                            {!! $product->description !!}
                        </div>
                        
                        <div class="product-details__content" style="margin-top: 1em;">
                            <h4>Key Features</h4>
                            <ul class="key_features">
                                @if($product->combinations->first())
                                    @php
                                        $firstCombination = $product->combinations->first();
                                    @endphp
                                    @if($firstCombination->productkeyfeatures)
                                    @foreach($firstCombination->productkeyfeatures as $keyfeature)
                                        <li>
                                            <b>{{ $keyfeature->keyfeature->name }} :</b> 
                                            <span>{{ $keyfeature->value }}</span>
                                        </li>
                                    @endforeach
                                    @endif 
                                @endif
                            </ul>
                        </div>
                        <div class="product-details__actions mt-5">
                            <a href="{{ route('product.whatsapp.form', ['type' => $type, 'category' => $category->slug, 'slug' => $product->slug]) }}" class="product-details__whatsapp-link" aria-label="Connect on WhatsApp for {{ $product->name }}">
                                <img src="{{ asset('public_assets/images/whatsapp-connect-form.jpeg') }}" alt="Connect on WhatsApp">
                            </a>
                            <a href="{{ route('product.enquiry') }}" class="thm-btn services-one__btn">Product Enquiry</a>
                        </div>
                        @if($product->is_sealable == 1 && !empty($product->buy_link))
                        <a href="{{ $product->buy_link }}" class="thm-btn services-one__btn mt-5" style="background: #303030;" target="_blank">Buy Now</a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <!--Product Details End-->

        <div class="datasheet-modal" id="product-datasheet-modal" role="dialog" aria-modal="true" aria-labelledby="product-datasheet-title" aria-describedby="product-datasheet-description" hidden>
            <div class="datasheet-modal__dialog" role="document" tabindex="-1">
                <button class="datasheet-modal__close" type="button" aria-label="Close product datasheet dialog">&times;</button>
                <div class="datasheet-modal__heading">
                    <svg class="datasheet-modal__pdf" viewBox="0 0 52 62" role="img" aria-label="PDF document">
                        <path fill="#d72f2f" d="M7 1h25l19 19v38a3 3 0 0 1-3 3H7a6 6 0 0 1-6-6V7a6 6 0 0 1 6-6Z" />
                        <path fill="#fff" d="M32 1v15a4 4 0 0 0 4 4h15Z" />
                        <text x="26" y="43" fill="#fff" font-family="Arial, sans-serif" font-size="13" font-weight="700" text-anchor="middle">PDF</text>
                    </svg>
                    <h2 class="datasheet-modal__title" id="product-datasheet-title">Get the Product Datasheet</h2>
                </div>
                <p class="datasheet-modal__product">{{ $product->name }}</p>
                <p class="datasheet-modal__subtitle" id="product-datasheet-description">Full specifications &bull; Performance curves &bull; Technical details</p>
                <a class="datasheet-modal__cta" href="{{ route('product.whatsapp.form', ['type' => $type, 'category' => $category->slug, 'slug' => $product->slug]) }}">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i> Get PDF on WhatsApp
                </a>
            </div>
        </div>
        <button class="datasheet-whatsapp-trigger" id="product-datasheet-trigger" type="button" aria-label="Open product datasheet">
            <i class="fab fa-whatsapp" aria-hidden="true"></i>
        </button>
        <script>
                (function () {
                    if (window.productDatasheetModalInitialized) return;
                    window.productDatasheetModalInitialized = true;

                    var modal = document.getElementById('product-datasheet-modal');
                    var trigger = document.getElementById('product-datasheet-trigger');
                    if (!modal || !trigger) return;

                    var closeButton = modal.querySelector('.datasheet-modal__close');
                    var cta = modal.querySelector('.datasheet-modal__cta');
                    var previousFocus = null;

                    function openModal() {
                        previousFocus = document.activeElement;
                        modal.hidden = false;
                        trigger.hidden = true;
                        document.body.classList.add('datasheet-modal-open');
                        closeButton.focus();
                    }

                    function closeModal() {
                        modal.hidden = true;
                        trigger.hidden = false;
                        document.body.classList.remove('datasheet-modal-open');
                        if (previousFocus && typeof previousFocus.focus === 'function') previousFocus.focus();
                    }

                    trigger.addEventListener('click', openModal);
                    closeButton.addEventListener('click', closeModal);
                    modal.addEventListener('click', function (event) {
                        if (event.target === modal) closeModal();
                    });
                    document.addEventListener('keydown', function (event) {
                        if (modal.hidden) return;
                        if (event.key === 'Escape') {
                            closeModal();
                        } else if (event.key === 'Tab') {
                            if (event.shiftKey && document.activeElement === closeButton) {
                                event.preventDefault();
                                cta.focus();
                            } else if (!event.shiftKey && document.activeElement === cta) {
                                event.preventDefault();
                                closeButton.focus();
                            }
                        }
                    });

                    openModal();
                })();
        </script>

        <!--Product Description Start-->
        
        <section class="product-description">
            <div class="container">
                <ul class="nav nav-tabs custom-tab" id="myTab" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#spe" type="button" role="tab" aria-controls="spe" aria-selected="true">Specifications</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#des" type="button" role="tab" aria-controls="des" aria-selected="false">Parameters</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#par" type="button" role="tab" aria-controls="par" aria-selected="false">Mounting Info</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#mou" type="button" role="tab" aria-controls="mou" aria-selected="false">Recone Kit</button>
                  </li>
                  
                </ul>
                <div class="tab-content" id="myTabContent">
                  <div class="tab-pane fade show active" id="spe" role="tabpanel" aria-labelledby="home-tab">
                      <ul class="clearfix cust-para">
                        @if($firstCombination->productspecifications)
                            @foreach($firstCombination->productspecifications as $specification)
                            <li class="float30">
                                <span>{{ $specification->specification->name }}</span>
                                <sup class="note"></sup>
                                <b>{{ $specification->value }}</b>
                            </li>
                            @endforeach
                        @endif
                    </ul>
                  </div>
                  <div class="tab-pane fade" id="des" role="tabpanel" aria-labelledby="profile-tab">
                       <ul class="clearfix cust-para">
                            @if($firstCombination->producttsparameters)
                                @foreach($firstCombination->producttsparameters as $tsparameter)
                                <li class="float30">
                                    <span>{{ $tsparameter->tsparameter->name }}</span>
                                    <sup class="note"></sup>
                                    <b>{{ $tsparameter->value }}</b>
                                </li>
                                @endforeach
                            @endif
                        </ul>
                  </div>
                  <div class="tab-pane fade" id="par" role="tabpanel" aria-labelledby="contact-tab">
                        <ul class="clearfix cust-para">
                            @if($firstCombination->productmountinginfos)
                                @foreach($firstCombination->productmountinginfos as $mountinginfo)
                                <li class="float30">
                                    <span>{{ $mountinginfo->mountinginfo->name }}</span>
                                    <sup class="note"></sup>
                                    <b>{{ $mountinginfo->value }}</b>
                                </li>
                                @endforeach
                            @endif
                        </ul>
                  </div>
                  <div class="tab-pane fade" id="mou" role="tabpanel" aria-labelledby="contact-tab">
                       <ul class="clearfix cust-para">
                        @if($firstCombination->productreconkits)
                                @foreach($firstCombination->productreconkits as $reconkit)
                                <li class="float30">
                                    <span>{{ $reconkit->reconkit->name }}</span>
                                    <sup class="note"></sup>
                                    <b>{{ $reconkit->value }}</b>
                                </li>
                                @endforeach
                        @endif
                        </ul>
                  </div>
                </div>
               
            </div>
        </section>
        <!--Product Description End-->

        <!--Review One Start-->
        <livewire:product-review-list :productId="$product->id" />
        <!--Review One End-->

        <!--Start Review Form-->
        <livewire:product-review-create :productId="$product->id" />
        <!--End Review Form-->


<x-slot name="scripts">
    <script src='https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js'></script>
    <script>
        Fancybox.bind("[data-fancybox]", {
            // Your custom options
        });
    </script>
</x-slot>

</x-frontend_layout>
