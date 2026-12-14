@extends('layouts.app')

@section('content')

<article class="article-detail">

<a href="{{ route('home') }}" class="home-link">
    Kembali ke Home
</a>

    <header class="article-header">

        <span class="article-category">
            {{ $article->category }}
        </span>

        <h1>{{ $article->title }}</h1>

        <div class="article-meta">
            <span>ENVYTHANPEDIA</span>
            <span class="meta-divider">•</span>
            <span>
                {{ $article->published_at?->translatedFormat('d F Y') }}
            </span>
        </div>

    </header>

    @if($article->image)
        <div class="article-cover">

            <img
                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->image) }}"
                alt="{{ $article->title }}"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
            >

            <div class="cover-placeholder" style="display:none;">
                ENVYTHANPEDIA
            </div>

        </div>
    @endif

    @if($article->excerpt)
        <div class="article-excerpt">
            {{ $article->excerpt }}
        </div>
    @endif

    <div class="article-content">
        {!! nl2br(e($article->content)) !!}
    </div>

    @if($article->source_url)
        <div class="article-source">

            <div class="source-title">
                SUMBER INFORMASI
            </div>

            <a href="{{ $article->source_url }}"
               target="_blank"
               rel="noopener noreferrer">
                {{ $article->source_name ?: 'Baca sumber asli' }} ↗
            </a>

        </div>
    @endif

    @if($relatedArticles->isNotEmpty())

        <section class="related-section">

            <div class="related-heading">
                <span>EXPLORE MORE</span>
                <h2>Artikel Lainnya</h2>
            </div>

            <div class="related-grid">

                @foreach($relatedArticles as $related)

                    <a href="{{ route('articles.show', ['slug' => $related->slug]) }}"
                       class="related-card">

                        <div class="related-image">

                            @if($related->image)

                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($related->image) }}"
                                    alt="{{ $related->title }}"
                                    loading="lazy"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >

                                <div class="related-placeholder" style="display:none;">
                                    ENVYTHANPEDIA
                                </div>

                            @else

                                <div class="related-placeholder">
                                    ENVYTHANPEDIA
                                </div>

                            @endif

                        </div>

                        <div class="related-info">

                            <span>{{ $related->category }}</span>

                            <h3>{{ $related->title }}</h3>

                            <small>
                                {{ $related->published_at?->translatedFormat('d M Y') }}
                            </small>

                        </div>

                    </a>

                @endforeach

            </div>

        </section>

    @endif

</article>

<style>
.article-detail {
    width: 92%;
    max-width: 950px;
    margin: 55px auto 80px;
    color: #f5f5f5;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #999;
    text-decoration: none;
    font-size: 13px;
    transition: .2s;
}

.back-link:hover {
    color: #fff;
}

.article-header {
    margin: 38px 0 28px;
}

.article-category {
    color: #aaa;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.article-header h1 {
    max-width: 850px;
    margin: 15px 0 20px;
    font-size: 36px;
    line-height: 1.4;
    font-weight: 600;
}

.article-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #888;
    font-size: 12px;
}

.meta-divider {
    color: #555;
}

.article-cover {
    width: 100%;
    min-height: 100px;
    max-height: 480px;
    overflow: hidden;
    border-radius: 8px;
    background: #111;
    margin-bottom: 30px;
    position: relative;
}

.article-cover img {
    display: block;
    width: 100%;
    max-height: 480px;
    object-fit: cover;
}

.cover-placeholder {
    min-height: 250px;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #888;
    letter-spacing: 3px;
    background: #191919;
}

.article-excerpt {
    padding-bottom: 25px;
    margin-bottom: 25px;
    border-bottom: 1px solid #292929;
    color: #ddd;
    font-size: 18px;
    line-height: 1.8;
    font-weight: 500;
}

.article-content {
    color: #bbb;
    font-size: 15px;
    line-height: 2;
    overflow-wrap: anywhere;
    white-space: normal;
}

.article-source {
    margin-top: 40px;
    padding: 20px;
    background: #111;
    border: 1px solid #292929;
    border-radius: 8px;
}

.source-title {
    margin-bottom: 10px;
    color: #888;
    font-size: 10px;
    letter-spacing: 2px;
}

.article-source a {
    color: #ddd;
    font-size: 13px;
    text-decoration: none;
    overflow-wrap: anywhere;
}

.article-source a:hover {
    color: #fff;
}

.related-section {
    margin-top: 65px;
    padding-top: 35px;
    border-top: 1px solid #292929;
}

.related-heading span {
    color: #888;
    font-size: 10px;
    letter-spacing: 3px;
}

.related-heading h2 {
    margin: 10px 0 25px;
    font-size: 23px;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

.related-card {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    color: #eee;
    background: #111;
    border: 1px solid #292929;
    border-radius: 8px;
    text-decoration: none;
    transition: transform .25s ease, border-color .25s ease;
}

.related-card:hover {
    transform: translateY(-5px);
    border-color: #777;
}

.related-image {
    height: 150px;
    overflow: hidden;
    background: #191919;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s ease;
}

.related-card:hover .related-image img {
    transform: scale(1.05);
}

.related-placeholder {
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #888;
    font-size: 11px;
    letter-spacing: 2px;
    background: #191919;
}

.related-info {
    flex: 1;
    padding: 17px;
}

.related-info span {
    color: #999;
    font-size: 10px;
}

.related-info h3 {
    font-size: 14px;
    line-height: 1.5;
    margin: 10px 0;
}

.related-info small {
    color: #777;
    font-size: 11px;
}

@media(max-width: 650px) {
    .article-detail {
        margin-top: 35px;
    }

    .article-header h1 {
        font-size: 26px;
    }

    .article-excerpt {
        font-size: 16px;
    }

    .related-grid {
        grid-template-columns: 1fr;
    }

    .related-image {
        height: 200px;
    }
}
</style>

@endsection
