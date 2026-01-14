<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Product Added</title>
</head>
<body style="font-family: Arial, sans-serif; background-color:#f9fafb; padding:20px;">

    <div style="max-width:600px; margin:auto; background:#ffffff; padding:20px; border-radius:8px;">
        <h2 style="color:#2563eb;">New Product Added</h2>

        <p><strong>Name:</strong> {{ $product->name }}</p>
        <p><strong>SKU:</strong> {{ $product->sku }}</p>
        <p><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>
        <p><strong>Stock:</strong> {{ $product->stock }}</p>

        @if($product->description)
            <p><strong>Description:</strong></p>
            <p>{{ $product->description }}</p>
        @endif

        <hr style="margin:20px 0;">

        <p>
            <a href="{{ route('products.show', $product) }}"
               target="_blank"
               style="display:inline-block; padding:10px 16px; background:#16a34a; color:#ffffff; text-decoration:none; border-radius:6px;">
                View Product Details
            </a>
        </p>

        <p style="font-size:12px; color:#6b7280; margin-top:20px;">
            Sent from Product Shop System
        </p>
    </div>

</body>
</html>
