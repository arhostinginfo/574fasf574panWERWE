 @extends('website.layout.header')

 @section('content')
     <!-- Carousel -->
     <div class="gp-hero">
         @if (count($slider))
             <div id="mainCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                 <div class="carousel-inner">
                     @foreach ($slider as $i => $data)
                         <div class="carousel-item @if ($i == 0) active @endif" style="--photo: url('{{ asset('storage/' . ($data->photo ?? 'default.jpg')) }}')"><img
                                 src="{{ asset('storage/' . ($data->photo ?? 'default.jpg')) }}" class="d-block w-100"
                                 @if ($i == 0) fetchpriority="high" @else loading="lazy" @endif
                                 alt=""></div>
                     @endforeach
                 </div>
                 @if (count($slider) > 1)
                     <div class="carousel-indicators">
                         @foreach ($slider as $i => $data)
                             <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="{{ $i }}" @if ($i == 0) class="active" aria-current="true" @endif aria-label="छायाचित्र {{ $i + 1 }}"></button>
                         @endforeach
                     </div>
                 @endif
                 <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                     <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                     <span class="visually-hidden">Prev</span>
                 </button>
                 <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                     <span class="carousel-control-next-icon" aria-hidden="true"></span>
                     <span class="visually-hidden">Next</span>
                 </button>
             </div>
         @else
             <div id="mainCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                 <div class="carousel-inner">
                     <div class="carousel-item active"><img src="{{ asset('asset/dummy_images/gp.png') }}" class="d-block w-100" alt="image"></div>
                 </div>
             </div>
         @endif
         <div class="gp-hero-overlay">
             <div class="gp-hero-text">
                 <p class="gp-hero-eyebrow">{{ $navbar->address ?? '' }}</p>
                 <h1>{{ $navbar->name ?? 'ग्रामपंचायत' }}
                     <span>{{ $welcomenote->title ?? 'आपले स्वागत आहे' }}</span>
                 </h1>
                 <p class="gp-hero-sub">{{ $navbar->footer_desc ?? '' }}</p>
                 <div class="gp-hero-btns">
                     <a class="gp-btn gp-btn-light" href="#schemes"><i class="gp-i icon-landmark" aria-hidden="true"></i> शासकीय योजना <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                     <a class="gp-btn gp-btn-ghost" href="#contact"><i class="gp-i icon-message-circle" aria-hidden="true"></i> संपर्क / तक्रार</a>
                 </div>
                 <a class="gp-hero-link" href="#news"><i class="gp-i icon-megaphone" aria-hidden="true"></i> अभियान पहा</a>
             </div>
         </div>
     </div>

         <script>
             /* slider: pictures of an unusual shape or small size are shown whole instead of filling the section */
             document.querySelectorAll('#mainCarousel .carousel-item img').forEach(function (img) {
                 function shape() {
                     var r = img.naturalWidth / img.naturalHeight;
                     img.parentNode.classList.toggle('gp-whole', r < 1.2 || r > 2.4 || img.naturalWidth < 640);
                 }
                 if (img.complete && img.naturalWidth) shape(); else img.addEventListener('load', shape);
             });
         </script>

     <!-- Counts of what is on this website (existing data; empty ones are not shown) -->
     @php
         $gpStats = array_filter([
             [$officerCount, url($gpname . '/officers'), 'users', 'अधिकारी', 'Officers'],
             [$AbhiyanAll->count(), '#news', 'megaphone', 'अभियान', 'Mission News'],
             [$yojna_all->count(), '#schemes', 'landmark', 'शासकीय योजना', 'Govt. Schemes'],
             [$photoCount, url($gpname . '/gallery/photos'), 'images', 'छायाचित्रे', 'Photos'],
             [$videoCount, url($gpname . '/gallery/videos'), 'film', 'व्हिडिओ', 'Videos'],
         ], fn ($s) => $s[0] > 0);
     @endphp
     @if ($gpStats)
         <div class="page-container gp-stats">
             @foreach ($gpStats as [$n, $link, $icon, $mr, $en])
                 <a href="{{ $link }}"><i class="gp-i icon-{{ $icon }}" aria-hidden="true"></i><span><b>{{ $n }}</b> {{ $mr }}</span></a>
             @endforeach
         </div>
     @endif

     <div class="page-container">
         <!-- Marquee -->
         <div class="marquee-wrap" data-aos="fade-up">
             <div class="gp-ticker">
                 <div class="gp-ticker-label"><i class="gp-i icon-megaphone" aria-hidden="true"></i> ताजी बातमी</div>
                 <div class="flex-grow-1 overflow-hidden">
                     <div id="marqueeText" class="marquee"><span class="section-title">{{ $marquee ?: '"मुख्यमंत्री समृद्ध पंचायतराज अभियान शुभारंभ १७ सप्टेंबर २०२५ रोजी सकाळी १० वाजता"' }}</span></div>
                 </div>
                 <div class="gp-ticker-btn">
                     <button id="marqueeToggle" aria-label="बातमी थांबवा / सुरू करा" class="btn btn-sm btn-primary" onclick="toggleMarquee()">⏸</button>
                 </div>
             </div>
         </div>
     </div>
     <!-- page-container -->
     <!-- Main content -->
     <main class="page-container">
         <!-- People -->
         <div class="gp-team">
             <span class="gp-eyebrow">पंचायत समिती</span>
             <h2 class="section-title">पदाधिकारी व अधिकारी</h2>
             @include('website.partials.state-leaders')

             @if (Str::contains(url()->current(), 'aapligrampanchayat.com'))
                 <!-- समिती सदस्य -->
                 <section id="committee_members" class="card-section gp-plain" data-aos="fade-up">
                     <h3 class="gp-group"><span>समिती सदस्य तपशील</span></h3>
                     <div id="sadsya-photos" class="gp-members">
                     @if (count($sadsyaAll))
                         @foreach ($sadsyaAll as $i => $sadsya)
                             <div class="gp-member">
                                 <img loading="lazy" src="{{ $sadsya->photo ? asset('storage/' . $sadsya->photo) : asset('asset/dummy_images/person.jpg') }}" alt="{{ $sadsya->name ?? 'name' }}">
                                 <h4>{{ $sadsya->name ?? 'name' }}</h4>
                                 <span class="gp-role">{{ $sadsya->designation ?? 'designation' }}</span>
                                 @if (!empty($sadsya->mobile) && $sadsya->email != '0000000')
                                     <span class="gp-reach"><i class="gp-i icon-phone" aria-hidden="true"></i> {{ $sadsya->mobile }}</span>
                                 @endif
                                 @if (!empty($sadsya->email) && $sadsya->email != 'dummy@gmail.com')
                                     <span class="gp-reach gp-mail"><i class="gp-i icon-mail" aria-hidden="true"></i> <span>{!! str_replace('@', '<wbr>@', e($sadsya->email)) !!}</span></span>
                                 @endif
                             </div>
                         @endforeach
                     @else
                         <div class="gp-member">
                             <img loading="lazy" src="{{ asset('asset/dummy_images/person.jpg') }}" alt="सरपंच">
                             <h4>सरपंच नाव</h4>
                             <span class="gp-role">सरपंच</span>
                         </div>
                     @endif
                     </div>
                     <div class="gp-more-link"></div>
                 </section>
             @endif

             <section id="officers_details" class="card-section gp-plain" data-aos="fade-up">
                 <h3 class="gp-group"><span>अधिकाऱ्यांचा संपर्क तपशील</span></h3>
                 <div id="officer-photos" class="gp-members">
                     @if (count($officerData))
                         @foreach ($officerData as $i => $officer)
                             <div class="gp-member">
                                 <img loading="lazy" src="{{ $officer->photo ? asset('storage/' . $officer->photo) : asset('asset/dummy_images/person.jpg') }}" alt="{{ $officer->name ?? 'name' }}">
                                 <h4>{{ $officer->name ?? 'name' }}</h4>
                                 <span class="gp-role">{{ $officer->designation ?? 'designation' }}</span>
                                 @if (!empty($officer->mobile) && $officer->email != '0000000')
                                     <span class="gp-reach"><i class="gp-i icon-phone" aria-hidden="true"></i> {{ $officer->mobile }}</span>
                                 @endif
                                 @if (!empty($officer->email) && $officer->email != 'dummy@gmail.com')
                                     <span class="gp-reach gp-mail"><i class="gp-i icon-mail" aria-hidden="true"></i> <span>{!! str_replace('@', '<wbr>@', e($officer->email)) !!}</span></span>
                                 @endif
                             </div>
                         @endforeach
                     @else
                         <div class="gp-member">
                             <img loading="lazy" src="{{ asset('asset/dummy_images/person.jpg') }}" alt="ग्रामवीकास अधिकारी">
                             <h4>ग्रामवीकास अधिकारी नाव</h4>
                             <span class="gp-role">ग्रामवीकास अधिकारी</span>
                         </div>
                     @endif
                 </div>
                 <div class="gp-more-link">@if ($officerCount > $officerData->count())
                         <a href="{{ url($gpname . '/officers') }}" class="gp-all">सर्व अधिकारी पहा ({{ $officerCount }}) <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                     @endif</div>
             </section>
         </div>

         <!-- Welcome -->
         <section id="welcome" class="card-section gp-plain" data-aos="fade-up">
             @php $gpPhoto = $famouslocations->last()->photo ?? $slider->first()->photo ?? null; @endphp
             <div class="{{ $gpPhoto ? 'gp-welcome' : '' }}">
                 <div>
                     <span class="gp-eyebrow">आमचा तालुका</span>
                     <h2 class="section-title">{{ $welcomenote ? ($welcomenote->title ?? 'Welcome') : 'ग्रामपंचायतमध्ये आपले स्वागत आहे.' }}</h2>
                     <div class="gp-richtext" id="gpWelcomeText">
                         @if ($welcomenote)
                             @if (!empty($welcomenote->content))
                                 {!! $welcomenote->content !!}
                             @else
                                 <p>No welcome note available.</p>
                             @endif
                         @else
                             <p>ग्रामपंचायतीचे कार्य विविध क्षेत्रांमध्ये विभागलेले आहे:</p>

                     <h5 id="public-works">अ. सार्वजनिक सुविधा आणि बांधकाम (Public
                         Utilities and Construction)</h5>
                     <ul>
                         <li><strong>पाणीपुरवठा:</strong>
                             पिण्याच्या पाण्याची व्यवस्था करणे.
                         </li>
                         <li><strong>दिवाबत्ती:</strong>
                             गावातील रस्त्यांवर पथदिवे (Street Lights) लावणे व त्यांची देखभाल करणे.
                         </li>
                         <li><strong>रस्ते:</strong>
                             गावातील रस्ते, पूल, नाले (Drains) यांची बांधणी व दुरुस्ती करणे.
                         </li>
                         <li><strong>सार्वजनिक
                                 स्वच्छता:</strong> गावातील सार्वजनिक जागांची व गटारांची स्वच्छता राखणे.
                         </li>
                         <li><strong>बांधकामे:</strong>
                             सार्वजनिक सभागृह, वाचनालये, व्यायामशाळा, क्रीडांगणे, इत्यादींची व्यवस्था करणे.
                         </li>
                     </ul>

                     <h5 id="social-welfare">ब. सामाजिक आणि कल्याणकारी कार्ये
                         (Social and Welfare Functions)</h5>
                     <ul>
                         <li><strong>शिक्षण:</strong>
                             प्राथमिक शिक्षणाच्या सुविधा उपलब्ध करून देणे आणि साक्षरता वाढवणे.
                         </li>
                         <li><strong>आरोग्य:</strong>
                             सार्वजनिक आरोग्य आणि स्वच्छता राखणे, वैद्यकीय सेवांसाठी मदत करणे.
                         </li>
                         <li><strong>समाज
                                 कल्याण:</strong> दारूबंदी, जुगारबंदी यांस प्रोत्साहन देणे. निराधार, विधवा, अपंग व्यक्तींना
                             शासकीय योजनांचा लाभ मिळवून देणे.
                         </li>
                         <li><strong>जन्म-मृत्यू-विवाह
                                 नोंदणी:</strong> गावातील जन्म, मृत्यू आणि विवाहाची अधिकृत नोंदणी ठेवणे.
                         </li>
                     </ul>

                     <h5 id="financial-admin">क. आर्थिक आणि प्रशासकीय कार्ये
                         (Financial and Administrative Functions)</h5>
                     <ul>
                         <li><strong>कर
                                 आकारणी:</strong> घरपट्टी, पाणीपट्टी, व्यवसाय कर (Trade Tax) इत्यादी स्थानिक कर आणि शुल्के
                             आकारणे व त्यांची वसुली करणे.
                         </li>
                         <li><strong>नियोजन:</strong>
                             गावाच्या विकासासाठी वार्षिक अंदाजपत्रक (Budget) आणि ग्राम विकास आराखडा (GPDP - Gram Panchayat
                             Development Plan) तयार करणे.
                         </li>
                         <li><strong>योजना
                                 अंमलबजावणी:</strong> केंद्र व राज्य शासनाच्या विविध विकास योजना (उदा. मनरेगा, घरकुल योजना)
                             गावामध्ये राबवणे.
                         </li>
                         <li><strong>अभिलेख
                                 (Records):</strong> ग्रामपंचायतीचे दफ्तर, मालमत्ता नोंदी व इतर कागदपत्रे सुस्थितीत ठेवणे.
                         </li>
                     </ul>

                     <h5 id="agriculture">ड. कृषी आणि पशुसंवर्धन (Agriculture
                         and Animal Husbandry)</h5>
                     <ul>
                         <li><strong>शेती:</strong>
                             शेतीत सुधारणा करण्यासाठी शेतकऱ्यांना मार्गदर्शन करणे.
                         </li>
                         <li><strong>पशुसंवर्धन:</strong>
                             पशुधनाची काळजी घेण्यासाठी प्रयत्न करणे.
                         </li>
                     </ul>
                         @endif
                     </div>
                     <div class="gp-btn-row">
                         <a class="gp-btn gp-btn-navy" href="#famous-places">प्रसिद्ध स्थळे <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                         <a class="gp-btn gp-btn-line" href="#officers_details"><i class="gp-i icon-users" aria-hidden="true"></i> अधिकारी</a>
                     </div>
                 </div>
                 @if ($gpPhoto)
                     <div class="gp-frame"><img class="gp-welcome-img" loading="lazy" src="{{ asset('storage/' . $gpPhoto) }}" alt=""></div>
                 @endif
             </div>
         </section>

         <div class="gp-split gp-split-wide">
         <!-- Abhiyan -->
         <section id="news" class="card-section" data-aos="fade-up">
             <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                 <div class="gp-card-head"><i class="gp-i icon-megaphone" aria-hidden="true"></i><div class="section-title">मुख्यमंत्री समृद्ध पंचायतराज अभियान</div></div>
                 
             </div>
             <ul class="gp-notices gp-more-list" data-step="6">
                 @forelse ($AbhiyanAll as $i => $sadsya)
                     <li>
                         <span class="gp-date"><b>{{ date('d', strtotime($sadsya->abhiyan_date ?? '1970-01-01')) }}</b>{{ date('M Y', strtotime($sadsya->abhiyan_date ?? '1970-01-01')) }}</span>
                         <span>{{ $sadsya->abhiyan_name ?? 'abhiyan_name' }}</span>
                     </li>
                 @empty
                     <li>
                         <span class="gp-date"><b>17</b>Sep 2025</span>
                         <span>मुख्यमंत्री समृद्ध पंचायतराज अभियान शुभारंभ १७ सप्टेंबर २०२५ रोजी सकाळी १० वाजता</span>
                     </li>
                 @endforelse
             </ul>
         </section>

         <section id="mopr" class="card-section" data-aos="fade-up">
             <div class="container">
                 <!-- Section Title -->
                 <div class="gp-card-head"><i class="gp-i icon-external-link" aria-hidden="true"></i><div class="section-title">महत्वाच्या लिंक</div></div>
                 <div class="accordion" id="moprAccordion">
                     <!-- एम ओपी आर -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr1">
                             <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr1" aria-expanded="false" aria-controls="collapseMopr1">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> एम ओपी आर
                             </button>
                         </h2>
                         <div id="collapseMopr1" class="accordion-collapse collapse show" aria-labelledby="headingMopr1"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <!-- GPDP -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">जीपीडीपी</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://gpdp.nic.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- पंचायत निर्णय पोर्टलसभा -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">पंचायत निर्णय पोर्टलसभा</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://meetingonline.gov.in/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- India@75 -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">India@75</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://indiaat75.nic.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- LGD -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">एल जी डी</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://lgdirectory.gov.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- ऑडिट ऑनलाइन -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">ऑनलाइन लेखा परीक्षा</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://auditonline.gov.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- नागरिक चार्टर -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">नागरिक चार्टर</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://panchayatcharter.nic.in/#/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- ग्राम ऊर्जा स्वराज -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">ग्राम ऊर्जा स्वराज</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://egramswaraj.gov.in/urjaDashboard.do"
                                                     target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- सर्विस प्लस -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">सर्विस प्लस</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://serviceonline.gov.in/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- प्रशिक्षण प्रबंधन -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">प्रशिक्षण प्रबंधन</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://trainingonline.gov.in/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- आरजीएसए -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">आरजीएसए</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://rgsa.gov.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- पंचायत पुरस्कार -->
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">पंचायत पुरस्कार</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="http://panchayataward.gov.in/" target="_blank">इथे क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- महाराष्ट्र राज्य ग्रामीण जीवनोन्नती अभियान -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr2">
                             <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr2" aria-expanded="false" aria-controls="collapseMopr2">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> महाराष्ट्र राज्य ग्रामीण जीवनोन्नती अभियान
                             </button>
                         </h2>
                         <div id="collapseMopr2" class="accordion-collapse collapse" aria-labelledby="headingMopr2"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">महाराष्ट्र राज्य ग्रामीण जीवनोन्नती अभियान</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://www.umed.in/" target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- स्वच्छ भारत अभियान -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr3">
                             <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr3" aria-expanded="false" aria-controls="collapseMopr3">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> स्वच्छ भारत अभियान
                             </button>
                         </h2>
                         <div id="collapseMopr3" class="accordion-collapse collapse" aria-labelledby="headingMopr3"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">स्वच्छ भारत अभियान</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://swachhbharatmission.ddws.gov.in/" target="_blank">इथे
                                                     क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- महात्मा गांधी राष्ट्रीय ग्रामीण रोजगार हमी योजना -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr4">
                             <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr4" aria-expanded="false" aria-controls="collapseMopr4">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> महात्मा गांधी राष्ट्रीय ग्रामीण रोजगार हमी योजना
                             </button>
                         </h2>
                         <div id="collapseMopr4" class="accordion-collapse collapse" aria-labelledby="headingMopr4"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">महात्मा गांधी राष्ट्रीय ग्रामीण रोजगार हमी योजना</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://nregastrep.nic.in/netnrega/homestciti.aspx?state_code=18&state_name=MAHARASHTRA&lflag=eng&labels=labels"
                                                     target="_blank">इथे क्लिक करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- प्रधान मंत्री आवास योजना-ग्रामीण -->
                     <div class="accordion-item">
                         <h2 class="accordion-header" id="headingMopr5">
                             <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#collapseMopr5" aria-expanded="false" aria-controls="collapseMopr5">
                                 <i class="gp-i icon-landmark" aria-hidden="true"></i> प्रधान मंत्री आवास योजना-ग्रामीण
                             </button>
                         </h2>
                         <div id="collapseMopr5" class="accordion-collapse collapse" aria-labelledby="headingMopr5"
                             data-bs-parent="#moprAccordion">
                             <div class="accordion-body">
                                 <div class="row g-4">
                                     <div
                                         class="col-12 col-sm-6 col-lg-3 d-flex flex-column align-items-center text-center place-card">
                                         <div class="hovereffect w-100">
                                             <div class="overlay">
                                                 <h2 class="one_rem">प्रधान मंत्री आवास योजना-ग्रामीण</h2>
                                                 <a class="one_rem info btn btn-primary btn-sm mt-2"
                                                     href="https://pmayg.dord.gov.in/netiayHome/Home.aspx" target="_blank">इथे
                                                     क्लिक
                                                     करा</a>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </section>
         </div>

         <div class="gp-split">
         <!-- Photo Gallery -->
         <section id="photo-gallery" class="card-section" data-aos="fade-up">
             <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                 <div class="gp-card-head gp-tile"><i class="gp-i icon-image" aria-hidden="true"></i><div class="section-title">छायाचित्र प्रदर्शनी</div></div>
                 @if ($photoCount > $gallay_photos->count())
                     <a href="{{ url($gpname . '/gallery/photos') }}" class="gp-all">सर्व छायाचित्रे पहा ({{ $photoCount }}) <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                 @endif
             </div>
             @if (count($gallay_photos))
             <div class="gp-photos">
                 @foreach ($gallay_photos as $i => $gallay_photo)
                             <div class="gp-media-card">
                                 <h6 class="mt-2">{{ $gallay_photo->name ?? 'शीर्षक उपलब्ध नाही' }}</h6>
                                 <div class="photo-wrapper">
                                     <img loading="lazy" src="{{ asset('storage/' . ($gallay_photo->attachment ?? 'default.jpg')) }}"
                                         class="galarysetting img-fluid rounded shadow-sm cursor-pointer"
                                         alt="{{ $gallay_photo->name ?? 'name of image' }}" data-bs-toggle="modal"
                                         data-bs-target="#photoModal"
                                         data-bs-image="{{ asset('storage/' . ($gallay_photo->attachment ?? 'default.jpg')) }}">
                                 </div>
                             </div>
                         @endforeach
             </div>
             @else
                 <p class="gp-none">सध्या छायाचित्रे उपलब्ध नाहीत.</p>
             @endif
         </section>

         <!-- Video Gallery -->
         <section id="video-gallery" class="card-section" data-aos="fade-up">
             <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                 <div class="gp-card-head gp-tile"><i class="gp-i icon-play" aria-hidden="true"></i><div class="section-title">चलतचित्र प्रदर्शनी</div></div>
                 @if ($videoCount > $gallay_videos->count())
                     <a href="{{ url($gpname . '/gallery/videos') }}" class="gp-all">सर्व व्हिडिओ पहा ({{ $videoCount }}) <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                 @endif
             </div>
             @if (count($gallay_videos))
             <div class="gp-videos">
                 @foreach ($gallay_videos as $i => $gallay_video)
                             <div class="gp-media-card">
                                 <h6 class="mt-2">{{ $gallay_video->name ?? 'शीर्षक उपलब्ध नाही' }}</h6>
                                 <div class="video-wrapper text-center">
                                     <video controls preload="metadata" class="w-100 rounded shadow-sm mb-2">
                                         <source
                                             src="{{ asset('storage/' . ($gallay_video->attachment ?? 'default.mp4')) }}"
                                             type="video/mp4">
                                         Your browser does not support the video tag.
                                     </video>

                                 </div>
                             </div>
                         @endforeach
             </div>
             @else
                 <p class="gp-none">सध्या व्हिडिओ उपलब्ध नाहीत.</p>
             @endif
         </section>
         </div>

         

         <!-- Modal -->
         <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
             <div class="modal-dialog modal-dialog-centered modal-lg">
                 <div class="modal-content bg-transparent border-0 shadow-none">
                     <div class="modal-header border-0">
                         <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"
                             aria-label="Close"></button>
                     </div>
                     <div class="modal-body text-center p-0">
                         <img loading="lazy" id="modalImage" src="" class="img-fluid rounded shadow" alt="preview">
                     </div>
                 </div>
             </div>
         </div>

         <!-- Mahiti -->
         <section id="mahiti" class="card-section gp-plain" data-aos="fade-up">
             <div class="section-title gp-center"><span>वीवीध विभागांची  माहिती PDF/imeges स्वरूपातील</span></div>
             @if (count($pdf_all))
                 <div class="gp-services gp-more-list" data-step="9">
                     @foreach ($pdf_all as $i => $pdfview)
                         <div class="gp-service">
                             <div class="gp-service-head"><i class="gp-i icon-file-text" aria-hidden="true"></i><h4>{{ $pdfview->name ?? 'Yojna name' }}</h4></div>
                             @if($pdfview->type_attachment == 'pdf')
                                 <a href="{{ asset('storage/' . $pdfview->attachment) }}" target="_blank" class="gp-service-btn">PDF उघडा / डाउनलोड करा <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                             @endif
                         </div>
                     @endforeach
                 </div>
                 <div class="gp-more-link"></div>
             @else
                 <p class="gp-none">माहिती मिळाली नाही</p>
             @endif
         </section>

         <!-- Schemes -->
         <section id="schemes" class="card-section gp-plain" data-aos="fade-up">
             <div class="section-title gp-center"><span>शासकीय योजना</span></div>
             @if (count($yojna_all))
                 <div class="gp-services gp-more-list" data-step="9">
                     @foreach ($yojna_all as $i => $yojna)
                         <div class="gp-service">
                             <div class="gp-service-head"><i class="gp-i icon-landmark" aria-hidden="true"></i><h4>{{ $yojna->name ?? 'Yojna name' }}</h4></div>
                             @if ($yojna->type_attachment == 'Image')
                                 <img loading="lazy" src="{{ asset('storage/' . ($yojna->attachment ?? 'default.jpg')) }}" alt="{{ $yojna->name ?? 'image name' }}">
                             @elseif($yojna->type_attachment == 'Link')
                                 <a class="gp-service-btn" href="{{ $yojna->attachment_link ?? 'image name' }}" target="_blank">इथे क्लिक करा <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                             @elseif($yojna->type_attachment == 'PDF')
                                 <a href="{{ asset('storage/' . $yojna->attachment) }}" target="_blank" class="gp-service-btn">PDF उघडा / डाउनलोड करा <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                             @endif
                         </div>
                     @endforeach
                 </div>
                 <div class="gp-more-link"></div>
             @else
                 <div class="gp-services gp-more-list" data-step="9">
                     @foreach ([
                         'अनुसूचित जातीच्या मुला-मुलींना परदेशात विशेष अध्ययन करण्यासाठी राजर्षी शाहू महाराज शिष्यवृत्ती योजना',
                         'राजर्षी छत्रपती शाहू महाराज गुणवत्ता पुरस्कार',
                         'सैनिकी शाळेतील अनुसूचित जातीच्या विद्यार्थ्यांना निर्वाह भत्ता योजना',
                         'शासकीय निवासी शाळा प्रवेशासाठी माहिती',
                         'शासकीय वसतीगृह प्रवेशासाठीची माहिती',
                         'कर्मवीर दादासाहेब गायकवाड सबळीकरण व स्वाभिमान योजना',
                         'केंद्र शासनाच्या स्टँड अप इंडिया योजनेत अनुसूचित जाती व नवबौध्द समाजाकरीता मार्जिन मनी योजना',
                         'गटई कामगारांना पत्र्याचे स्टॉल पुरविणे योजना',
                         'मिनी ट्रॅक्टर योजना',
                         'रमाई आवास योजना',
                     ] as $name)
                         <div class="gp-service">
                             <div class="gp-service-head"><i class="gp-i icon-landmark" aria-hidden="true"></i><h4>{{ $name }}</h4></div>
                             <a class="gp-service-btn" href="#schemes" target="_blank">इथे क्लिक करा <i class="gp-i icon-arrow-right" aria-hidden="true"></i></a>
                         </div>
                     @endforeach
                 </div>
             @endif
         </section>

         <!-- Places -->
         <section id="famous-places" class="card-section" data-aos="fade-up">
             <div class="container">
                 <div class="section-title gp-center"><span>प्रसिद्ध स्थळे</span></div>
                 @if (count($famouslocations))
                     <div class="row g-4 places">
                         @foreach ($famouslocations as $i => $locations)
                             <div
                                 class="col-12 col-sm-6 col-lg-4 d-flex flex-column align-items-center text-center place-card">
                                 <img loading="lazy" src="{{ asset('storage/' . ($locations->photo ?? 'default.jpg')) }}"
                                     alt="{{ $locations->name ?? 'image name' }}"
                                     class="img-fluid rounded mb2"><strong>{{ $locations->name ?? 'Short Description' }}</strong>
                                 <p>{{ $locations->desc ?? 'Description' }}
                                 </p>
                             </div>
                         @endforeach

                     </div>
                 @else
                     <div class="row g-4 places">
                         <div
                             class="col-12 col-sm-6 col-lg-4 d-flex flex-column align-items-center text-center place-card">
                             <img loading="lazy" src="{{ asset('asset/dummy_images/person.jpg') }}"
                                 alt="{{ $locations->name ?? 'image name' }}" class="img-fluid rounded mb2"><strong>
                                 पर्यटन स्थळे</strong>
                             <p>ऐतिहासिक, धार्मिक आणि नैसर्गिक सौंदर्याने नटलेली अनेक प्रसिद्ध पर्यटन स्थळे माहिती
                             </p>
                         </div>

                     </div>
                 @endif
             </div>
         </section>

         <!-- Contact form -->
         <section id="contact" class="card-section" data-aos="fade-up">
             <div class="section-title">संपर्क/तक्रारी</div>

             @if (session('success'))
                 <div class="alert alert-success">{{ session('success') }}</div>
             @endif

             @if (session('error'))
                 <div class="alert alert-danger">{{ session('error') }}</div>
             @endif

             @if ($errors->contact->any())
                 <div class="alert alert-danger">
                     @foreach ($errors->contact->all() as $message)
                         <div>{{ $message }}</div>
                     @endforeach
                 </div>
                 <script>window.addEventListener('load', function () { document.getElementById('contact').scrollIntoView(); });</script>
             @endif

             <div class="gp-contact">
             <form action="{{ route('frontwebsitecontact.store') }}" method="POST">
                 @csrf
                 <div class="mb-3">
                     <label class="form-label" for="gp-c-name">नाव</label>
                     <input type="text" name="name" id="gp-c-name" value="{{ old('name') }}" maxlength="255" class="form-control" placeholder="नाव" required>
                     <input type="hidden" name="gp_name_in_url" value="{{ request()->segment(count(request()->segments())) }}"><input type="hidden" name="gp_name_in_url" value="{{ request()->segment(count(request()->segments())) }}">
                     <input type="hidden" name="gp_name_in_url" value="{{ request()->segment(count(request()->segments())) }}"><input type="hidden" name="gp_name_in_url" value="{{ request()->segment(count(request()->segments())) }}">
                 </div>
                 <div class="mb-3">
                     <label class="form-label" for="gp-c-email">ईमेल</label>
                     <input type="email" name="email" id="gp-c-email" value="{{ old('email') }}" maxlength="255" class="form-control" placeholder="ईमेल" required>
                 </div>
                 <div class="mb-3">
                     <label class="form-label" for="gp-c-message">संदेश</label>
                     <textarea name="message" id="gp-c-message" maxlength="1000" class="form-control" rows="3" placeholder="संदेश" required>{{ old('message') }}</textarea>
                 </div>
                 <div class="mb-3">
                         <label class="form-label" for="gp-c-mobile_no">मोबाईल नंबर</label>
                         <input type="tel" 
                        name="mobile_no" id="gp-c-mobile_no" value="{{ $errors->contact->any() ? old('mobile_no') : '' }}" 
                        class="form-control" 
                        placeholder="आपला १० अंकी मोबाईल नंबर टाका" 
                        pattern="[0-9]{10}" 
                        maxlength="10" 
                        required>
                 </div>
                 <button type="submit" class="btn btn-primary">पाठवा</button>
             </form>
                 <div class="gp-address">
                     <h3>{{ $navbar->name ?? 'ग्रामपंचायत' }}</h3>
                     @if (!empty($navbar->address))
                         <p><i class="gp-i icon-map-pin" aria-hidden="true"></i> <span>{{ $navbar->address }}</span></p>
                     @endif
                     @if (!empty($navbar->email_id) && $navbar->email_id != 'dummy@gmail.com')
                         <p><i class="gp-i icon-mail" aria-hidden="true"></i> <span>{{ $navbar->email_id }}</span></p>
                     @endif
                     @if (trim($navbar->contact_number ?? '', '0 ') !== '')
                         <p><i class="gp-i icon-phone" aria-hidden="true"></i> <span>{{ $navbar->contact_number }}</span></p>
                     @endif
                 </div>
             </div>
         </section>

         <section class="card-section gp-logos" aria-label="शासकीय संकेतस्थळे">
             <marquee behavior="scroll" direction="left" scrollamount="7" class="flex space-x-16 px-5">
                 <!-- Logo 1 -->
                 <a href="https://data.gov.in/" target="_blank" rel="noopener">
                     <img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/mygov.webp') }}" alt="data.gov.in"
                         class="h-12 object-contain">
                 </a>

                 <!-- Logo 2 -->
                 <a href="https://www.makeinindia.com/" target="_blank" rel="noopener">
                     <img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/makeinindia.webp') }}" alt="Make in India"
                         class="h-12 object-contain">
                 </a>

                 <!-- Logo 3 -->
                 <a href="https://www.incredibleindia.org/" target="_blank" rel="noopener">
                     <img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/incredible.webp') }}" alt="Incredible India"
                         class="h-12 object-contain">
                 </a>

                 <!-- Logo 4 -->
                 <a href="https://www.india.gov.in/" target="_blank" rel="noopener">
                     <img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/indiagovin.webp') }}" alt="india.gov.in"
                         class="h-12 object-contain">
                 </a>

                 <!-- Logo 5 -->
                 <a href="https://www.digitalindia.gov.in/" target="_blank" rel="noopener">
                     <img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/digitalindia.webp') }}" alt="Digital India"
                         class="h-12 object-contain">
                 </a>

                 <!-- Logo 6 -->
                 <a href="https://www.pmindia.gov.in/" target="_blank" rel="noopener">
                     <img loading="lazy" src="{{ asset('asset/dummy_images/other_logo/pmindia.webp') }}" alt="PM India"
                         class="h-12 object-contain">
                 </a>
             </marquee>
         </section>

         <!-- Map Section -->
         <section id="map" class="card-section" data-aos="fade-up">
             <div class="section-title gp-center"><span>स्थानिक नकाशा</span></div>
             <div id="leafletMap"
                 style="width:100%;height:300px;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
             </div>
         </section>
     @endsection
