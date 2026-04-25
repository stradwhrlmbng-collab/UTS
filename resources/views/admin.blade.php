<h1>Admin Booking</h1>

<table border="1">
<tr>
<th>Order</th>
<th>Lapangan</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Nama</th>
<th>Status</th>
</tr>

@foreach($bookings as $b)
<tr>
<td>{{ $b->order_id }}</td>
<td>{{ $b->court }}</td>
<td>{{ $b->date }}</td>
<td>{{ $b->time }}</td>
<td>{{ $b->name }}</td>
<td>{{ $b->status }}</td>
</tr>
@endforeach
</table>