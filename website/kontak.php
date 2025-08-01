<?php include 'partials/header.php'; ?>
<link rel="stylesheet" href="assets/css/style.css">

<div class="container mt-5">
    <h2 class="text-center mb-4">Kontak Kami</h2>
    <div class="row">
        <div class="col-md-6">
            <h5>Alamat</h5>
            <p>Jl. Mpok Nori, RT.9/RW.3, Bambu Apus, Kec. Cipayung,<br>
            Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13890</p>
            <h5>Telepon</h5>
            <p>08978891895 </p>
            <h5>Email</h5>
            <p>info.smkn64jkt@gmail.com</p>
        </div>
        <div class="col-md-6">
            <h5>Formulir Kontak</h5>
            <form>
                <div class="mb-3">
                    <input type="text" class="form-control" placeholder="Nama">
                </div>
                <div class="mb-3">
                    <input type="email" class="form-control" placeholder="Email">
                </div>
                <div class="mb-3">
                    <textarea class="form-control" rows="4" placeholder="Pesan"></textarea>
                </div>
                <button class="btn btn-primary">Kirim</button>
            </form>
        </div>
    </div>
</div>

<!-- Map Section -->
<div class="map-section">
    <h4 class="text-center">Lihat di Google Maps</h4>
    <div class="map-container">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d991.7744572304225!2d106.90253766955139!3d-6.325348599999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6992a7b1084a81%3A0xe84377f1f04f0b5f!2sSMK%20Negeri%2064%20Jakarta!5e0!3m2!1sen!2sid!4v1699873828477!5m2!1sen!2sid" 
            width="90%" 
            height="400" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
