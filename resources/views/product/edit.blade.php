<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
</head>
<body>

    <h2>Edit Produk</h2>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('product.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <select name="category_id" id="input-categoryId" required>
                @foreach ($categories as $items)
                    <option value="{{ $items->id }}" @if ($items->id == $product->category_id) selected @endif>
                    {{ $items->name }}
                    </option>
                @endforeach
            </select>
            <br>
        </div>

        <div>
            <label for="input-sku">SKU</label>
            <input type="text" id="input-sku" name="sku" value="{{ $product->sku }}" required>
            <br>
        </div>

        <div>
            <label for="input-name">Nama Produk</label>
            <input type="text" id="input-name" name="name" value="{{ $product->name }}" required>
            <br>
        </div>

        <div>
            <label for="input-description">Deskripsi</label>
            <input type="text" id="input-description" name="description" value="{{ $product->description }}">
            <br>
        </div>

        <div>
            <label for="input-purchasePrice">Harga Beli</label>
            <input type="number" id="input-purchasePrice" name="purchase_price" value="{{ $product->purchase_price }}" required>
            <br>
        </div>

        <div>
            <label for="input-sellingPrice">Harga Jual</label>
            <input type="number" id="input-sellingPrice" name="selling_price" value="{{ $product->selling_price }}" required>
            <br>
        </div>

        <div>
            <label for="input-minimumStock">Minimal Stock</label>
            <input type="number" id="input-minimumStock" name="minimum_stock" value="{{ $product->minimum_stock }}" required>
            <br>
        </div>

        <!-- tahap awal input foto, dibuat string dlu nanti perbaikan -->
        <div>
            <label for="input-image">Foto Produk</label>
            <input type="text" id="input-image" name="image" value="{{ $product->image }}">
        </div>

        <button type="submit">Update</button>
        <a href="{{ route('product.index') }}">Kembali</a>
    </form>
    
</body>
</html>