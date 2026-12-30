{{-- One batch of officer cards; used on the officers page and for each batch loaded while scrolling --}}
@foreach ($items as $officer)
    @php
        $mobile = ($officer->email == '0000000') ? null : $officer->mobile;
        $email  = ($officer->email == 'dummy@gmail.com') ? null : $officer->email;
    @endphp
    <div class="col-12 col-sm-6 col-lg-4 mb-4">
        <div class="officer-card h-100">
            <img src="{{ $officer->photo ? asset('storage/' . $officer->photo) : asset('asset/dummy_images/person.jpg') }}" alt="{{ $officer->name }}" loading="lazy"
                 onerror="this.onerror=null;this.src='{{ asset('asset/dummy_images/person.jpg') }}'">
            <div class="officer-info">
                <div class="officer-name">{{ $officer->name }}</div>
                <div class="officer-role">{{ $officer->designation }}</div>
                @if ($mobile)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $mobile) }}"><i class="fa fa-phone"></i> {{ $mobile }}</a>
                @endif
                @if ($email)
                    <a href="mailto:{{ $email }}"><i class="fa fa-envelope"></i> {{ $email }}</a>
                @endif
            </div>
        </div>
    </div>
@endforeach
