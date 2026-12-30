<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
</head>
<body>

    <h2>Tambah Transaksi</h2>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('stockTransaction.store') }}" method="POST">
        @csrf

        <div>
            <label for="input-produk">Produk</label>
            <select name="product_id" id="input-produk" required>
                <option value="" disabled selected>-- Pilih Produk --</option>
                @foreach ($products as $item)
                    <option value="{{ $item->id }}" @selected(old('product_id') == $item->id)>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
            <br>
        </div>

        <div>
            <label for="input-supplier">Supplier</label>
            <select name="supplier_id" id="input-supplier">
                <option value="" selected>-- Pilih Supplier --</option>
                @foreach ($suppliers as $item)
                    <option value="{{ $item->id }}" @selected(old('supplier_id') == $item->id)>
                    {{ $item->name }}
                    </option>
                @endforeach
            </select>
            <br>
        </div>

        <div>
            <label for="input-type">Tipe</label>
            <select name="type" id="input-type" required>
                <option value="" disabled selected>-- Pilih Tipe --</option>
                <option value="in" @selected(old('type') === 'in')>Masuk</option>
                <option value="out" @selected(old('type') === 'out')>Keluar</option>
            </select>
            <br>
        </div>

        <div>
            <label for="input-reason">Alasan</label>
            <select name="reason" id="input-reason" required>
                <option value="" disabled selected>-- Pilih Alasan --</option>
                <option value="restock" @selected(old('reason') === 'restock')>Restock</option>
                <option value="sale" @selected(old('reason') === 'sale')>Sale</option>
                <option value="correction" @selected(old('reason') === 'correction')>Correction</option>
            </select>
            <br>
        </div>

        <div>
            <label for="input-quantity">Jumlah</label>
            <input type="number" id="input-quantity" name="quantity" min="1" value="{{ old('quantity')}}" required>
            <br>
        </div>

        <div>
            <label for="input-notes">Catatan</label>
            <input type="text" id="input-notes" name="notes" value="{{ old('notes')}}">
            <br>
        </div>

        <button type="submit">Tambah</button>
        <a href="{{ route('stockTransaction.index') }}">Kembali</a>
    </form>
    
</body>
</html>