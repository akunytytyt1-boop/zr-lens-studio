<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Booking - ZR LENS STUDIO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Script SDK Midtrans Snap -->
    <script type="text/javascript" 
            src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" 
            data-client-key="{{ config('midtrans.client_key') }}"></script>
</head>
<body class="bg-neutral-950 text-neutral-100 font-sans min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-neutral-900 border border-neutral-800 rounded-3xl p-8 text-center shadow-2xl">
        <span class="text-amber-500 text-xs font-bold tracking-widest uppercase block mb-2">• PEMBAYARAN BOOKING •</span>
        <h2 class="text-2xl font-bold text-white mb-6">Ringkasan Pesanan</h2>

        <div class="bg-neutral-950 p-4 rounded-2xl border border-neutral-800 text-left space-y-2 mb-6 text-sm">
            <div class="flex justify-between">
                <span class="text-neutral-400">Nama:</span>
                <span class="font-bold text-white">{{ $booking->client_name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-neutral-400">Paket:</span>
                <span class="font-bold text-white">{{ $package->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-neutral-400">Tanggal:</span>
                <span class="font-bold text-white">{{ date('d-m-Y', strtotime($booking->event_date)) }}</span>
            </div>
            <div class="border-t border-neutral-800 pt-2 flex justify-between text-base">
                <span class="text-neutral-300 font-bold">Total Tagihan:</span>
                <span class="font-bold text-amber-500">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <button id="pay-button" class="w-full py-3.5 bg-amber-600 hover:bg-amber-500 text-white font-bold rounded-xl uppercase tracking-widest transition-all shadow-[0_0_20px_rgba(217,119,6,0.4)]">
            BAYAR SEKARANG
        </button>
    </div>

    <script type="text/javascript">
        document.getElementById('pay-button').onclick = function () {
            snap.pay('{{ $snapToken }}', {
                onSuccess: function (result) {
                    fetch("{{ route('booking.mark-as-paid', $booking->id) }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        }
                    }).finally(() => {
                        window.location.href = "{{ route('home') }}?status=success";
                    });
                },
                onPending: function (result) {
                    window.location.href = "{{ route('home') }}?status=pending";
                },
                onError: function (result) {
                    alert("Pembayaran gagal, silakan coba lagi.");
                },
                onClose: function () { }
            });
        };
    </script>
</body>
</html>