<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Pemesanan Travel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/@fortawesome/fontawesome-free/css/all.css" rel="stylesheet">
</head>

<body
    class="bg-gradient-to-br from-indigo-200 via-purple-200 to-blue-200 min-h-screen flex items-center justify-center p-6">

    <!-- Card -->
    <div class="bg-white/90 backdrop-blur-md shadow-2xl rounded-2xl p-8 w-full max-w-2xl border border-indigo-100">

        <!-- Judul -->
        <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-8 flex items-center justify-center gap-3">
            <i class="fas fa-car-side text-indigo-600 text-4xl"></i>
            <span class="bg-gradient-to-r from-indigo-600 via-purple-600 to-blue-600 bg-clip-text text-transparent">
                Form Pemesanan Travel
            </span>
        </h2>

        <!-- Form -->
        <form onsubmit="kirimWa(event)" class="space-y-6 text-gray-800">

            <!-- Input -->
            <div class="relative">
                <i class="fas fa-user absolute left-3 top-3.5 text-indigo-500"></i>
                <input type="text" id="nama" required placeholder="Nama Lengkap"
                    class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 
                           text-gray-700 placeholder-gray-400 
                           focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
            </div>

            <div class="relative">
                <i class="fas fa-phone absolute left-3 top-3.5 text-indigo-500"></i>
                <input type="tel" id="telepon" required placeholder="08xxxxxxxxxx"
                    class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 
                           text-gray-700 placeholder-gray-400 
                           focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
            </div>

            <div class="relative">
                <i class="fas fa-map-marker-alt absolute left-3 top-3.5 text-indigo-500"></i>
                <input type="text" id="asal" required placeholder="Alamat penjemputan"
                    class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 
                           text-gray-700 placeholder-gray-400 
                           focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
            </div>

            <div class="relative">
                <i class="fas fa-location-arrow absolute left-3 top-3.5 text-indigo-500"></i>
                <input type="text" id="tujuan" required placeholder="Alamat tujuan"
                    class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 
                           text-gray-700 placeholder-gray-400 
                           focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
            </div>

            <div class="relative">
                <i class="fas fa-users absolute left-3 top-3.5 text-indigo-500"></i>
                <select id="kapasitas" required
                    class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 
                           text-gray-700 placeholder-gray-400 
                           focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
                    <option value="">Pilih jumlah penumpang</option>
                    <option>1 Orang</option>
                    <option>2 Orang</option>
                    <option>3 Orang</option>
                    <option>4 Orang</option>
                    <option>5 Orang</option>
                    <option>6 Orang</option>
                    <option>7 Orang</option>
                    <option>8 Orang</option>
                </select>
            </div>

            <div class="relative">
                <i class="fas fa-calendar-alt absolute left-3 top-3.5 text-indigo-500"></i>
                <input type="date" id="tanggal" required
                    class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 
                           text-gray-700 
                           focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
            </div>

            <div class="relative">
                <i class="fas fa-clock absolute left-3 top-3.5 text-indigo-500"></i>
                <input type="time" id="waktu" required
                    class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 
                           text-gray-700 
                           focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
            </div>

            <div class="relative">
                <i class="fas fa-sticky-note absolute left-3 top-3.5 text-indigo-500"></i>
                <textarea id="catatan" rows="3" placeholder="Catatan tambahan (opsional)"
                    class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 
                           text-gray-700 placeholder-gray-400 
                           focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"></textarea>
            </div>

            <!-- Tombol -->
            <div class="text-center"> <button type="submit"
                    class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold px-8 py-3 rounded-lg shadow-lg transition duration-300 transform hover:scale-105 flex items-center justify-center gap-2 mx-auto">
                    <i class="fab fa-whatsapp text-xl"></i> Pesan via WhatsApp </button> </div>
        </form>
    </div>

    <script>
        document.getElementById('tanggal').min = new Date().toISOString().split('T')[0];

        function kirimWa(event) {
            event.preventDefault();
            const nama = document.getElementById('nama').value;
            const telepon = document.getElementById('telepon').value;
            const asal = document.getElementById('asal').value;
            const tujuan = document.getElementById('tujuan').value;
            const kapasitas = document.getElementById('kapasitas').value;
            const tanggal = document.getElementById('tanggal').value;
            const waktu = document.getElementById('waktu').value;
            const catatan = document.getElementById('catatan').value;

            const tanggalObj = new Date(tanggal);
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            const tanggalFormat = tanggalObj.toLocaleDateString('id-ID', options);

            const nomorTujuan = '6282225832575';
            let pesan = `🚗 *PEMESANAN TRAVEL* 🚗

📋 *Data Pemesanan:*
👤 Nama: ${nama}
📱 Telepon: ${telepon}
📍 Asal: ${asal}
🎯 Tujuan: ${tujuan}
👥 Jumlah Penumpang: ${kapasitas} orang
📅 Tanggal: ${tanggalFormat}
⏰ Waktu: ${waktu}`;

            if (catatan.trim() !== '') {
                pesan += `\n📝 Catatan: ${catatan}`;
            }

            pesan += `\n\nMohon dikonfirmasi ketersediaan dan harganya ya. Terima kasih! 🙏`;
            window.open(`https://wa.me/${nomorTujuan}?text=${encodeURIComponent(pesan)}`, '_blank');
        }
    </script>

</body>

</html>
