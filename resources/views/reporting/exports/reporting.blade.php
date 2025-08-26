<table>
    <thead>
        <tr>
            <th>Order Id</th>
            <th>Customer Name</th>
            <th>Customer Phone No</th>
            <th>Driver Name</th>
            <th>Tanggal Order</th>
            <th>Lokasi</th>
            <th>Detail Order</th>
            <th>Nominal</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($rows as $value)
        @php 
            $status = "";
            if($value->status ==  Constant::ORDER_SAMPAI_TUJUAN){    
                $status = 'Driver Assigned';
            }else if($value->status ==  Constant::ORDER_DONE){                              
                $status = 'Completed';
            }else if($value->status ==  Constant::ORDER_CANCEL){
                $status = 'Cancel';
            }
        @endphp
        <tr>
            <td>{{ $value->id }}</td>
            <td>{{ $value->user->name ?? "-"  }}</td>
            <td>{{ $value->user->phone_number ?? "-"  }}</td>
            <td>{{ $value->driver->user->name ?? "-"  }}</td>
            <td>{{ date('d-m-Y h:i:s',strtotime($value->order_time)) }}</td>
            <td>{{ $value->address }}</td>
            <td>{{ $value->product->name.' - '.$value->liter." Liter" ?? $value->liter." Liter" }}</td>
            <td>{{ number_format($value->total_price,0) }}</td>
            <td>{{ $status }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
