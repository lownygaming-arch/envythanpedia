@extends('layouts.admin')

@section('title', 'Edit Metode Pembayaran')
@section('page-heading', 'Edit Metode Pembayaran')

@section('content')

<div class="payment-form-container">

    <div class="payment-form-card">

        <h3>Edit Metode Pembayaran</h3>
        <p class="form-description">
            Perbarui informasi metode pembayaran.
        </p>

        @if ($errors->any())
            <div class="form-alert error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.payment-methods.update', $paymentMethod) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Metode Pembayaran</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $paymentMethod->name) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="provider_code">Kode Provider</label>
                <input
                    type="text"
                    id="provider_code"
                    name="provider_code"
                    value="{{ old('provider_code', $paymentMethod->provider_code) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="type">Jenis Pembayaran</label>
                <input
                    type="text"
                    id="type"
                    name="type"
                    value="{{ old('type', $paymentMethod->type) }}"
                    placeholder="Contoh: QRIS, Bank, E-Wallet"
                    required
                >
            </div>

            <div class="form-group">
                <label for="logo">Logo (Opsional)</label>
                <input
                    type="text"
                    id="logo"
                    name="logo"
                    value="{{ old('logo', $paymentMethod->logo) }}"
                    placeholder="Nama file atau path logo"
                >
            </div>

            <div class="form-group">
                <label for="is_active">Status Metode Pembayaran</label>
                <select id="is_active" name="is_active" required>
                    <option value="1"
                        {{ old('is_active', $paymentMethod->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0"
                        {{ old('is_active', $paymentMethod->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.payment-methods.index') }}" class="btn-back">
                    Kembali
                </a>

                <button type="submit" class="btn-save">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

<style>
.payment-form-container {
    max-width: 650px;
}

.payment-form-card {
    background: #202020;
    border: 1px solid #383838;
    border-radius: 8px;
    padding: 24px;
    color: #eee;
}

.payment-form-card h3 {
    font-size: 17px;
    margin-bottom: 6px;
}

.form-description {
    color: #999;
    font-size: 12px;
    margin-bottom: 24px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-size: 12px;
    margin-bottom: 8px;
    color: #ccc;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 11px 12px;
    background: #151515;
    border: 1px solid #414141;
    border-radius: 5px;
    color: #eee;
    font-size: 12px;
    outline: none;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #c5a46d;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
}

.btn-back,
.btn-save {
    padding: 10px 16px;
    border-radius: 5px;
    font-size: 12px;
    text-decoration: none;
    cursor: pointer;
}

.btn-back {
    background: #333;
    color: #eee;
}

.btn-save {
    background: #c5a46d;
    color: #151515;
    border: none;
    font-weight: 600;
}

.form-alert {
    padding: 11px;
    border-radius: 5px;
    font-size: 12px;
    margin-bottom: 18px;
}

.form-alert.error {
    background: #482626;
    color: #ffbcbc;
}
</style>

@endsection
