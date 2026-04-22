<h3 style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;">Profil Perpustakaan Unpam</h3>
<div style="display: flex;max-width: 1100px;margin: 20px auto;">
    <div style="flex: 1;overflow: auto;">
        <video controls style="width: 100%;height:auto;margin:auto;border-radius: 10px;">
            <source src="../assets/Video-Profil-Perpustakaan.mp4" type="video/mp4">
        </video>
    </div>
    <style>
        .hidden-text {
            display: none;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }
    </style>
    <div style="flex: 1;padding:10px;border-radius: 5px;">
        <div class="display-text">
            <h4 style="margin-top: 0;text-align:center;">Visi</h4>
            <p style="margin-top: 5px;">Menjadi pusat informasi dan pengetahuan yang terdepan dalam mendukung pembelajaran dan riset di Universitas Pamulang.</p>
            <h4 style="margin-top: 0;text-align:center;">Misi</h4>
            <ul style="padding-left: 20px;margin-top: 5px;">
                <li>Mengembangkan koleksi bahan pustaka yang relevan dengan kebutuhan akademik.</li>
                <li>Memberikan layanan akses informasi yang cepat, tepat, dan akurat kepada pengguna.</li>
                <li>Mendorong literasi informasi dan kebiasaan membaca di kalangan civitas akademika.</li>
                <li>Menyediakan sarana dan prasarana yang memadai untuk kegiatan belajar-mengajar dan riset.</li>
            </ul>
        </div>
        <div class="display-text hidden-text">
            <h4 style="margin-top: 0;text-align:center;">Tujuan</h4>
            <ol style="padding-left: 20px;margin-top: 5px;">
                <li>Menciptakan lingkungan studi yang dinamis dan nyaman bagi seluruh pengguna perpustakaan.</li>
                <li>Menciptakan kemudahan sistem temu kembali informasi yang efektif.</li>
                <li>Menciptakan koleksi perpustakaan yang handal (kuantitas dan kualitas) dengan ragam koleksi (tercetak dan elektronik) sebagai sumber rujukan ilmiah yang mendukung pembelajaran, pengajaran dan riset universitas.</li>
                <li>Menyediakan akses 24 jam ke sejumlah sumber daya informasi perpustakaan.</li>
            </ol>
        </div>
        <div class="display-text hidden-text">
            <h4 style="margin-top: 0;text-align:center;">Struktur Organisasi</h4>
            <img src="../assets/struk-org.png" alt="struktur organisasi" style="width: 65%;height:auto;margin:auto;border-radius: 10px;display:flex;justify-content:center;align-items:center;margin-top: 5px;">
        </div>
    </div>
    <script>
        const texts = document.querySelectorAll('.display-text');
        let currentIndex = 0;
        function changeText() {
            texts[currentIndex].classList.add('hidden-text');
            currentIndex = (currentIndex + 1) % texts.length;
            texts[currentIndex].classList.remove('hidden-text');
        }
        setInterval(changeText, 5000);
    </script>
</div>