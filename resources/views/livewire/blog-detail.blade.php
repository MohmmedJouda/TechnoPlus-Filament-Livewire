<main>
    <div class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="mb-5">
                        <h2 class="mb-4" style="line-height:1.5">{{ $articale->title }}</h2>
                        <span>{{ $articale->created_at->format('d M Y') }} <span class="mx-2">/</span> </span>
                        <p class="list-inline-item">Category : <a href="#!"
                                class="ml-1">{{ $articale->category->name }}</a>
                        </p>
                        <p class="list-inline-item">Auther : <a href="#!"
                                class="ml-1">{{ $articale->author }}</a>
                        </p>
                    </div>
                    @if ($articale->image != '')
                        <div class="mb-5 text-center">
                            <div class="post-slider rounded overflow-hidden">
                                <img loading="lazy" decoding="async" src="{{ asset('storage/' . $articale->image) }}"
                                    alt="Post Thumbnail">
                            </div>
                        </div>
                    @endif
                    <div class="content">
                        {!! $articale->content !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
