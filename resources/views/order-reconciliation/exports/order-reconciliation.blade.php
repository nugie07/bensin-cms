<table>
    <thead>
        <tr>
            <th class="col-md-2">Date Time</th>
            <th>SN</th>
            <th>Pump</th>
            <th>Register Number</th>
            <th>Odometer</th>
            <th>Measure Unit</th>
            <th>Driver Name</th>
            <th>Quality</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($rows as $value)
        <tr>
            <td>{{ date('d-m-Y h:i:s',strtotime($value->date_time)) }}</td>
            <td>{{ $value->s_n }}</td>
            <td>{{ $value->pump  }}</td>
            <td>{{ $value->reg_number }}</td>
            <td>{{ $value->odometer }}</td>
            <td>{{ $value->measure_unit }}</td>
            <td>{{ $value->driver_name }}</td>
            <td>{{ number_format($value->quality,0) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
