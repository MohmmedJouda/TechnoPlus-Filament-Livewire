    <div class="col-xl-3 col-lg-4 col-md-6 mt-4">
        <div class="card bg-transparent border-0 text-center">
            <div class="card-img">
                @if ($member->image != '')
                    <div class="member-image-wrapper" style="width: 100%; height: 350px; overflow: hidden;">
                        <img loading="lazy" decoding="async" src="{{ Storage::url($member->image) }}"
                            alt="{{ $member->name }}" class="rounded"
                            style="width: 100%; height: 100%; object-fit: cover; object-position: top;">
                    </div>
                @endif
                <ul class="card-social list-inline">
                    @if ($member->fb_url != '')
                        <li class="list-inline-item"><a class="facebook" target="_blank" href="{{ $member->fb_url }}"><i
                                    class="fab fa-facebook"></i></a>
                        </li>
                    @endif
                    @if ($member->tw_url != '')
                        <li class="list-inline-item"><a class="twitter" target="_blank" href="{{ $member->tw_url }}"><i
                                    class="fab fa-twitter"></i></a>
                        </li>
                    @endif
                    </li>
                    @if ($member->in_url != '')
                        <li class="list-inline-item"><a class="instagram" target="_blank"
                                href="{{ $member->in_url }}"><i class="fab fa-instagram"></i></a>
                        </li>
                    @endif
                </ul>
            </div>
            <div class="card-body">
                <h3>{{ $member->name }}</h3>
                <p>{{ $member->designation }}</p>
            </div>
        </div>
    </div>
