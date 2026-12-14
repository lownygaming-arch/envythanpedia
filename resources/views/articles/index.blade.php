@extends('layouts.app')

@section('content')

<section class="articles-page">

<a href="{{ route('home') }}" class="home-link">
    Kembali ke Home
</a>

    <div class="articles-heading">
        <span class="articles-label">ENVYTHANPEDIA NEWS</span>
        <h1>Berita & Artikel <span>Game</span></h1>
        <p>Temukan informasi, berita, dan perkembangan terbaru dari dunia game.</p>
    </div>

    <div class="articles-grid">
        @forelse($articles as $article)

            <a href="{{ route('articles.show', ['slug' => $article->slug]) }}"
               class="article-card">

                <div class="article-image">

                    @if($article->image)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->image) }}"
                            alt="{{ $article->title }}"
                            loading="lazy"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >

                        <div class="article-placeholder" style="display:none;">
                            <span>ENVYTHANPEDIA</span>
                        </div>
                    @else
                        <div class="article-placeholder">
                            <span>ENVYTHANPEDIA</span>
                        </div>
                    @endif

                </div>

                <div class="article-info">

                    <span class="article-category">
                        {{ $article->category ?: 'ARTIKEL GAME' }}
                    </span>

                    <h2>{{ $article->title }}</h2>

                    <p>
                        {{ $article->excerpt ?: 'Baca informasi terbaru seputar dunia gaming di ENVYTHANPEDIA.' }}
                    </p>

                    <div class="article-meta">
                        <span>
                            {{ $article->published_at?->translatedFormat('d M Y') }}
                        </span>

                        <span class="read-more">
                            Baca Artikel <span>→</span>
                        </span>
                    </div>

                </div>

            </a>

        @empty

            <div class="empty-articles">
                <h3>Belum Ada Artikel</h3>
                <p>Artikel game akan segera hadir di ENVYTHANPEDIA.</p>
            </div>

        @endforelse
    </div>

    @if($articles->hasPages())
        <div class="article-pagination">
            {{ $articles->links() }}
        </div>
    @endif

</section>

<style>
.articles-page {
    width: 92%;
    max-width: 1250px;
    margin: 55px auto 80px;
    color: #f5f5f5;
}

.articles-heading {
    margin-bottom: 38px;
}

.articles-label {
    color: #aaa;
    font-size: 11px;
    letter-spacing: 3px;
}

.articles-heading h1 {
    font-size: 34px;
    font-weight: 600;
    margin: 12px 0;
}

.articles-heading h1 span {
    color: #c0c0c0;
}

.articles-heading p {
    color: #999;
    font-size: 14px;
    line-height: 1.7;
}

.articles-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 25px;
}

.article-card {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    color: inherit;
    text-decoration: none;
    background: linear-gradient(145deg, #151515, #0d0d0d);
    border: 1px solid #292929;
    border-radius: 8px;
    transition: transform .3s ease, border-color .3s ease;
}

.article-card:hover {
    transform: translateY(-6px);
    border-color: #777;
}

.article-image {
    height: 215px;
    overflow: hidden;
    background: #191919;
    position: relative;
}

.article-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s ease;
}

.article-card:hover .article-image img {
    transform: scale(1.06);
}

.article-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #888;
    letter-spacing: 3px;
    font-size: 13px;
    background: radial-gradient(circle, #252525, #111);
}

.article-info {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 21px;
}

.article-category {
    color: #aaa;
    font-size: 10px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.article-info h2 {
    font-size: 17px;
    line-height: 1.5;
    font-weight: 600;
    margin: 12px 0;
    transition: color .2s;
}

.article-card:hover .article-info h2 {
    color: #d0d0d0;
}

.article-info p {
    color: #999;
    font-size: 13px;
    line-height: 1.8;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.article-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-top: auto;
    padding-top: 22px;
    font-size: 11px;
    color: #777;
}

.read-more {
    color: #c0c0c0;
    white-space: nowrap;
    transition: color .2s;
}

.article-card:hover .read-more {
    color: #fff;
}

.empty-articles {
    grid-column: 1 / -1;
    padding: 65px 20px;
    text-align: center;
    background: #111;
    border: 1px solid #292929;
    border-radius: 8px;
}

.empty-articles h3 {
    margin-bottom: 10px;
}

.empty-articles p {
    color: #888;
    font-size: 13px;
}

.article-pagination {
    margin-top: 35px;
    display: flex;
    justify-content: center;
}

.article-pagination nav {
    display: flex;
    justify-content: center;
}

@media(max-width: 850px) {
    .articles-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 550px) {
    .articles-page {
        width: 92%;
        margin-top: 35px;
    }

    .articles-grid {
        grid-template-columns: 1fr;
    }

    .articles-heading h1 {
        font-size: 26px;
    }

    .article-image {
        height: 220px;
    }
    .home-link {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #aaa;
    text-decoration: none;
    font-size: 12px;
    margin-bottom: 25px;
    transition: .25s ease;
}

.home-link:hover {
    color: #fff;
    transform: translateX(-3px);
}

.home-link span {
    font-size: 17px;
}
}
</style>

@endsection
