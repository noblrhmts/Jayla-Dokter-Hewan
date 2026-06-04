<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <link rel="shortcut icon" href="{{url('assets/dashboard/images/favicon.ico')}}">
    <title>LaporanProduk</title>
    <style>
        html,
body {
    height: 100%;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    border: 0;
    border-spacing: 0;
}

div.full-body {
    width: 100%;
    height: 100%;
    background: green;
    display: flex;
    justify-content: center;
    align-items: center;
}
table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}
th, td {
  padding: 5px;
  text-align: left;
}

header {
    padding: 10px;
}
    </style>
</head>
<body>

<header>
    <h3>Laporan Stok Produk</h3>
    </header>

<br>
       <div>
            <table style="width:100%; padding: 0 5px;">

                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Stok</th>

                        </tr>
                        <!-- <tr><th></th></tr> -->
                    </thead>

                    <tbody>

                        @foreach ($products as $product)
                            <tr>
                                <td>{{$product->product_name}}</td>

                                <td>R$ {{number_format($product->product_value,2)}}</td>

                                <td>{{$product->product_description}}</td>

                                <td>{{$product->product_quantity}}</td>
                            </tr>

                        @endforeach
                    </tbody>

            </table>

       </div>


</body>
</html>
