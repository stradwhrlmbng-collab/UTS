<!DOCTYPE html>
<html>
<head>
    <title>Booking Padel</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg,#1e3a8a,#9333ea);
        }
        .glass {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            padding: 30px;
            border-radius: 20px;
        }
        .input {
            width:100%;
            padding:12px;
            margin-bottom:10px;
            border-radius:10px;
            background:rgba(255,255,255,0.2);
            color:white;
        }
        .btn {
            background:linear-gradient(90deg,#3b82f6,#9333ea);
            padding:12px;
            border-radius:10px;
            width:100%;
        }
    </style>
</head>

<body class="flex items-center justify-center h-screen text-white">

<div class="glass w-96">

<h2 class="text-xl mb-4">🎾 Booking Padel</h2>

<select id="court" class="input text-black">
<option>Lapangan 1</option>
<option>Lapangan 2</option>
<option>Lapangan 3</option>
<option>Lapangan 4</option>
<option>Lapangan 5</option>
</select>

<input type="date" id="date" class="input">
<input type="time" id="time" class="input">
<input type="text" id="name" placeholder="Nama" class="input">
<input type="email" id="email" placeholder="Email" class="input">

<button onclick="pay()" class="btn">
🚀 Booking & Bayar
</button>

</div>

<script>
function pay(){

fetch("{{ route('pay') }}",{
method:"POST",
headers:{
"Content-Type":"application/json",
"Accept":"application/json",
"X-CSRF-TOKEN":document.querySelector('meta[name=\"csrf-token\"]').content
},
body:JSON.stringify({
court:document.getElementById('court').value,
date:document.getElementById('date').value,
time:document.getElementById('time').value,
name:document.getElementById('name').value,
email:document.getElementById('email').value
})
})
.then(res=>res.json())
.then(res=>{
if(res.token){
window.snap.pay(res.token,{
onSuccess:function(){
window.location.href="/success";
}
});
}else{
alert(JSON.stringify(res));
}
});
}
</script>

</body>
</html>