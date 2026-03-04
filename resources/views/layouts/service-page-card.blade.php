    <div class="icon-box-item text-center col-lg-4 col-md-6 mb-4">
        <div class="rounded shadow py-5 px-4">
            <div class="icon">
                @if ($service->title == 'Digital Marketing')
                    <i class="fas fa-bullhorn"></i>
                @elseif($service->title == 'Web Design & Development')
                    <i class="fas fa-laptop-code"></i>
                @elseif($service->title == 'SEO')
                    <i class="fas fa-search-dollar"></i>
                    <i class="fas fa-chart-line"></i>
                @elseif($service->title == 'Logo Design')
                    <i class="fas fa-pen-nib"></i>
                @elseif($service->title == 'Graphic Design')
                    <i class="fas fa-palette"></i>
                @else
                    <i class="fas fa-concierge-bell"></i> {{-- أيقونة افتراضية --}}
                @endif
            </div>
            <h3 class="mb-3">{{ $service->title }}</h3>
            <p class="mb-4">
                {{ Str::limit($service->short_description, 80, '...') }}
            </p>
            </p> <a wire:navigate class="btn btn-sm btn-outline-primary"
                href="{{ route('ShowService', $service->id) }}">View Details<i class="las la-arrow-right ms-1"></i></a>
        </div>
    </div>
