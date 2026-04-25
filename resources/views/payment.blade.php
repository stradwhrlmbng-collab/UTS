<!DOCTYPE html>
<html>
<head>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
</head>
<body>

<button id="pay-button">Bayar Sekarang</button>

<script>
document.getElementById('pay-button').onclick = function () {
    window.snap.pay('{{ $snapToken }}', {
        onSuccess: function(){
            window.location.href = "/success";
        }
    });
};
</script>

</body>
</html>