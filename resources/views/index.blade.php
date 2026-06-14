<!DOCTYPE html>
<html>
<head>
    <title>Product Inventory</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2 class="mb-4 text-primary">Product Inventory Management</h2>

    <form id="productForm">

        <div class="mb-3">
            <label class="form-label">
                Product Name
            </label>

            <input
                type="text"
                name="product_name"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Quantity In Stock
            </label>

            <input
                type="number"
                name="quantity"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Price Per Item
            </label>

            <input
                type="number"
                name="price"
                class="form-control"
                required>
        </div>

        <button type="submit" class="btn btn-primary">
            Submit
        </button>

    </form>
<hr class="my-5">

<h3>Submitted Products</h3>

<table class="table table-bordered mt-3">

    <thead>

        <tr>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Price Per Item</th>
            <th>Date Submitted</th>
            <th>Total Value</th>
        </tr>

    </thead>

    <tbody id="productTableBody">

    </tbody>

    <tfoot>

        <tr>
            <th colspan="4" class="text-end">
                Grand Total
            </th>

            <th id="grandTotal">
                0
            </th>
        </tr>

    </tfoot>

</table>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

function loadProducts()
{
    $.get('/products', function(products){

        let rows = '';

        let grandTotal = 0;

        products.forEach(function(product){

            let totalValue =
                product.quantity * product.price;

            grandTotal += totalValue;

            rows += `
                <tr>
                    <td>${product.product_name}</td>
                    <td>${product.quantity}</td>
                    <td>${product.price}</td>
                    <td>${product.submitted_at}</td>
                    <td>${totalValue}</td>
                </tr>
            `;
        });

        $('#productTableBody').html(rows);

        $('#grandTotal').text(grandTotal);

    });
}

$('#productForm').submit(function(e){

    e.preventDefault();

    $.ajax({

        url:'/store',

        method:'POST',

        data:$(this).serialize(),

        headers:{
            'X-CSRF-TOKEN':
            $('meta[name="csrf-token"]').attr('content')
        },

        success:function(){

            alert('Saved Successfully');

            $('#productForm')[0].reset();

            loadProducts();

        }

    });

});
loadProducts();
</script>

</body>
</html>