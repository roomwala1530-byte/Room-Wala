<?php
$page_title = 'Contact Us - Roomwala';
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Store message in session flash (demo — wire to mail() for real email)
    $_SESSION['flash']['success'] = 'Thank you! Your message has been received. We will get back to you soon.';
    redirect('contact.php');
}
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="card">
        <div class="card-body p-4">
          <h2 class="mb-4">Contact Us</h2>
          <p class="text-muted">Have a question about a room or your booking? Send us a message.</p>
          <form method="post">
            <div class="mb-3"><label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Message</label>
              <textarea name="message" class="form-control" rows="4" required></textarea></div>
            <button class="btn btn-primary w-100">Send Message</button>
          </form>
          <hr>
          <p class="small text-muted mb-1"><i class="bi bi-envelope"></i> roomwala@roomwala.com</p>
          <p class="small text-muted mb-1"><i class="bi bi-telephone"></i> +91 895552695</p>
          <p class="small text-muted mb-0"><i class="bi bi-geo-alt"></i> Indore, India</p>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
