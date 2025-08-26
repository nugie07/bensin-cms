<table>
    <thead>
        <tr>
            <th>Order Id</th>
            <th>Customer Name</th>
            <th>Customer Phone No</th>
            <th>Tanggal Order</th>
            <th>Lokasi</th>
            <th>Detail Order</th>
            <th>Nominal</th>
            <th>Review</th>
            <th>Customer Note</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($rows as $value)
        @php 
                $bintang = "";
                for($i=1;$i<=$value->star;$i++){
                    $bintang = $bintang."<i class='fa fa-star' aria-hidden='true' style='color:red;'></i>";
                }
        @endphp
        <tr>
            <td>{{ $value->review_id }}</td>
            <td>{{ (!empty($value->user)) ? $value->user->name : "-"  }}</td>
            <td>{{ (!empty($value->user)) ? $value->user->phone_number : "-"  }}</td>
            <td>{{ date('d-m-Y h:i:s',strtotime($value->order->order_time)) }}</td>
            <td>{{ $value->order->latitude }}</td>
            <td>{{ (!empty($value->order->product)) ? $value->order->product->name.' - '.$value->order->liter." Liter" : $value->order->product->liter." Liter" }}</td>
            <td>{{ number_format($value->order->total_price,0) }}</td>
            <td>{{ $bintang }}</td>
            <td>{{ $value->note }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
