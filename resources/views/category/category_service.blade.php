<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f7f7f7;
        }

        h1 {
            margin-bottom: 10px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 20px 24px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 14px;
            margin-bottom: 4px;
            font-weight: 600;
        }

        select {
            padding: 6px 10px;
            min-width: 200px;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: #fff;
        }

        th,
        td {
            border: 1px solid #e0e0e0;
            padding: 8px 10px;
            text-align: left;
            font-size: 14px;
        }

        th {
            background-color: #f0f0f0;
        }

        .no-data {
            margin-top: 10px;
            font-style: italic;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Category → Subcategory → Products</h1>

        <div class="filters">
            <div class="filter-group">
                <label for="categorySelect">Category</label>
                <select id="categorySelect">
                    <option value="">-- Select Category --</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="subCategorySelect">Subcategory</label>
                <select id="subCategorySelect">
                    <option value="">-- Select Subcategory --</option>
                </select>
            </div>
        </div>

        <div id="productsContainer">
            <table id="productsTable" style="display:none">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>SKU</th>
                        <th>Price</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody id="productsBody">

                </tbody>
            </table>
            <div id="noProducts" class="no-data" style="display:none;">
                No products found for the selected category / subcategory.
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>



    <script>
        const categorySelect = $("#categorySelect");
        const subCategorySelect = $("#subCategorySelect");
        const productsTable = $("#productsTable");
        const productsBody = $("#productsBody");
        const noProducts = $("#noProducts");

        function loadCategories() {
            $.ajax({
                url: "{{ route('category.index') }}",
                method: "GET",
                success: function(response) {
                    response.data.forEach(element => {
                        categorySelect.append(`<option value=${element.id}>${element.name}</option>`);
                    });
                },
                error: function(xhr) {
                    console.log("Error:", xhr.responseText);
                }
            });
        }

        function clear() {
            productsTable.css('display', 'none');
            $('#productsBody').html('');
        }

        categorySelect.change(function() {
            clear();
            let categoryId = $(this).val();

            if (categoryId > 0) {
                $.ajax({
                    url: "api/get-sub-category/" + categoryId,
                    method: "GET",
                    success: function(response) {
                        response.data.forEach(element => {
                            subCategorySelect.append(
                                `<option value=${element.category_id}>${element.name}</option>`
                            );
                        });
                    },
                    error: function(xhr) {
                        console.log("Error:", xhr.responseText);
                    }
                });
            }
        });

        subCategorySelect.change(function() {
            clear();
            let categoryId = $(this).val();

            if ($(this).val() > 0) {

                $.ajax({
                    url: "api/get-products/" + categoryId,
                    method: "GET",
                    success: function(response) {
                        let html = ``;
                        if (response.data != '') {
                            response.data.forEach(element => {
                                html += `
                        <tr>
                            <td>${element.name}</td>
                            <td>${element.sku}</td>
                            <td>${element.price}</td>
                            <td>${element.stock}</td>
                        </tr>
                    `;
                            });
                            productsTable.css('display', 'table');
                            $('#productsBody').html(html);
                        } else {
                            clear();
                        }

                    },
                    error: function(xhr) {
                        // clear();
                        productsTable.css('display', 'none');
                        $('#productsBody').html('');
                        console.log("Error:", xhr.responseText);
                    }
                });

            }

            function clear() {
                productsTable.css('display', 'none');
                $('#productsBody').html('');
            }
        });

        loadCategories();
    </script>
</body>

</html>
