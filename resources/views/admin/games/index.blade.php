@extends('layouts.admin')

@section('title', 'Kelola Game')
@section('page-heading', 'Kelola Game')

@section('content')

<style>
    .game-page {
        width: 100%;
        padding: 15px 25px 30px;
        color: #e8e8e8;
        box-sizing: border-box;
    }

    /* HEADER */
    .game-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 27px;
    }

    .game-header h2 {
        color: #f5f5f5;
        font-size: 25px;
        font-weight: 700;
        margin: 0;
    }

    .game-header p {
        color: #aaa;
        font-size: 14px;
        margin: 8px 0 0;
    }

    .btn-add-game {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #dedede;
        color: #171717;
        padding: 12px 18px;
        border: 1px solid #dedede;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition: .2s ease;
    }

    .btn-add-game:hover {
        background: #fff;
        border-color: #fff;
        color: #111;
    }

    /* ALERT */
    .game-alert {
        padding: 15px 18px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 14px;
        line-height: 1.7;
    }

    .game-alert.success {
        background: #20352a;
        color: #a5d9b5;
        border: 1px solid #365a42;
    }

    .game-alert.error {
        background: #3b2525;
        color: #e9a2a2;
        border: 1px solid #633737;
    }

    /* TABLE */
    .game-table-wrapper {
        width: 100%;
        background: #191919;
        border: 1px solid #383838;
        border-radius: 8px;
        overflow: hidden;
    }

    .game-table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    .game-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }

    .game-table th {
        color: #c5c5c5;
        background: #222;
        font-size: 13px;
        font-weight: 600;
        padding: 17px 18px;
        text-align: left;
        white-space: nowrap;
    }

    .game-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #303030;
        color: #ddd;
        font-size: 14px;
        vertical-align: middle;
    }

    .game-table tbody tr {
        transition: background .2s ease;
    }

    .game-table tbody tr:hover {
        background: #222;
    }

    .game-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* GAME INFORMATION */
    .game-info {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 230px;
    }

    .game-image {
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        object-fit: cover;
        border-radius: 7px;
        border: 1px solid #484848;
    }

    .game-image-placeholder {
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #303030;
        border: 1px solid #484848;
        color: #ddd;
        font-weight: 700;
        font-size: 21px;
    }

    .game-name {
        color: #f2f2f2;
        font-size: 15px;
        font-weight: 600;
    }

    .game-slug {
        color: #999;
        font-size: 12px;
        margin-top: 5px;
    }

    /* STATUS */
    .game-badge {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge-active {
        background: #20352a;
        color: #8bd0a5;
    }

    .badge-inactive {
        background: #3b2525;
        color: #e99a9a;
    }

    /* ACTIONS */
    .game-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .game-actions form {
        margin: 0;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid transparent;
        padding: 9px 12px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .btn-edit {
        background: #dedede;
        color: #171717;
    }

    .btn-edit:hover {
        background: #fff;
        color: #111;
    }

    .btn-toggle {
        background: #303030;
        color: #ddd;
        border-color: #505050;
    }

    .btn-toggle:hover {
        background: #414141;
        border-color: #888;
        color: #fff;
    }

    .btn-delete {
        background: #482929;
        color: #f0b0b0;
        border-color: #633737;
    }

    .btn-delete:hover {
        background: #633333;
        color: #fff;
    }

    /* EMPTY */
    .empty-games {
        text-align: center;
        padding: 55px 20px;
        color: #aaa;
    }

    .empty-games h3 {
        color: #eee;
        font-size: 18px;
        margin: 0 0 9px;
    }

    .empty-games p {
        font-size: 14px;
        margin: 0;
    }

    /* PAGINATION */
    .game-pagination {
        padding: 18px 20px;
        border-top: 1px solid #383838;
    }

    .game-pagination nav {
        display: flex;
        justify-content: center;
    }

    /* RESPONSIVE */
    @media (max-width: 650px) {
        .game-page {
            padding: 8px 0 20px;
        }

        .game-header {
            align-items: flex-start;
        }

        .game-header h2 {
            font-size: 23px;
        }

        .btn-add-game {
            width: 100%;
        }
    }
</style>

<div class="game-page">

    {{-- HEADER --}}
    <div class="game-header">
        <div>
            <h2>Daftar Game</h2>
            <p>Kelola katalog game ENVYTHANPEDIA.</p>
        </div>

        <a href="{{ route('admin.games.create') }}" class="btn-add-game">
            + Tambah Game
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="game-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="game-alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="game-alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- DAFTAR GAME --}}
    <div class="game-table-wrapper">

        <div class="game-table-scroll">
            <table class="game-table">

                <thead>
                    <tr>
                        <th>Game</th>
                        <th>Publisher</th>
                        <th>Server</th>
                        <th>Produk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($games as $game)

                        <tr>
                            <td>
                                <div class="game-info">

                                    @if($game->image)
                                        <img
                                            src="{{ asset('storage/' . $game->image) }}"
                                            class="game-image"
                                            alt="{{ $game->name }}"
                                        >
                                    @else
                                        <div class="game-image-placeholder">
                                            {{ strtoupper(substr($game->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <div class="game-name">
                                            {{ $game->name }}
                                        </div>

                                        <div class="game-slug">
                                            {{ $game->slug }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <td>{{ $game->publisher ?? '-' }}</td>

                            <td>{{ $game->servers_count }}</td>

                            <td>{{ $game->products_count }}</td>

                            <td>
                                @if($game->is_active)
                                    <span class="game-badge badge-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="game-badge badge-inactive">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="game-actions">

                                    <a
                                        href="{{ route('admin.games.edit', $game->id) }}"
                                        class="btn-action btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.games.toggle-status', $game->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-action btn-toggle">
                                            {{ $game->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('admin.games.destroy', $game->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus game ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-action btn-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="empty-games">
                                    <h3>Belum Ada Data Game</h3>
                                    <p>Silakan tambahkan game pertama kamu.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        @if($games->hasPages())
            <div class="game-pagination">
                {{ $games->links('vendor.pagination.simple-admin') }}
            </div>
        @endif

    </div>

</div>

@endsection
