<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
</head>
<body>

    <h2>Detail Produk</h2>

    <!-- sementara belom ada image, karena fitur upload belom dibuat -->

    <p>SKU         : {{ $product->sku }}</p>
    <p>Nama Produk : {{ $product->name }}</p>
    <p>Kategori    : {{ $product->category->name }}</p>
    <p>Stok        : {{ $product->stock }}</p>
    <p>Minimal Stok: {{ $product->minimum_stock }}</p>
    <p>Harga Beli  : Rp. {{ number_format($product->purchase_price, 0, ',', '.') }}</p>
    <p>Harga Jual  : Rp. {{ number_format($product->selling_price, 0, ',', '.') }}</p>
    <p>Deskripsi   : {{ $product->description }}</p>
    
</body>
</html>